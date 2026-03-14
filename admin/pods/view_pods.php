<?php
include("../../includes/admin_check.php");
include("../../config/db.php");
include("../../includes/admin_header.php"); 

$result = $conn->query("SELECT * FROM pods");
?>

<style>
:root {
    --bg-deep: #060a16;
    --accent: #f97316;
    --glass-surface: rgba(255, 255, 255, 0.03);
    --glass-border: rgba(255, 255, 255, 0.08);
    --text-dim: #94a3b8;
    --success: #22c55e;
    --warning: #f59e0b;
    --danger: #ef4444;
}

body {
    background-color: var(--bg-deep);
    color: #f8fafc;
    font-family: 'Manrope', sans-serif;
}

.adm-page {
    max-width: 1100px;
    margin: auto;
    padding: 40px 25px;
}

.adm-container {
    background: var(--glass-surface);
    backdrop-filter: blur(20px);
    border: 1px solid var(--glass-border);
    border-radius: 35px;
    padding: 40px;
}

.page-header h2 {
    font-family: 'Sora';
    font-size: 28px;
    margin: 0;
    color: #fff;
}

.btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 20px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 800;
    font-size: 11px;
    text-transform: uppercase;
}

.btn-primary { background-color: var(--accent); color: #000; }
.btn-secondary { color: var(--text-dim); border: 1px solid var(--glass-border); }

table.admin-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

table.admin-table th {
    text-align: left;
    padding: 15px;
    color: var(--accent);
    font-size: 11px;
    text-transform: uppercase;
    border-bottom: 1px solid var(--glass-border);
}

table.admin-table td {
    padding: 20px 15px;
    border-bottom: 1px solid rgba(255,255,255,0.02);
}

.status-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
}

.status-available { background: rgba(34, 197, 94, 0.1); color: var(--success); border: 1px solid rgba(34, 197, 94, 0.2); }
.status-maintenance { background: rgba(245, 158, 11, 0.1); color: var(--warning); border: 1px solid rgba(245, 158, 11, 0.2); }

.btn-delete {
    color: var(--danger);
    font-weight: 800;
    text-decoration: none;
    font-size: 11px;
    padding: 5px 10px;
    border: 1px solid rgba(239, 68, 68, 0.2);
    border-radius: 8px;
}
</style>

<div class="adm-page">
    <div class="adm-container">
        
        <div class="page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <div>
                <a href="../dashboard.php" class="btn btn-secondary" style="margin-bottom: 10px;">⬅ Back</a>
                <h2>Pod Management</h2>
            </div>
            <a href="add_pod.php" class="btn btn-primary">+ Add New Pod</a>
        </div>

        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pod Name</th>
                        <th>Capacity</th>
                        <th>Current Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) { 
                        $statusClass = (strtolower($row['status']) == 'available') ? 'status-available' : 'status-maintenance';
                    ?>
                    <tr>
                        <td style="color: var(--text-dim);">#<?= sprintf("%03d", $row['id']) ?></td>
                        <td style="font-weight: 700; color: #fff;"><?= htmlspecialchars($row['pod_name']) ?></td>
                        <td><?= htmlspecialchars($row['capacity']) ?> Seats</td>
                        <td>
                            <span class="status-badge <?= $statusClass ?>">
                                <?= htmlspecialchars($row['status']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="delete_pod.php?id=<?= $row['id'] ?>" 
                               class="btn-delete" 
                               onclick="return confirm('Remove this pod?')">Delete</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include("../../includes/footer.php"); ?>