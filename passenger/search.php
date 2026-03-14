<?php
include("../includes/auth_check.php");
include("../config/db.php");

/* ===== DATE & TIME CONSTRAINTS ===== */
// Set timezone to ensure global accuracy (Adjust 'Asia/Kolkata' to your local zone)
date_default_timezone_set('Asia/Kolkata'); 

$today = date('Y-m-d');
$current_time = date('H:i:s');
$max_date = date('Y-m-d', strtotime('+1 month'));

$results = null;
$source = $destination = "";
$search_date = $today; 

/* ===== SEARCH LOGIC ===== */
if (isset($_GET['search'])) {
    $source = $_GET['source'] ?? '';
    $destination = $_GET['destination'] ?? '';
    $search_date = $_GET['travel_date'] ?? $today;

    // Logic: 
    // 1. Match Route.
    // 2. If search_date is TODAY, only show departures GREATER than current time.
    // 3. If search_date is FUTURE, show all departures.
    
    $query = "
        SELECT s.id AS schedule_id, r.source, r.destination,
               p.pod_name, s.departure_time, s.arrival_time, s.fare
        FROM schedules s
        JOIN routes r ON s.route_id = r.id
        JOIN pods p ON s.pod_id = p.id
        WHERE r.source = ? AND r.destination = ?
    ";

    // If searching for today, filter by time
    if ($search_date == $today) {
        $query .= " AND TIME(s.departure_time) > TIME(?) ";
    }

    $query .= " ORDER BY TIME(s.departure_time) ASC";

    $stmt = $conn->prepare($query);
    
    if ($search_date == $today) {
        $stmt->bind_param("sss", $source, $destination, $current_time);
    } else {
        $stmt->bind_param("ss", $source, $destination);
    }

    $stmt->execute();
    $results = $stmt->get_result();
    $stmt->close();
}

// Fetch dynamic dropdown lists
$sources = $conn->query("SELECT DISTINCT source FROM routes");
$destinations = $conn->query("SELECT DISTINCT destination FROM routes");
?>

<?php include("../includes/passenger_header.php"); ?>

<style>
:root {
    --bg-deep: #060a16;
    --accent: #f97316;
    --accent-glow: rgba(249, 115, 22, 0.4);
    --glass: rgba(255, 255, 255, 0.03);
    --glass-border: rgba(255, 255, 255, 0.1);
    --text-dim: #94a3b8;
}

body { 
    background-color: var(--bg-deep) !important; 
    color: #f8fafc; 
    font-family: 'Manrope', sans-serif; 
    margin: 0;
}

.psearch-page {
    max-width: 1200px;
    margin: auto;
    padding: 40px 20px 100px;
}

.psearch-box {
    background: var(--glass);
    border: 1px solid var(--glass-border);
    padding: 45px;
    border-radius: 40px;
    backdrop-filter: blur(20px);
    box-shadow: 0 40px 100px rgba(0,0,0,0.5);
    margin-bottom: 50px;
    position: relative;
    overflow: hidden;
}

.psearch-box::before {
    content: '';
    position: absolute;
    top: 0; left: 0; width: 100%; height: 2px;
    background: linear-gradient(90deg, transparent, var(--accent), transparent);
}

.psearch-box h2 {
    font-family: 'Sora', sans-serif;
    font-size: 30px;
    margin-bottom: 35px;
    text-align: center;
}

.psearch-box h2 span { color: var(--accent); }

.psearch-form {
    display: grid;
    grid-template-columns: 1fr 1fr 1.2fr auto;
    gap: 20px;
    align-items: flex-end;
}

.psearch-group label {
    display: block;
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: 2px;
    color: var(--text-dim);
    margin-bottom: 12px;
    font-weight: 800;
}

.psearch-group select, 
.psearch-group input[type="date"] {
    width: 100%;
    padding: 16px;
    background: #0f172a !important;
    border: 1px solid var(--glass-border);
    border-radius: 15px;
    color: #ffffff !important;
    font-size: 15px;
    transition: all 0.3s ease;
    cursor: pointer;
}

.psearch-group select option {
    background-color: #0f172a;
    color: #ffffff;
}

::-webkit-calendar-picker-indicator {
    filter: invert(1);
    cursor: pointer;
}

.psearch-btn {
    padding: 16px 35px;
    background: var(--accent);
    color: #fff;
    border: none;
    border-radius: 15px;
    font-weight: 800;
    text-transform: uppercase;
    cursor: pointer;
    transition: 0.3s;
    box-shadow: 0 10px 20px var(--accent-glow);
}

.psearch-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 30px var(--accent-glow);
}

.psearch-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
    gap: 25px;
    animation: fadeIn 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

.psearch-card {
    background: rgba(255, 255, 255, 0.02);
    border: 1px solid var(--glass-border);
    padding: 30px;
    border-radius: 35px;
    transition: 0.4s;
    position: relative;
}

.psearch-card:hover {
    border-color: var(--accent);
    background: rgba(255, 255, 255, 0.04);
}

.route-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 1px solid rgba(255,255,255,0.05);
}

.station-name { font-family: 'Sora'; font-size: 18px; font-weight: 700; color: #fff; }
.route-arrow { color: var(--accent); font-size: 20px; text-shadow: 0 0 10px var(--accent-glow); }

.trip-details {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 30px;
}

.trip-details div span {
    display: block;
    font-size: 9px;
    text-transform: uppercase;
    color: var(--text-dim);
    margin-bottom: 6px;
}

.trip-details div strong { font-size: 15px; color: #f1f5f9; }

.fare-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: rgba(0,0,0,0.3);
    padding: 18px 22px;
    border-radius: 22px;
    border: 1px solid var(--glass-border);
}

.fare-price { font-size: 26px; font-family: 'Sora'; font-weight: 800; color: var(--accent); }

.psearch-book {
    background: var(--accent);
    color: white;
    padding: 12px 25px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 800;
    font-size: 12px;
    text-transform: uppercase;
}

.psearch-info {
    grid-column: 1 / -1;
    padding: 60px;
    text-align: center;
    background: var(--glass);
    border-radius: 40px;
    border: 1px dashed var(--glass-border);
}

.status-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    font-size: 8px;
    background: #10b981;
    color: white;
    padding: 4px 8px;
    border-radius: 6px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

@media (max-width: 1000px) { .psearch-form { grid-template-columns: 1fr; } }
</style>

<div class="psearch-page">
    <div class="psearch-box">
        <h2>Find Your <span>Next Journey</span></h2>

        <form method="GET" class="psearch-form">
            <div class="psearch-group">
                <label>Origin Terminal</label>
                <select name="source" required>
                    <option value="">Select Origin</option>
                    <?php while($s = $sources->fetch_assoc()): ?>
                        <option value="<?= htmlspecialchars($s['source']) ?>" <?= ($source === $s['source']) ? "selected" : "" ?>>
                            <?= htmlspecialchars($s['source']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="psearch-group">
                <label>Destination Terminal</label>
                <select name="destination" required>
                    <option value="">Select Destination</option>
                    <?php while($d = $destinations->fetch_assoc()): ?>
                        <option value="<?= htmlspecialchars($d['destination']) ?>" <?= ($destination === $d['destination']) ? "selected" : "" ?>>
                            <?= htmlspecialchars($d['destination']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="psearch-group">
                <label>Travel Date</label>
                <input 
                    type="date" 
                    name="travel_date" 
                    value="<?= htmlspecialchars($search_date) ?>" 
                    min="<?= $today ?>" 
                    max="<?= $max_date ?>" 
                    required
                >
            </div>

            <button type="submit" name="search" class="psearch-btn">Search Corridors</button>
        </form>
    </div>

    <?php if(isset($_GET['search'])): ?>
        <div class="psearch-grid">
            <?php if($results && $results->num_rows > 0): ?>
                <?php while($row = $results->fetch_assoc()): 
                    $time_dep = date('H:i', strtotime($row['departure_time']));
                    $time_arr = date('H:i', strtotime($row['arrival_time']));
                ?>
                    <div class="psearch-card">
                        <div class="status-badge">Available</div>
                        <div class="route-header">
                            <span class="station-name"><?= htmlspecialchars($row['source']) ?></span>
                            <span class="route-arrow">⌬</span>
                            <span class="station-name"><?= htmlspecialchars($row['destination']) ?></span>
                        </div>

                        <div class="trip-details">
                            <div>
                                <span>Departure</span>
                                <strong><?= $time_dep ?></strong>
                            </div>
                            <div>
                                <span>Est. Arrival</span>
                                <strong><?= $time_arr ?></strong>
                            </div>
                            <div>
                                <span>Vessel Pod</span>
                                <strong><?= htmlspecialchars($row['pod_name']) ?></strong>
                            </div>
                            <div>
                                <span>Boarding Date</span>
                                <strong><?= date('d M, Y', strtotime($search_date)) ?></strong>
                            </div>
                        </div>

                        <div class="fare-section">
                            <div>
                                <span style="font-size: 9px; color: var(--text-dim); text-transform: uppercase;">Transit Fare</span>
                                <div class="fare-price">₹<?= number_format($row['fare'], 0) ?></div>
                            </div>
                             <a href="seat_selection.php?schedule_id=<?= $row['schedule_id'] ?>&date=<?= $search_date ?>" class="psearch-book"> 
                                Reserve ➔
                            </a> 
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="psearch-info">
                    <div style="font-size: 40px; margin-bottom: 20px;">📡</div>
                    <h3>No Active Corridors Found</h3>
                    <p>Pods for this route have already departed for today or no schedules exist. Try a different date.</p>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php include("../includes/footer.php"); ?>