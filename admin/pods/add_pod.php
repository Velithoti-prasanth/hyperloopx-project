<?php
include("../../includes/admin_check.php");
include("../../config/db.php");
include("../../includes/admin_header.php"); 

$message = "";

if (isset($_POST['add_pod'])) {
    $pod_name = trim($_POST['pod_name']);
    $capacity = intval($_POST['capacity']);
    $status = $_POST['status'];

    $stmt = $conn->prepare("INSERT INTO pods (pod_name, capacity, status) VALUES (?, ?, ?)");
    $stmt->bind_param("sis", $pod_name, $capacity, $status);
    $stmt->execute();
    $stmt->close();

    echo "<script>window.location.href='view_pods.php';</script>";
    exit();
}
?>

<style>
:root {
    --bg-deep: #060a16;
    --accent: #f97316;
    --accent-glow: rgba(249, 115, 22, 0.4);
    --glass-surface: rgba(255, 255, 255, 0.03);
    --glass-border: rgba(255, 255, 255, 0.1);
    --text-dim: #94a3b8;
}

body {
    background-color: var(--bg-deep);
    background-image: radial-gradient(circle at 50% 50%, rgba(249, 115, 22, 0.02) 0%, transparent 50%);
    color: #f8fafc;
    font-family: 'Manrope', sans-serif;
}

.admin-page {
    min-height: calc(100vh - 80px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 15px;
}

.container {
    background: var(--glass-surface);
    backdrop-filter: blur(25px);
    border: 1px solid var(--glass-border);
    max-width: 450px;
    width: 100%;
    padding: 45px;
    border-radius: 35px;
    box-shadow: 0 40px 100px rgba(0,0,0,0.6);
}

h2 {
    font-family: 'Sora';
    font-size: 26px;
    text-align: center;
    margin-bottom: 35px;
    color: #fff;
}

h2 span { color: var(--accent); }

.form-card label {
    display: block;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: var(--accent);
    margin-top: 20px;
    font-weight: 800;
}

.form-card input,
.form-card select {
    width: 100%;
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid var(--glass-border);
    padding: 14px;
    margin-top: 8px;
    border-radius: 12px;
    color: #fff;
    font-size: 14px;
}

.btn {
    width: 100%;
    padding: 16px;
    margin-top: 35px;
    background: var(--accent);
    color: #000;
    border: none;
    border-radius: 14px;
    font-weight: 800;
    text-transform: uppercase;
    cursor: pointer;
    box-shadow: 0 10px 20px var(--accent-glow);
}

.btn-secondary {
    display: block;
    text-align: center;
    margin-top: 25px;
    text-decoration: none;
    font-size: 12px;
    color: var(--text-dim);
}

select option { background: #060a16; color: #fff; }
</style>

<div class="admin-page">
    <div class="container">
        <h2>Register New <span>Pod</span></h2>

        <form method="POST" class="form-card">
            <label>Pod Name / ID</label>
            <input type="text" name="pod_name" placeholder="e.g. Apollo-01" required>
            
            <label>Total Seats</label>
            <input type="number" name="capacity" placeholder="e.g. 28" required>

            <label>Current Status</label>
            <select name="status" required>
                <option value="">-- Select Status --</option>
                <option value="Available">Available</option>
                <option value="Maintenance">Maintenance</option>
            </select>

            <button type="submit" name="add_pod" class="btn">Add Pod to Fleet</button>
        </form>

        <a href="view_pods.php" class="btn-secondary">Cancel and Go Back</a>
    </div>
</div>

<?php include("../../includes/footer.php"); ?>