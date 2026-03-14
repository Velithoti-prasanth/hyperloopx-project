<?php
include("../config/db.php");

$seat_id=intval($_POST['seat_id']);
$schedule_id=intval($_POST['schedule_id']);
$date=$_POST['date'];

$check=$conn->prepare("
SELECT id FROM seat_reservations
WHERE seat_id=? AND schedule_id=? AND travel_date=?
");

$check->bind_param("iis",$seat_id,$schedule_id,$date);
$check->execute();
$res=$check->get_result();

if($res->num_rows==0){

 $insert=$conn->prepare("
 INSERT INTO seat_reservations
 (seat_id,schedule_id,travel_date,status,reserved_time)
 VALUES (?,?,?,'reserved',NOW())
 ");

 $insert->bind_param("iis",$seat_id,$schedule_id,$date);
 $insert->execute();

 echo "success";

}else{
 echo "failed";
}
?>