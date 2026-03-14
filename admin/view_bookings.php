<?php
include("../includes/admin_check.php");
include("../config/db.php");
include("../includes/admin_header.php"); 

/* Fetch all bookings with clear details */
$result = $conn->query("
    SELECT 
        b.id,
        b.passenger_name,
        b.age,
        b.contact,
        b.fare,
        b.status,
        s.departure_time,
        s.arrival_time,
        r.source,
        r.destination,
        p.pod_name,
        u.email
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN schedules s ON b.schedule_id = s.id
    JOIN routes r ON s.route_id = r.id
    JOIN pods p ON s.pod_id = p.id
    ORDER BY b.id DESC
");
?>

<style>
:root {
    --bg-deep: #060a16;
    --accent: #f97316;
    --accent-glow: rgba(249, 115, 22, 0.4);
    --glass-surface: rgba(255, 255, 255, 0.03);
    --glass-border: rgba(255, 255, 255, 0.08);
    --text-dim: #94a3b8;
}

body {
    background-color: var(--bg-deep);
    background-image: radial-gradient(circle at 50% -20%, rgba(249, 115, 22, 0.1), transparent 50%);
    color: #f8fafc;
    font-family: 'Manrope', sans-serif;
}

.admin-page {
    max-width: 1400px;
    margin: auto;
    padding: 40px 25px;
}

/* ===== DATA CONTAINER ===== */
.data-container {
    background: var(--glass-surface);
    backdrop-filter: blur(20px);
    border: 1px solid var(--glass-border);
    border-radius: 35px;
    padding: 40px;
    box-shadow: 0 40px 100px rgba(0,0,0,0.5);
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 35px;
}

.page-header h2 {
    font-family: 'Sora';
    font-size: 28px;
    margin: 0;
    background: linear-gradient(to right, #fff, var(--text-dim));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

/* ===== THEMED TABLE ===== */
.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1000px;
}

th {
    text-align: left;
    padding: 18px 15px;
    color: var(--accent);
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1px;
    border-bottom: 1px solid var(--glass-border);
}

td {
    padding: 20px 15px;
    border-bottom: 1px solid rgba(255,255,255,0.03);
    font-size: 14px;
    color: #cbd5e1;
}

tr:hover td {
    background: rgba(255, 255, 255, 0.02);
    color: #fff;
}

/* Status Badges */
.status-pill {
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    border: 1px solid transparent;
}

.status-confirmed { 
    background: rgba(74, 222, 128, 0.1); 
    color: #4ade80; 
    border-color: rgba(74, 222, 128, 0.2); 
}

.status-pending { 
    background: rgba(250, 204, 21, 0.1); 
    color: #facc15; 
    border-color: rgba(250, 204, 21, 0.2); 
}

/* Utility Classes */
.pnr-id { font-family: monospace; color: var(--accent); font-weight: 800; }
.route-text { font-weight: 600; color: #fff; }
.sub-text { font-size: 12px; color: var(--text-dim); display: block; margin-top: 4px; }

.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: var(--text-dim);
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    transition: 0.3s;
}

.btn-back:hover { color: var(--accent); }

/* Scrollbar Styling */
::-webkit-scrollbar { width: 8px; height: 8px; }
::-webkit-scrollbar-track { background: var(--bg-deep); }
::-webkit-scrollbar-thumb { background: var(--glass-border); border-radius: 10px; }
::-webkit-scrollbar-thumb:hover { background: var(--accent); }

</style>

<div class="admin-page">
    <div class="data-container">
        
        <div class="page-header">
            <div>
                <a href="dashboard.php" class="btn-back">⬅ Back to Dashboard</a>
                <h2>Passenger Bookings</h2>
            </div>
            <div style="text-align: right">
                <span style="font-size: 11px; color: var(--accent); font-weight: 800; letter-spacing: 1px;">SHOWING ALL RECORDS</span>
            </div>
        </div>

        <div class="table-wrapper">
            <?php if ($result->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Booking ID</th>
                            <th>Passenger</th>
                            <th>Travel Path</th>
                            <th>Time Schedule</th>
                            <th>Price</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td class="pnr-id">#<?= str_pad($row['id'], 5, '0', STR_PAD_LEFT) ?></td>
                            <td>
                                <span class="route-text"><?= htmlspecialchars($row['passenger_name']) ?></span>
                                <span class="sub-text"><?= htmlspecialchars($row['email']) ?></span>
                            </td>
                            <td>
                                <span class="route-text"><?= htmlspecialchars($row['source']) ?> to <?= htmlspecialchars($row['destination']) ?></span>
                                <span class="sub-text">Assigned Pod: <?= htmlspecialchars($row['pod_name']) ?></span>
                            </td>
                            <td>
                                <span class="route-text"><?= date('h:i A', strtotime($row['departure_time'])) ?> - <?= date('h:i A', strtotime($row['arrival_time'])) ?></span>
                                <span class="sub-text">Local Time</span>
                            </td>
                            <td style="font-weight: 700; color: #fff;">$<?= number_format($row['fare'], 2) ?></td>
                            <td>
                                <span class="status-pill <?= ($row['status'] == 'Confirmed') ? 'status-confirmed' : 'status-pending' ?>">
                                    <?= htmlspecialchars($row['status']) ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div style="text-align:center; padding: 50px; color: var(--text-dim);">
                    <p>No customer bookings found in the system.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php include("../includes/footer.php"); ?>