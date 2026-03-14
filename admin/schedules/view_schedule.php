<?php
include("../../includes/admin_check.php");
include("../../config/db.php");
include("../../includes/admin_header.php"); 

$result = $conn->query("
    SELECT s.id, r.source, r.destination, p.pod_name,
           s.departure_time, s.arrival_time, s.fare
    FROM schedules s
    JOIN routes r ON s.route_id = r.id
    JOIN pods p ON s.pod_id = p.id
");
?>

<style>
:root {
    --bg-deep: #060a16;
    --accent: #f97316;
    --glass-surface: rgba(255, 255, 255, 0.03);
    --glass-border: rgba(255, 255, 255, 0.08);
    --text-dim: #94a3b8;
    --danger: #ef4444;
    --success: #22c55e;
}

body {
    background-color: var(--bg-deep);
    color: #f8fafc;
    font-family: 'Manrope', sans-serif;
}

.adm-page {
    max-width: 1300px;
    margin: auto;
    padding: 40px 25px;
}

.adm-box {
    background: var(--glass-surface);
    backdrop-filter: blur(20px);
    border: 1px solid var(--glass-border);
    border-radius: 35px;
    padding: 40px;
}

.adm-box h2 {
    font-family: 'Sora';
    font-size: 32px;
    margin: 0;
    color: #fff;
}

.adm-top-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.btn-add {
    background: var(--accent);
    color: #000;
    padding: 12px 24px;
    border-radius: 12px;
    font-weight: 800;
    text-decoration: none;
    font-size: 12px;
    text-transform: uppercase;
}

table.adm-table {
    width: 100%;
    border-collapse: collapse;
}

.adm-table th {
    text-align: left;
    padding: 20px;
    color: var(--accent);
    font-size: 11px;
    text-transform: uppercase;
    border-bottom: 1px solid var(--glass-border);
}

.adm-table td {
    padding: 22px 20px;
    border-bottom: 1px solid rgba(255,255,255,0.02);
}

.route-cell { font-weight: 700; color: #fff; }
.fare-cell { font-weight: 800; color: var(--success); }

.adm-btn-delete {
    color: var(--danger);
    text-decoration: none;
    font-size: 11px;
    font-weight: 800;
    border: 1px solid rgba(239, 68, 68, 0.2);
    padding: 6px 14px;
    border-radius: 8px;
}
</style>

<div class="adm-page">
    <div class="adm-box">
        <div class="adm-top-actions">
            <div>
                <h2>Active Timetable</h2>
                <p style="color: var(--text-dim); font-size: 14px;">Review and manage upcoming trips.</p>
            </div>
            <a href="add_schedule.php" class="btn-add">+ Add Trip</a>
        </div>

        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Trip Route</th>
                        <th>Pod Name</th>
                        <th>Leaves At</th>
                        <th>Arrives At</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()){ ?>
                    <tr>
                        <td style="color: var(--text-dim);">#<?= str_pad($row['id'], 3, '0', STR_PAD_LEFT) ?></td>
                        <td class="route-cell">
                            <?= htmlspecialchars($row['source']) ?> to <?= htmlspecialchars($row['destination']) ?>
                        </td>
                        <td>
                            <span style="background: rgba(255,255,255,0.05); padding: 4px 10px; border-radius: 6px; font-size: 12px;">
                                <?= htmlspecialchars($row['pod_name']) ?>
                            </span>
                        </td>
                        <td><?= date('h:i A', strtotime($row['departure_time'])) ?></td>
                        <td><?= date('h:i A', strtotime($row['arrival_time'])) ?></td>
                        <td class="fare-cell">$<?= number_format($row['fare'], 2) ?></td>
                        <td>
                            <a href="delete_schedule.php?id=<?= $row['id'] ?>" 
                               class="adm-btn-delete" 
                               onclick="return confirm('Cancel this trip?')">Cancel Trip</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include("../../includes/footer.php"); ?>