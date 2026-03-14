<?php
ob_start();
include("../includes/auth_check.php");
include("../config/db.php");

// 1. Handle Cancellation
if (isset($_GET['cancel_id'])) {
    $cancel_id = intval($_GET['cancel_id']);
    $user_id = $_SESSION['user_id'];
    if ($cancel_id > 0) {
        // Can only delete if not confirmed (paid)
        $stmt = $conn->prepare("DELETE FROM bookings WHERE id=? AND user_id=? AND status != 'Confirmed'");
        $stmt->bind_param("ii", $cancel_id, $user_id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: my_bookings.php");
    exit();
}

// 2. Fetch User Bookings
$user_id = $_SESSION['user_id'];
$current_time = time(); 

$query = "
    SELECT b.*, s.departure_time as sched_time, s.arrival_time, r.source, r.destination, p.pod_name
    FROM bookings b
    JOIN schedules s ON b.schedule_id = s.id
    JOIN routes r ON s.route_id = r.id
    JOIN pods p ON s.pod_id = p.id
    WHERE b.user_id = ?
    ORDER BY b.travel_date DESC, s.departure_time DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$upcoming = [];
$past = [];
while ($row = $result->fetch_assoc()) {
    // Correctly combine date and time for comparison
    $dep_time = date('H:i:s', strtotime($row['sched_time']));
    $trip_datetime = $row['travel_date'] . ' ' . $dep_time;
    
    // Compare date strings directly or via timestamps
    if (strtotime($trip_datetime) < time()) {
        $past[] = $row;
    } else {
        $upcoming[] = $row;
    }
}
$stmt->close();

include("../includes/passenger_header.php");
?>

<style>
:root {
    --bg-deep: #060a16;
    --accent: #f97316;
    --glass: rgba(255, 255, 255, 0.03);
    --glass-border: rgba(255, 255, 255, 0.1);
    --text-muted: #94a3b8;
}

body { background: var(--bg-deep) !important; color: #f8fafc; font-family: 'Manrope', sans-serif; }

.m-page { max-width: 1000px; margin: auto; padding: 40px 20px; }

.m-header { margin-bottom: 40px; border-left: 4px solid var(--accent); padding-left: 20px; }
.m-header h2 { font-size: 28px; font-weight: 800; margin: 0; }
.m-header p { color: var(--text-muted); margin-top: 5px; }

.section-title { 
    margin: 40px 0 20px; font-size: 14px; font-weight: 700; color: var(--accent); 
    text-transform: uppercase; letter-spacing: 1px; display: flex; align-items: center; gap: 10px;
}
.section-title::after { content: ""; height: 1px; flex: 1; background: var(--glass-border); }

.m-grid { display: flex; flex-direction: column; gap: 15px; }

.m-card {
    background: var(--glass);
    border: 1px solid var(--glass-border);
    border-radius: 20px;
    padding: 20px 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: 0.3s;
}

.m-card:hover { border-color: rgba(249, 115, 22, 0.4); background: rgba(255, 255, 255, 0.05); }

.route-info h3 { margin: 0; font-size: 18px; font-weight: 700; }
.route-info p { margin: 5px 0 0; font-size: 13px; color: var(--text-muted); }

.time-info { text-align: center; }
.time-info span { display: block; font-size: 11px; color: var(--text-muted); text-transform: uppercase; margin-bottom: 3px; }
.time-info strong { font-size: 15px; }

.status-box { text-align: center; min-width: 100px; }
.badge {
    padding: 5px 12px; border-radius: 8px; font-size: 11px; font-weight: 700;
}
.confirmed { background: rgba(34, 197, 94, 0.1); color: #4ade80; border: 1px solid rgba(34, 197, 94, 0.2); }
.pending { background: rgba(249, 115, 22, 0.1); color: var(--accent); border: 1px solid rgba(249, 115, 22, 0.2); }

.m-btn {
    padding: 10px 15px; border-radius: 10px; font-size: 12px; font-weight: 700; 
    text-decoration: none; transition: 0.2s;
}
.btn-primary { background: #fff; color: #000; }
.btn-primary:hover { background: var(--accent); color: #fff; }
.btn-outline { border: 1px solid var(--glass-border); color: var(--text-muted); }

@media (max-width: 768px) {
    .m-card { flex-direction: column; text-align: center; gap: 20px; }
}
</style>

<div class="m-page">
    <div class="m-header">
        <h2>My Bookings</h2>
        <p>Manage your upcoming trips and view past history.</p>
    </div>

    <div class="section-title">Upcoming Trips</div>
    <div class="m-grid">
        <?php if (!empty($upcoming)): ?>
            <?php foreach ($upcoming as $row): ?>
                <div class="m-card">
                    <div class="route-info">
                        <h3><?= htmlspecialchars($row['source']) ?> ➔ <?= htmlspecialchars($row['destination']) ?></h3>
                        <p>Passenger: <?= htmlspecialchars($row['passenger_name']) ?> • Pod: <?= htmlspecialchars($row['pod_name']) ?></p>
                    </div>

                    <div class="time-info">
                        <span>Departure</span>
                        <strong><?= date('M d, Y', strtotime($row['travel_date'])) ?> at <?= date('H:i', strtotime($row['sched_time'])) ?></strong>
                    </div>

                    <div class="status-box">
                        <div class="badge <?= ($row['status'] == 'Confirmed') ? 'confirmed' : 'pending' ?>">
                            <?= $row['status'] ?>
                        </div>
                    </div>

                    <div class="actions">
                        <?php if ($row['status'] == 'Pending'): ?>
                            <a href="payment.php?booking_id=<?= $row['id'] ?>" class="m-btn btn-primary">Pay Now</a>
                            <a href="?cancel_id=<?= $row['id'] ?>" class="m-btn btn-outline" style="color:#ef4444;" onclick="return confirm('Cancel this booking?')">Cancel</a>
                        <?php else: ?>
                            <a href="ticket.php?booking_id=<?= $row['id'] ?>" class="m-btn btn-primary">View Ticket</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="color: var(--text-muted); padding: 20px;">No upcoming trips scheduled.</p>
        <?php endif; ?>
    </div>

    <div class="section-title" style="color: var(--text-muted);">Past Journeys</div>
    <div class="m-grid" style="opacity: 0.6;">
        <?php if (!empty($past)): ?>
            <?php foreach ($past as $row): ?>
                <div class="m-card">
                    <div class="route-info">
                        <h3><?= htmlspecialchars($row['source']) ?> to <?= htmlspecialchars($row['destination']) ?></h3>
                        <p>PNR: <?= $row['pnr_number'] ?></p>
                    </div>

                    <div class="time-info">
                        <span>Completed On</span>
                        <strong><?= date('M d, Y', strtotime($row['travel_date'])) ?></strong>
                    </div>

                    <div class="status-box">
                        <div class="badge" style="background: rgba(255,255,255,0.05); color: var(--text-muted);">Completed</div>
                    </div>

                    <div class="actions">
                        <a href="ticket.php?booking_id=<?= $row['id'] ?>" class="m-btn btn-outline">Receipt</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="color: var(--text-muted); padding: 20px;">No past trips found.</p>
        <?php endif; ?>
    </div>
</div>

<?php include("../includes/footer.php"); ?>