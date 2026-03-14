<?php
include("../includes/auth_check.php");
include("../config/db.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require "../mail/PHPMailer.php";
require "../mail/SMTP.php";
require "../mail/Exception.php";

$user_id = (int)$_SESSION['user_id'];
$booking_id = (int)($_GET['booking_id'] ?? 0);

/* FETCH BOOKING */
$query = $conn->prepare("
SELECT b.*, u.email, r.source, r.destination, s.departure_time, s.arrival_time, p.pod_name
FROM bookings b
JOIN users u ON b.user_id = u.id
JOIN schedules s ON b.schedule_id = s.id
JOIN routes r ON s.route_id = r.id
JOIN pods p ON s.pod_id = p.id
WHERE b.id = ? AND b.user_id = ?
");

$query->bind_param("ii", $booking_id, $user_id);
$query->execute();
$booking = $query->get_result()->fetch_assoc();

if (!$booking) {
    die("Manifest not found.");
}

/* FETCH SEATS */
$seat_display = "N/A";

if (!empty($booking['seats'])) {

    $ids = $booking['seats'];

    $resultSeats = mysqli_query(
        $conn,
        "SELECT seat_number FROM seats WHERE id IN ($ids)"
    );

    $seat_numbers = [];

    while ($rowSeat = mysqli_fetch_assoc($resultSeats)) {
        $seat_numbers[] = $rowSeat['seat_number'];
    }

    $seat_display = implode(", ", $seat_numbers);
}

/* QR CODE */
$pnr = $booking['pnr_number'];

$my_ip = "10.250.110.11";

$validation_url =
"http://$my_ip/hyperloopx_full_project/admin/validate_gate.php?pnr=" . $pnr;

$qr_url =
"https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" .
urlencode($validation_url);


/* SEND EMAIL ONLY ONCE */
if ($booking['status'] == 'Confirmed' && $booking['email_sent'] == 0) {

$mail = new PHPMailer(true);

try {

$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;

$mail->Username = 'yourgmail@gmail.com';
$mail->Password = 'your_app_password';

$mail->SMTPSecure = 'tls';
$mail->Port = 587;

$mail->setFrom('yourgmail@gmail.com', 'HyperloopX');

$mail->addAddress(
$booking['email'],
$booking['passenger_name']
);

$mail->isHTML(true);

$mail->Subject =
"HyperloopX Ticket Confirmation - " . $pnr;

$mail->Body = "

<h2>Your HyperloopX Ticket is Confirmed</h2>

<p><b>Passenger:</b> {$booking['passenger_name']}</p>

<p><b>Route:</b>
{$booking['source']} → {$booking['destination']}
</p>

<p><b>Date:</b>
".date('d M Y', strtotime($booking['travel_date']))."
</p>

<p><b>Departure:</b>
".date('h:i A', strtotime($booking['departure_time']))."
</p>

<p><b>Seat:</b> {$seat_display}</p>

<p><b>PNR:</b> {$pnr}</p>

<p>Scan this QR code at the boarding gate.</p>

<img src='$qr_url'>
";

$mail->send();

/* MARK EMAIL SENT */

$update = $conn->prepare(
"UPDATE bookings SET email_sent = 1 WHERE id = ?"
);

$update->bind_param("i", $booking_id);
$update->execute();
$update->close();

} catch (Exception $e) {

error_log("Mail Error: ".$mail->ErrorInfo);

}

}

include("../includes/passenger_header.php");
?>

<style>
:root { --bg:#060a16; --accent:#f97316; --glass-border:rgba(255,255,255,0.1); }

body {
background:var(--bg);
color:#fff;
font-family:'Manrope',sans-serif;
margin:0;
}

.ticket-container{
max-width:900px;
margin:60px auto;
padding:0 20px;
}

.ticket-card{
background:#0f172a;
border:1px solid var(--glass-border);
border-radius:40px;
overflow:hidden;
display:flex;
min-height:450px;
}

.ticket-main{
flex:2;
padding:50px;
border-right:2px dashed #1e293b;
}

.ticket-stub{
flex:1;
background:#fff;
color:#000;
display:flex;
flex-direction:column;
align-items:center;
justify-content:center;
padding:40px;
text-align:center;
}

.city h2{
font-size:42px;
margin:0;
font-family:'Sora';
font-weight:800;
color:#fff;
}

.city p{
color:#94a3b8;
font-size:12px;
text-transform:uppercase;
letter-spacing:2px;
}

.qr-box{
background:#f8fafc;
border:1px solid #e2e8f0;
padding:15px;
border-radius:20px;
margin-bottom:20px;
width:180px;
height:180px;
display:flex;
align-items:center;
justify-content:center;
}

.qr-box img{
width:100%;
}

.btn-print{
background:var(--accent);
color:#fff;
border:none;
padding:15px 30px;
border-radius:12px;
font-weight:800;
cursor:pointer;
}

.info-grid{
display:grid;
grid-template-columns:1fr 1fr;
gap:30px;
margin-top:40px;
border-top:1px solid #1e293b;
padding-top:30px;
}

.info-item label{
display:block;
color:#64748b;
font-size:10px;
text-transform:uppercase;
margin-bottom:5px;
font-weight:800;
}

.info-item span{
font-weight:700;
font-size:16px;
color:#f8fafc;
}
</style>


<div class="ticket-container">

<div class="ticket-card">

<div class="ticket-main">

<span style="color:var(--accent);font-weight:800;font-size:10px;letter-spacing:3px;">
OFFICIAL MANIFEST
</span>

<h1 style="font-family:'Sora';margin:10px 0 40px;">
Boarding Pass
</h1>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:40px;">

<div class="city">
<h2><?= strtoupper(substr($booking['source'],0,3)) ?></h2>
<p><?= $booking['source'] ?></p>
</div>

<div style="color:var(--accent);font-size:30px;">⌬</div>

<div class="city" style="text-align:right;">
<h2><?= strtoupper(substr($booking['destination'],0,3)) ?></h2>
<p><?= $booking['destination'] ?></p>
</div>

</div>


<div class="info-grid">

<div class="info-item">
<label>Passenger</label>
<span><?= $booking['passenger_name'] ?></span>
</div>


<div class="info-item">
<label>Date</label>
<span><?= date('d M, Y', strtotime($booking['travel_date'])) ?></span>
</div>

<div class="info-item">
<label>Time</label>
<span><?= date('h:i A', strtotime($booking['departure_time'])) ?></span>
</div>

<div class="info-item">
<label>Seat(s)</label>
<span style="color:var(--accent)"><?= $seat_display ?></span>
</div>

</div>

</div>


<div class="ticket-stub">

<span style="font-size:10px;font-weight:800;color:#64748b;margin-bottom:15px;letter-spacing:1px;">
SCAN TO BOARD
</span>

<div class="qr-box">
<img src="<?= $qr_url ?>" alt="QR Code">
</div>

<div style="font-family:monospace;font-weight:900;font-size:18px;margin-bottom:25px;">
<?= $pnr ?>
</div>

<button class="btn-print" onclick="window.print()">
Print Pass
</button>

</div>

</div>
</div>

<?php include("../includes/footer.php"); ?>