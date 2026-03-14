<?php
include("../includes/auth_check.php");
include("../config/db.php");
include("../includes/passenger_header.php");

$schedule_id = intval($_GET['schedule_id']);
$travel_date = $_GET['date'] ?? date('Y-m-d');

$query = "SELECT c.* FROM coaches c 
          INNER JOIN schedules s ON s.pod_id = c.pod_id 
          WHERE s.id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $schedule_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<style>
:root {
    --bg-deep: #060a16;
    --accent: #f97316;
    --accent-glow: rgba(249, 115, 22, 0.4);
    --glass: rgba(255, 255, 255, 0.03);
    --glass-border: rgba(255, 255, 255, 0.1);
    --text-dim: #94a3b8;
}

body { background: var(--bg-deep) !important; color: #f8fafc; font-family: 'Manrope', sans-serif; }

.seat-page-center { width: 100%; display: flex; flex-direction: column; align-items: center; padding: 40px 20px; }

.section-heading { text-align: center; margin-bottom: 25px; }
.section-heading h2 { font-family: 'Sora'; font-size: 28px; margin: 0; background: linear-gradient(90deg, #fff, var(--accent)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
.section-heading p { color: var(--text-dim); font-size: 11px; text-transform: uppercase; letter-spacing: 2px; margin-top: 5px; }

.coach-list { display: flex; gap: 12px; margin-bottom: 35px; }
.coach-btn { 
    padding: 12px 22px; background: var(--glass); border: 1px solid var(--glass-border); 
    color: white; border-radius: 12px; cursor: pointer; transition: 0.3s; font-size: 14px;
}
.coach-btn.active { background: var(--accent); border-color: var(--accent); box-shadow: 0 0 15px var(--accent-glow); }

.seat-stats { display: flex; gap: 15px; margin-bottom: 35px; }
.stat-box { 
    background: rgba(255,255,255,0.02); border: 1px solid var(--glass-border); 
    padding: 15px 25px; border-radius: 20px; text-align: center; min-width: 120px;
}
.stat-box h3 { font-size: 9px; color: var(--text-dim); text-transform: uppercase; margin: 0; }
.stat-box p { font-family: 'Sora'; font-size: 20px; font-weight: 800; margin: 5px 0 0; }

/* FIX: Alignment and sizing of the Map */
.seat-wrapper { 
    background: var(--glass); border: 1px solid var(--glass-border); 
    padding: 40px; border-radius: 40px; backdrop-filter: blur(10px);
    display: inline-block; /* Keeps container tight to the grid */
    margin: 0 auto;
}

#seatArea { 
    display: grid; 
    /* 2 seats (60px each) + Aisle (40px) + 2 seats (60px each) */
    grid-template-columns: 60px 60px 60px 60px 60px; 
    gap: 15px; 
    justify-content: center;
    align-items: center;
}

.seat { 
    width: 60px; height: 60px; border-radius: 12px; display: flex; 
    align-items: center; justify-content: center; font-weight: 800; 
    font-size: 14px; cursor: pointer; transition: 0.2s ease; 
    user-select: none;
}

/* FIX: Spacer for the aisle in case get_seats.php returns a div for it */
.aisle {
    grid-column: 3;
    width: 40px;
    height: 100%;
}

.available { background: #1e293b; color: #64748b; border: 1px solid #334155; }
.available:hover { border-color: var(--accent); color: #fff; transform: translateY(-2px); }
.reserved { background: var(--accent) !important; color: white !important; border: 1px solid var(--accent); }
.booked { background: #334155; color: #1e293b; cursor: not-allowed; opacity: 0.4; }

.seat-legend { display: flex; gap: 25px; margin-top: 30px; }
.legend-item { display: flex; align-items: center; gap: 8px; font-size: 12px; color: var(--text-dim); }
.legend-color { width: 14px; height: 14px; border-radius: 4px; }

.continue-btn { 
    margin-top: 40px; padding: 16px 45px; background: #10b981; color: white; 
    border: none; border-radius: 15px; font-weight: 800; cursor: pointer; transition: 0.3s;
}
.continue-btn:hover { transform: scale(1.05); filter: brightness(1.1); }
</style>

<div class="seat-page-center">
    <div class="section-heading">
       <h2>Digital Manifest</h2>
       <p>Select your transit corridor coach</p>
    </div>

    <div class="coach-list">
        <?php while($row = $result->fetch_assoc()){ ?>
            <button class="coach-btn" id="btn-coach-<?= $row['id'] ?>" onclick="loadSeats(<?= $row['id'] ?>)">
                <?= htmlspecialchars($row['coach_name']) ?>
            </button>
        <?php } ?>
    </div>

    <div class="seat-stats">
       <div class="stat-box"><h3>Capacity</h3><p id="totalSeats">0</p></div>
       <div class="stat-box"><h3>Available</h3><p id="availableSeats">0</p></div>
       <div class="stat-box"><h3>Selected</h3><p id="selectedCount" style="color:var(--accent)">0</p></div>
    </div>

    <div class="seat-wrapper">
       <div id="seatArea">
           <p style="grid-column: 1/-1; text-align: center; color: var(--text-dim);">Initialising...</p>
       </div>
    </div>

    <div class="seat-legend">
       <div class="legend-item"><span class="legend-color" style="background:#1e293b; border:1px solid #334155;"></span> Available</div>
       <div class="legend-item"><span class="legend-color" style="background:var(--accent);"></span> Selected</div>
       <div class="legend-item"><span class="legend-color" style="background:#334155;"></span> Occupied</div>
    </div>

    <button class="continue-btn" onclick="goToBooking()">Confirm Selection ➔</button>
</div>

<script>
let selectedSeats = [];

function loadSeats(coachId) {
    document.querySelectorAll('.coach-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('btn-coach-' + coachId).classList.add('active');

    fetch(`get_seats.php?coach_id=${coachId}&schedule_id=<?= $schedule_id ?>&date=<?= $travel_date ?>`)
    .then(res => res.text())
    .then(data => {
        document.getElementById("seatArea").innerHTML = data;
        
        // Sync selected seats
        selectedSeats.forEach(id => {
            let el = document.getElementById("seat-" + id);
            if(el) {
                el.classList.remove("available");
                el.classList.add("reserved");
            }
        });
        updateCounters();
    });
}

function updateCounters() {
    document.getElementById("totalSeats").innerText = document.querySelectorAll(".seat").length;
    document.getElementById("availableSeats").innerText = document.querySelectorAll(".available").length;
    document.getElementById("selectedCount").innerText = selectedSeats.length;
}

function selectSeat(seatId) {
    let seat = document.getElementById("seat-" + seatId);
    if(seat.classList.contains('booked')) return;

    if (selectedSeats.includes(seatId)) {
        fetch("unreserve_seat.php", {
            method: "POST",
            headers: {"Content-Type": "application/x-www-form-urlencoded"},
            body: `seat_id=${seatId}&schedule_id=<?= $schedule_id ?>&date=<?= $travel_date ?>`
        })
        .then(res => res.text())
        .then(data => {
            if (data.trim() == "success") {
                selectedSeats = selectedSeats.filter(id => id !== seatId);
                seat.classList.replace("reserved", "available");
                updateCounters();
            }
        });
    } else {
        fetch("reserve_seat.php", {
            method: "POST",
            headers: {"Content-Type": "application/x-www-form-urlencoded"},
            body: `seat_id=${seatId}&schedule_id=<?= $schedule_id ?>&date=<?= $travel_date ?>`
        })
        .then(res => res.text())
        .then(data => {
            if (data.trim() == "success") {
                selectedSeats.push(seatId);
                seat.classList.replace("available", "reserved");
                updateCounters();
            } else { alert("Seat no longer available."); }
        });
    }
}

function goToBooking() {
    if (selectedSeats.length == 0) { alert("Please select seats."); return; }
    window.location.href = `book.php?schedule_id=<?= $schedule_id ?>&date=<?= $travel_date ?>&seats=${selectedSeats.join(",")}`;
}

window.onload = () => {
    let first = document.querySelector('.coach-btn');
    if(first) first.click();
}
</script>
<?php include("../includes/footer.php"); ?>