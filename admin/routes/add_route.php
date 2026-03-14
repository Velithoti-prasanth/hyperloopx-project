<?php
include("../../includes/admin_check.php");
include("../../config/db.php");
include("../../includes/admin_header.php"); 

if (isset($_POST['add_route'])) {
    $source = trim($_POST['source']);
    $destination = trim($_POST['destination']);
    $distance = floatval($_POST['distance']);
    $duration = intval($_POST['duration']);

    $stmt = $conn->prepare(
        "INSERT INTO routes (source, destination, distance, duration)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("ssdi", $source, $destination, $distance, $duration);
    $stmt->execute();
    $stmt->close();

    echo "<script>window.location.href='view_routes.php';</script>";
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

.adm-page {
    min-height: calc(100vh - 80px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 20px;
}

.adm-card {
    width: 100%;
    max-width: 480px;
    background: var(--glass-surface);
    backdrop-filter: blur(25px);
    border: 1px solid var(--glass-border);
    padding: 40px;
    border-radius: 35px;
    box-shadow: 0 40px 100px rgba(0,0,0,0.6);
}

.adm-card h2 {
    font-family: 'Sora';
    font-size: 24px;
    text-align: center;
    margin-bottom: 30px;
    color: #fff;
}

.adm-card h2 span { color: var(--accent); }

.adm-form label {
    display: block;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: var(--accent);
    margin-top: 20px;
    font-weight: 800;
}

.adm-form input {
    width: 100%;
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid var(--glass-border);
    padding: 14px;
    margin-top: 8px;
    border-radius: 12px;
    color: #fff;
    font-size: 14px;
}

.adm-btn {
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

.adm-back {
    display: block;
    text-align: center;
    margin-top: 25px;
    text-decoration: none;
    font-size: 12px;
    color: var(--text-dim);
}

.form-row { display: flex; gap: 15px; }
.form-row > div { flex: 1; }
</style>

<div class="adm-page">
    <div class="adm-card">
        <h2>Add New <span>Route</span></h2>

        <form method="POST" class="adm-form">
            <label>Starting City</label>
            <input type="text" name="source" placeholder="e.g. London" required>

            <label>Destination City</label>
            <input type="text" name="destination" placeholder="e.g. Paris" required>

            <div class="form-row">
                <div>
                    <label>Distance (KM)</label>
                    <input type="number" step="0.01" name="distance" placeholder="0.00" required>
                </div>
                <div>
                    <label>Travel Time (Min)</label>
                    <input type="number" name="duration" placeholder="0" required>
                </div>
            </div>

            <button type="submit" name="add_route" class="adm-btn">
                Save Route Details
            </button>
        </form>

        <a href="view_routes.php" class="adm-back">Cancel and Go Back</a>
    </div>
</div>

<?php include("../../includes/footer.php"); ?>