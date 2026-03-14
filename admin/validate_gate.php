<?php
include("../config/db.php");

$pnr = isset($_GET['pnr']) ? $_GET['pnr'] : '';
$response = ["status" => "error", "message" => "INITIALLY GATE IS CLOSED", "color" => "#f87171"];

if ($pnr) {
    $res = $conn->query("SELECT * FROM bookings WHERE pnr_number = '$pnr'");
    if ($res->num_rows > 0) {
        $booking = $res->fetch_assoc();
        
        if ($booking['status'] === 'Boarded') {
            $response = ["status" => "denied", "message" => "ALREADY SCANNED", "color" => "#fbbf24"];
        } else {
            $conn->query("UPDATE bookings SET status = 'Boarded' WHERE pnr_number = '$pnr'");
            $response = ["status" => "success", "message" => "ACCESS GRANTED", "color" => "#4ade80"];
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { background: #020617; color: white; font-family: sans-serif; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
        .gate-screen { 
            text-align: center; border: 4px solid <?= $response['color'] ?>; 
            padding: 50px; border-radius: 50px; width: 80%; max-width: 400px;
            box-shadow: 0 0 50px <?= $response['color'] ?>;
        }
        .status-icon { font-size: 80px; margin-bottom: 20px; }
        h1 { font-size: 40px; margin: 0; color: <?= $response['color'] ?>; }
        .pnr { margin-top: 20px; opacity: 0.5; font-family: monospace; }
    </style>
</head>
<body>
    <div class="gate-screen">
        <div class="status-icon">
            <?= ($response['status'] == 'success') ? '🔓' : '🔒' ?>
        </div>
        <h1><?= $response['message'] ?></h1>
        <div class="pnr">ID: <?= htmlspecialchars($pnr) ?></div>
        <p>Terminal A-1 Gate Control</p>
        <P>Scan The QR To Open</P>
    </div>
</body>
</html>