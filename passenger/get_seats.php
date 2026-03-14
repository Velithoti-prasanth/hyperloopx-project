<?php
include("../config/db.php");

$coach_id=intval($_GET['coach_id']);
$schedule_id=intval($_GET['schedule_id']);
$date=$_GET['date'];

$q=$conn->prepare("
SELECT s.id,s.seat_number,
COALESCE(r.status,'available') AS status
FROM seats s
LEFT JOIN seat_reservations r
ON s.id=r.seat_id
AND r.schedule_id=?
AND r.travel_date=?
WHERE s.coach_id=?
");

$q->bind_param("isi",$schedule_id,$date,$coach_id);
$q->execute();
$res=$q->get_result();

while($row=$res->fetch_assoc()){

 echo "<div class='seat ".$row['status']."'
 id='seat-".$row['id']."'
 onclick='selectSeat(".$row['id'].")'>
 ".$row['seat_number']."
 </div>";
}
?>