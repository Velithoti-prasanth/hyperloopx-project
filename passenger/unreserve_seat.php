<?php
include("../config/db.php");

$seat_id = intval($_POST['seat_id']);
$schedule_id = intval($_POST['schedule_id']);
$date = $_POST['date'];

/* DELETE NO MATTER WHAT STATUS */
$q = $conn->prepare("
DELETE FROM seat_reservations
WHERE seat_id=? 
AND schedule_id=? 
AND travel_date=?
");

$q->bind_param("iis",$seat_id,$schedule_id,$date);
$q->execute();

echo "success";
?>