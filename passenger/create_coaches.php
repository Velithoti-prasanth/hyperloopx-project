<?php
include("../config/db.php");

/* coaches you want */
$coach_list = ['A1','A2','B1','B2'];

/* get all schedules */
$schedules = $conn->query("SELECT id FROM schedules");

while($sch = $schedules->fetch_assoc()){

    $schedule_id = $sch['id'];

    foreach($coach_list as $coach){

        // insert coach
        $stmt = $conn->prepare("
        INSERT INTO coaches(schedule_id,coach_name)
        VALUES(?,?)
        ");
        $stmt->bind_param("is",$schedule_id,$coach);
        $stmt->execute();

        $coach_id = $conn->insert_id;

        // insert 20 seats automatically
        for($i=1;$i<=20;$i++){

            $seat_no = $coach."-".$i;

            $seat = $conn->prepare("
            INSERT INTO seats(coach_id,seat_number)
            VALUES(?,?)
            ");
            $seat->bind_param("is",$coach_id,$seat_no);
            $seat->execute();
        }
    }
}

echo "Coaches and seats created successfully!";
?>