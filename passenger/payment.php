<?php
ob_start();
include("../includes/auth_check.php");
include("../config/db.php");

$booking_id = isset($_GET['booking_id']) ? intval($_GET['booking_id']) : 0;

if (isset($_POST['pay'])) {
    $stmt = $conn->prepare("UPDATE bookings SET status='Confirmed' WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $booking_id, $_SESSION['user_id']);
    if ($stmt->execute()) {
        $stmt->close();
        header("Location: ticket.php?booking_id=$booking_id");
        exit();
    }
}

// UPDATED QUERY: Added JOIN to seats and coaches to get Coach Details
$stmt = $conn->prepare("
    SELECT b.*, r.source, r.destination, p.pod_name, s.departure_time
    FROM bookings b
    JOIN schedules s ON b.schedule_id = s.id
    JOIN routes r ON s.route_id = r.id
    JOIN pods p ON s.pod_id = p.id
    WHERE b.id=? AND b.user_id=?
");
$stmt->bind_param("ii", $booking_id, $_SESSION['user_id']);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$booking) { die("Unauthorized Access."); }

// Convert Seat IDs to Labels AND Fetch Coach Name
$seat_display = "N/A";
$coach_display = "N/A";

if(!empty($booking['seats'])){
    $ids = $booking['seats']; 
    // Join with coaches table to get the coach name for these specific seats
    $resSeats = mysqli_query($conn, "
        SELECT s.seat_number, c.coach_name 
        FROM seats s 
        JOIN coaches c ON s.coach_id = c.id 
        WHERE s.id IN ($ids)
    ");
    
    $s_nums = [];
    $c_names = [];
    while($s_row = mysqli_fetch_assoc($resSeats)) { 
        $s_nums[] = $s_row['seat_number']; 
        $c_names[] = $s_row['coach_name'];
    }
    $seat_display = implode(", ", $s_nums);
    // Get unique coach names (in case seats are from multiple coaches, though usually one)
    $coach_display = implode(", ", array_unique($c_names));
}

include("../includes/passenger_header.php");
?>

<style>
:root { 
    --bg-deep: #060a16; 
    --accent: #f97316; 
    --accent-glow: rgba(249, 115, 22, 0.4); 
    --glass: rgba(255, 255, 255, 0.03); 
    --glass-border: rgba(255, 255, 255, 0.1); 
}
body { background: var(--bg-deep) !important; color: #f8fafc; font-family: 'Manrope', sans-serif; }
.ppay-page { max-width: 550px; margin: 60px auto; padding: 0 20px; }
.ppay-box { 
    background: var(--glass); 
    border: 1px solid var(--glass-border); 
    padding: 40px; 
    border-radius: 40px; 
    backdrop-filter: blur(25px); 
    box-shadow: 0 40px 100px rgba(0,0,0,0.5); 
    text-align: center; 
    position: relative;
    overflow: hidden;
}
/* Visual flare for the payment card */
.ppay-box::before {
    content: ""; position: absolute; top: -20%; left: -20%; width: 200px; height: 200px;
    background: var(--accent); filter: blur(100px); opacity: 0.1; z-index: -1;
}

.ppay-summary { 
    background: rgba(0,0,0,0.2); 
    padding: 25px; 
    border-radius: 25px; 
    margin: 30px 0; 
    border: 1px solid var(--glass-border); 
    text-align: left; 
}
.summary-item { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid rgba(255,255,255,0.05); }
.summary-item:last-child { border-bottom: none; }
.summary-item label { font-size: 10px; text-transform: uppercase; color: #64748b; letter-spacing: 1.5px; font-weight: 700; }
.summary-item span { font-weight: 600; font-size: 14px; color: #f1f5f9; }

.total-section { 
    margin-top: 15px; padding-top: 15px; 
    border-top: 2px dashed rgba(249, 115, 22, 0.3); 
    display: flex; justify-content: space-between; align-items: center; 
}
.total-amount { font-family: 'Sora'; font-size: 32px; font-weight: 800; color: var(--accent); }

.ppay-btn { 
    width: 100%; padding: 22px; background: var(--accent); color: #fff; 
    border: none; border-radius: 20px; font-weight: 800; text-transform: uppercase; 
    letter-spacing: 3px; cursor: pointer; box-shadow: 0 15px 35px var(--accent-glow); 
    transition: 0.4s; 
}
.ppay-btn:hover { transform: translateY(-3px); box-shadow: 0 20px 45px var(--accent-glow); filter: brightness(1.1); }

.pnr-display { background: rgba(249, 115, 22, 0.1); color: var(--accent); padding: 4px 12px; border-radius: 8px; font-family: monospace; font-weight: 700; }
</style>

<div class="ppay-page">
    <div class="ppay-box">
        <div style="font-size: 48px; margin-bottom: 15px;">💳</div>
        <h2 style="font-family:'Sora'; font-weight: 800; margin-bottom: 5px;">Secure Checkout</h2>
        <p style="color:#94a3b8; font-size:11px; text-transform: uppercase; letter-spacing: 2px;">
            PNR: <span class="pnr-display"><?= $booking['pnr_number'] ?></span>
        </p>

        <div class="ppay-summary">
            <div class="summary-item"><label>Passenger</label><span><?= htmlspecialchars($booking['passenger_name']) ?></span></div>
            
            <div class="summary-item"><label>Vessel Coach</label><span style="color:#fff"><?= htmlspecialchars($coach_display) ?></span></div>
            
            <div class="summary-item"><label>Assigned Seats</label><span style="color:var(--accent)"><?= $seat_display ?></span></div>
            
            <div class="summary-item"><label>Travel Date</label><span><?= date('d M, Y', strtotime($booking['travel_date'])) ?></span></div>
            <div class="summary-item"><label>Corridor</label><span><?= htmlspecialchars($booking['source']) ?> ➔ <?= htmlspecialchars($booking['destination']) ?></span></div>
            
            <div class="total-section">
                <span style="font-weight:800; color:#64748b; font-size: 12px;">TOTAL FARE</span>
                <span class="total-amount">₹<?= number_format($booking['fare'], 0) ?></span>
            </div>
        </div>

        <form method="POST">
            <button type="submit" name="pay" class="ppay-btn">Authorize & Confirm ➔</button>
        </form>
        
        <p style="margin-top: 25px; font-size: 10px; color: #475569;">
            🔒 Encrypted Transaction via HyperloopX Secure Node
        </p>
    </div>
</div>

<?php include("../includes/footer.php"); ?>