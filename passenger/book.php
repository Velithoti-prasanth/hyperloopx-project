<?php
ob_start();
include("../includes/auth_check.php");
include("../config/db.php");

$selected_seats = isset($_GET['seats']) ? $_GET['seats'] : "";
$schedule_id = isset($_GET['schedule_id']) ? intval($_GET['schedule_id']) : 0;
$travel_date = isset($_GET['date']) ? mysqli_real_escape_string($conn, $_GET['date']) : date('Y-m-d');

// Logic remains the same as your provided script
if (isset($_POST['book'])) {
    $passenger_name = mysqli_real_escape_string($conn, $_POST['passenger_name']);
    $age = intval($_POST['age']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $user_id = $_SESSION['user_id'];
    $selected_seats = $_POST['selected_seats'];

    $seat_array = explode(",", $selected_seats);
    $seat_count = count($seat_array);
    $fare_per_seat = $_POST['fare'];
    $total_fare = $fare_per_seat * $seat_count;

    $pnr = "HX-" . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));

    $cap_query = $conn->prepare("
        SELECT p.capacity, 
        (SELECT COUNT(*) FROM bookings WHERE schedule_id = ? AND travel_date = ?) as booked_count 
        FROM schedules s 
        JOIN pods p ON s.pod_id = p.id 
        WHERE s.id = ?
    ");
    $cap_query->bind_param("isi", $schedule_id, $travel_date, $schedule_id);
    $cap_query->execute();
    $cap_res = $cap_query->get_result()->fetch_assoc();

    if ($cap_res['booked_count'] >= $cap_res['capacity']) {
        echo "<script>alert('Error: Corridor fully booked.'); window.location.href='search.php';</script>";
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO bookings 
    (user_id, schedule_id, travel_date, pnr_number, passenger_name, age, contact, fare, seats, status) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending')");

    $stmt->bind_param("iisssisds", $user_id, $schedule_id, $travel_date, $pnr, $passenger_name, $age, $contact, $total_fare, $selected_seats);

    if ($stmt->execute()) {
        $booking_id = $stmt->insert_id;
        $stmt->close();
        foreach($seat_array as $seat){
            $stmtSeat = $conn->prepare("UPDATE seat_reservations SET status='booked' WHERE seat_id=? AND schedule_id=? AND travel_date=?");
            $stmtSeat->bind_param("iis",$seat,$schedule_id,$travel_date);
            $stmtSeat->execute();
        }
        header("Location: payment.php?booking_id=$booking_id");
        exit();
    }
}

$stmt = $conn->prepare("
    SELECT s.fare, r.source, r.destination, p.pod_name, s.departure_time 
    FROM schedules s 
    JOIN routes r ON s.route_id = r.id 
    JOIN pods p ON s.pod_id = p.id 
    WHERE s.id = ?
");
$stmt->bind_param("i", $schedule_id);
$stmt->execute();
$sched = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$sched) { die("Invalid Protocol ID."); }

$seat_names_display = "N/A";
if(!empty($selected_seats)){
    $resS = mysqli_query($conn, "SELECT seat_number FROM seats WHERE id IN ($selected_seats)");
    $s_list = [];
    while($rS = mysqli_fetch_assoc($resS)){ $s_list[] = $rS['seat_number']; }
    $seat_names_display = implode(", ", $s_list);
}

include("../includes/passenger_header.php");
?>

<style>
:root {
    --bg-deep: #060a16;
    --accent: #f97316;
    --accent-glow: rgba(249, 115, 22, 0.4);
    --glass: rgba(255, 255, 255, 0.03);
    --glass-border: rgba(255, 255, 255, 0.08);
    --card-inner: rgba(15, 23, 42, 0.6);
}

body { background: var(--bg-deep) !important; color: #f8fafc; font-family: 'Manrope', sans-serif; }

.pbook-page { max-width: 850px; margin: auto; padding: 60px 20px; }

/* Main Glass Card */
.pbook-glass-card {
    background: var(--glass);
    border: 1px solid var(--glass-border);
    padding: 50px;
    border-radius: 40px;
    backdrop-filter: blur(40px);
    box-shadow: 0 40px 100px rgba(0,0,0,0.5);
    position: relative;
    overflow: hidden;
}

/* Futuristic background glow */
.pbook-glass-card::before {
    content: ""; position: absolute; top: -10%; right: -10%;
    width: 300px; height: 300px; background: var(--accent);
    filter: blur(150px); opacity: 0.1; z-index: -1;
}

.pbook-header { text-align: center; margin-bottom: 40px; }
.pbook-header h2 { font-family: 'Sora'; font-size: 32px; font-weight: 800; margin: 0; background: linear-gradient(to right, #fff, #94a3b8); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
.pbook-header p { color: var(--accent); letter-spacing: 4px; text-transform: uppercase; font-size: 10px; font-weight: 800; margin-top: 10px; }

/* Visual Manifest Summary */
.manifest-summary {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 20px;
    margin-bottom: 40px;
}

.summary-box {
    background: var(--card-inner);
    border: 1px solid var(--glass-border);
    padding: 25px;
    border-radius: 24px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.summary-label { font-size: 10px; color: #64748b; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 5px; font-weight: 700; }
.summary-value { font-family: 'Sora'; font-size: 18px; color: #fff; font-weight: 700; }
.summary-value.highlight { color: var(--accent); }

/* Form Elements */
.pbook-form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 25px; }
.full-width { grid-column: 1 / -1; }

.input-container { position: relative; }
.input-container label { display: block; font-size: 11px; color: #94a3b8; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 700; }

.pbook-input {
    width: 100%;
    padding: 16px 20px;
    background: rgba(0,0,0,0.3) !important;
    border: 1px solid var(--glass-border);
    border-radius: 16px;
    color: white;
    font-size: 15px;
    transition: 0.3s;
}

.pbook-input:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 20px var(--accent-glow);
    background: rgba(0,0,0,0.5) !important;
}

/* Button Styling */
.pbook-btn {
    grid-column: 1 / -1;
    padding: 22px;
    background: var(--accent);
    color: white;
    border: none;
    border-radius: 20px;
    font-weight: 800;
    font-size: 16px;
    text-transform: uppercase;
    letter-spacing: 3px;
    cursor: pointer;
    margin-top: 20px;
    box-shadow: 0 15px 35px var(--accent-glow);
    transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.pbook-btn:hover {
    transform: translateY(-5px) scale(1.02);
    box-shadow: 0 25px 50px var(--accent-glow);
    filter: brightness(1.1);
}

.fare-badge {
    display: inline-block;
    background: rgba(249, 115, 22, 0.1);
    border: 1px solid var(--accent);
    padding: 4px 12px;
    border-radius: 8px;
    margin-left: 10px;
    font-size: 18px;
}

@media (max-width: 768px) {
    .manifest-summary { grid-template-columns: 1fr; }
    .pbook-form-grid { grid-template-columns: 1fr; }
    .pbook-glass-card { padding: 30px; }
}
</style>

<div class="pbook-page">
    <div class="pbook-glass-card">
        <div class="pbook-header">
            <h2>Passenger Manifest</h2>
            <p>Authorization Required</p>
        </div>

        <div class="manifest-summary">
            <div class="summary-box">
                <span class="summary-label">Route Corridor</span>
                <span class="summary-value"><?= htmlspecialchars($sched['source']) ?> <span style="color:var(--accent)">⇢</span> <?= htmlspecialchars($sched['destination']) ?></span>
                
                <div style="margin-top: 15px; display: flex; gap: 20px;">
                    <div>
                        <span class="summary-label">Assigned Vessel</span>
                        <span class="summary-value" style="font-size:14px;"><?= htmlspecialchars($sched['pod_name']) ?></span>
                    </div>
                    <div>
                        <span class="summary-label">Date</span>
                        <span class="summary-value" style="font-size:14px;"><?= date('d M, Y', strtotime($travel_date)) ?></span>
                    </div>
                </div>
            </div>

            <div class="summary-box" style="align-items: center; border-color: var(--accent);">
                <span class="summary-label">Selected Seats</span>
                <span class="summary-value highlight" style="font-size: 28px;"><?= $seat_names_display ?></span>
            </div>
        </div>

        <form method="POST" class="pbook-form-grid">
            <input type="hidden" name="fare" value="<?= $sched['fare'] ?>">
            <input type="hidden" name="selected_seats" value="<?= htmlspecialchars($selected_seats) ?>">

            <div class="input-container full-width">
                <label>Legal Passenger Name</label>
                <input type="text" name="passenger_name" class="pbook-input" placeholder="Full name as per government ID" required>
            </div>

            <div class="input-container">
                <label>Age</label>
                <input type="number" name="age" class="pbook-input" placeholder="Years" required min="1" max="110">
            </div>

            <div class="input-container">
                <label>Comm-Link (Contact)</label>
                <input type="text" name="contact" class="pbook-input" placeholder="+91 XXXXX XXXXX" required>
            </div>

            <?php 
                $num_seats = count(explode(",", $selected_seats));
                $total_display = number_format($sched['fare'] * $num_seats);
            ?>

            <button type="submit" name="book" class="pbook-btn">
                Confirm & Pay <span class="fare-badge">₹<?= $total_display ?></span>
            </button>
        </form>
    </div>
</div>

<?php include("../includes/footer.php"); ?>