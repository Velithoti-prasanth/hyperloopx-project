<?php
include("../../includes/admin_check.php");
include("../../config/db.php");
include("../../includes/admin_header.php"); 

$result = $conn->query("SELECT * FROM routes");
?>

<style>
:root {
    --bg-deep: #060a16;
    --accent: #f97316;
    --glass-surface: rgba(255, 255, 255, 0.03);
    --glass-border: rgba(255, 255, 255, 0.08);
    --text-dim: #94a3b8;
    --danger: #ef4444;
}

body {
    background-color: var(--bg-deep);
    color: #f8fafc;
    font-family: 'Manrope', sans-serif;
}

.adm-page {
    max-width: 1200px;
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

.adm-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 20px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 800;
    font-size: 12px;
    text-transform: uppercase;
}

.adm-btn-primary {
    background-color: var(--accent);
    color: #000;
}

.adm-btn-secondary {
    color: var(--text-dim);
    border: 1px solid var(--glass-border);
}

table.admin-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

table.admin-table th {
    text-align: left;
    padding: 18px;
    color: var(--accent);
    font-size: 11px;
    text-transform: uppercase;
    border-bottom: 1px solid var(--glass-border);
}

table.admin-table td {
    padding: 20px 18px;
    border-bottom: 1px solid rgba(255,255,255,0.02);
    color: #cbd5e1;
}

.route-text { font-weight: 700; color: #fff; }

.btn-delete {
    color: var(--danger);
    font-size: 11px;
    font-weight: 800;
    border: 1px solid rgba(239, 68, 68, 0.2);
    padding: 6px 12px;
    border-radius: 8px;
    text-decoration: none;
}
</style>

<div class="adm-page">
    <div class="adm-container">
        
        <div class="page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <div>
                <a href="../dashboard.php" class="adm-btn adm-btn-secondary" style="margin-bottom: 10px;">⬅ Back</a>
                <h2>Travel Routes</h2>
            </div>
            <a href="add_route.php" class="adm-btn adm-btn-primary">+ Add New Route</a>
        </div>

        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Route Path</th>
                        <th>Distance</th>
                        <th>Duration</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td style="color: var(--text-dim);">#<?= str_pad($row['id'], 3, '0', STR_PAD_LEFT) ?></td>
                        <td class="route-text">
                            <?= htmlspecialchars($row['source']) ?> 
                            <span style="color: var(--accent); margin: 0 8px;">→</span> 
                            <?= htmlspecialchars($row['destination']) ?>
                        </td>
                        <td><?= htmlspecialchars($row['distance']) ?> KM</td>
                        <td><?= htmlspecialchars($row['duration']) ?> Min</td>
                        <td>
                            <a href="delete_route.php?id=<?= $row['id'] ?>" 
                               class="btn-delete" 
                               onclick="return confirm('Remove this route?')">
                                Delete
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include("../../includes/footer.php"); ?>