<?php
include("../../includes/admin_check.php");
include("../../config/db.php");
include("../../includes/admin_header.php");

$message = "";

/* Fetch Routes */
$routes = $conn->query("SELECT * FROM routes");

/* Fetch Available Pods */
$pods = $conn->query("SELECT * FROM pods WHERE status='Available'");

/* Add Schedule */
if(isset($_POST['add_schedule']))
{
    $route_id  = intval($_POST['route_id']);
    $pod_id    = intval($_POST['pod_id']);
    $departure = $_POST['departure'];
    $arrival   = $_POST['arrival'];
    $fare      = floatval($_POST['fare']);

    /* Validation */
    if(strtotime($arrival) <= strtotime($departure))
    {
        $message = "Arrival time must be after departure time.";
    }
    else
    {
        /* Check if pod already scheduled at that time */
        $check = $conn->prepare("
            SELECT id FROM schedules 
            WHERE pod_id = ? 
            AND (
                (? BETWEEN departure_time AND arrival_time)
                OR
                (? BETWEEN departure_time AND arrival_time)
            )
        ");

        $check->bind_param("iss",$pod_id,$departure,$arrival);
        $check->execute();
        $check->store_result();

        if($check->num_rows > 0)
        {
            $message = "This pod is already scheduled for another trip at that time.";
        }
        else
        {
            $stmt = $conn->prepare("
                INSERT INTO schedules
                (route_id,pod_id,departure_time,arrival_time,fare,status,frequency)
                VALUES (?,?,?,?,?,'active','Daily')
            ");

            $stmt->bind_param("iissd",$route_id,$pod_id,$departure,$arrival,$fare);
            $stmt->execute();
            $stmt->close();

            echo "<script>alert('Schedule Added Successfully');window.location.href='view_schedule.php';</script>";
            exit();
        }

        $check->close();
    }
}
?>

<style>
:root {
--bg-deep:#060a16;
--accent:#f97316;
--glass-border:rgba(255,255,255,0.1);
--glass:rgba(255,255,255,0.03);
}

body{
background:var(--bg-deep);
color:#fff;
font-family:'Manrope',sans-serif;
}

.adm-page{
min-height:calc(100vh - 80px);
display:flex;
align-items:center;
justify-content:center;
padding:40px;
}

.adm-box{
width:100%;
max-width:520px;
background:var(--glass);
border:1px solid var(--glass-border);
padding:40px;
border-radius:30px;
}

.adm-box h2{
text-align:center;
font-family:'Sora';
margin-bottom:30px;
}

.adm-box span{color:var(--accent);}

.adm-form label{
display:block;
font-size:12px;
margin-top:15px;
color:var(--accent);
font-weight:700;
}

.adm-form select,
.adm-form input{
width:100%;
padding:12px;
margin-top:6px;
background:#0f172a;
border:1px solid var(--glass-border);
border-radius:10px;
color:#fff;
}

.adm-btn{
margin-top:30px;
width:100%;
padding:14px;
border:none;
border-radius:12px;
background:var(--accent);
font-weight:800;
cursor:pointer;
}

.msg{
text-align:center;
margin-bottom:15px;
color:#f87171;
font-size:13px;
}

select option{
background:#111827;
}
</style>

<div class="adm-page">
<div class="adm-box">

<h2>Add <span>Travel Schedule</span></h2>

<?php if($message!=""){ ?>
<div class="msg"><?php echo $message; ?></div>
<?php } ?>

<form method="POST" class="adm-form">

<label>Select Route</label>
<select name="route_id" required>
<option value="">-- Choose Route --</option>
<?php while($row=$routes->fetch_assoc()){ ?>
<option value="<?= $row['id'] ?>">
<?= htmlspecialchars($row['source']) ?> → <?= htmlspecialchars($row['destination']) ?>
</option>
<?php } ?>
</select>

<label>Select Pod</label>
<select name="pod_id" required>
<option value="">-- Select Pod --</option>
<?php while($row=$pods->fetch_assoc()){ ?>
<option value="<?= $row['id'] ?>">
<?= htmlspecialchars($row['pod_name']) ?> (<?= $row['capacity'] ?> seats)
</option>
<?php } ?>
</select>

<label>Departure Time</label>
<input type="datetime-local" name="departure" required>

<label>Arrival Time</label>
<input type="datetime-local" name="arrival" required>

<label>Ticket Fare (USD)</label>
<input type="number" step="0.01" name="fare" required>

<button type="submit" name="add_schedule" class="adm-btn">
Add Schedule
</button>

</form>

</div>
</div>

<?php include("../../includes/footer.php"); ?>