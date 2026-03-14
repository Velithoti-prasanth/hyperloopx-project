<?php
include("../includes/admin_check.php");
include("../config/db.php");
include("../includes/admin_header.php");

/* ===== GETTING DASHBOARD NUMBERS ===== */

// Total Pods
$podsQuery = $conn->query("SELECT COUNT(*) AS total FROM pods");
$totalPods = $podsQuery ? $podsQuery->fetch_assoc()['total'] : 0;

// Total Routes
$routesQuery = $conn->query("SELECT COUNT(*) AS total FROM routes");
$activeRoutes = $routesQuery ? $routesQuery->fetch_assoc()['total'] : 0;

// Today's Bookings
$todayQuery = $conn->query("SELECT COUNT(*) AS total FROM bookings WHERE travel_date = CURDATE()");
$todayBookings = $todayQuery ? $todayQuery->fetch_assoc()['total'] : 0;

// Revenue
$revenueQuery = $conn->query("SELECT SUM(total_fare) AS total FROM bookings WHERE status='Confirmed'");
$revenue = $revenueQuery ? $revenueQuery->fetch_assoc()['total'] : 0;

// Support Inquiries (New)
$supportQuery = $conn->query("SELECT COUNT(*) AS total FROM support_tickets WHERE status='Open'");
$openSupport = $supportQuery ? $supportQuery->fetch_assoc()['total'] : 0;
?>

<style>
/* ... Style remains exactly the same as your code ... */
:root {
    --bg-deep: #060a16;
    --accent: #f97316;
    --accent-glow: rgba(249,115,22,0.4);
    --glass-light: rgba(255,255,255,0.03);
    --glass-border: rgba(255,255,255,0.08);
    --text-dim: #94a3b8;
}

body {
    background-color: var(--bg-deep);
    color: #f8fafc;
    font-family: 'Manrope', sans-serif;
    margin: 0;
}

.adm-page {
    max-width: 1300px;
    margin: auto;
    padding: 40px 25px 80px;
}

.admin-hero {
    border-left: 4px solid var(--accent);
    padding-left: 25px;
    margin-bottom: 50px;
}

.admin-hero h1 {
    font-size: 36px;
    margin: 0;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 50px;
}

.stat-card {
    background: var(--glass-light);
    border: 1px solid var(--glass-border);
    padding: 25px;
    border-radius: 20px;
}

.label {
    font-size: 12px;
    color: var(--text-dim);
    font-weight: 600;
}

.value {
    font-size: 28px;
    font-weight: bold;
    margin-top: 5px;
}

.adm-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 25px;
}

.adm-card {
    background: rgba(255,255,255,0.01);
    border: 1px solid var(--glass-border);
    padding: 35px;
    border-radius: 25px;
    text-decoration: none;
    color: white;
    transition: 0.3s;
}

.adm-card:hover {
    transform: translateY(-8px);
    border-color: var(--accent);
    background: rgba(249, 115, 22, 0.02);
}

.adm-icon {
    font-size: 32px;
    margin-bottom: 15px;
}

.adm-card h3 {
    margin: 0 0 10px 0;
    font-size: 20px;
}

.adm-card p {
    margin: 0;
    color: var(--text-dim);
    font-size: 14px;
    line-height: 1.5;
}
</style>

<div class="adm-page">

    <header class="admin-hero">
        <h4 style="color:var(--accent); letter-spacing: 1px;">ADMIN PANEL</h4>
        <h1>Welcome back, Admin</h1>
    </header>

    <section class="stats-grid">
        <div class="stat-card">
            <div class="label">Total Routes</div>
            <div class="value"><?= $activeRoutes ?></div>
        </div>

        <div class="stat-card">
            <div class="label">Available Pods</div>
            <div class="value"><?= $totalPods ?></div>
        </div>

        <div class="stat-card">
            <div class="label">Bookings Today</div>
            <div class="value"><?= $todayBookings ?></div>
        </div>

        <div class="stat-card">
            <div class="label">Open Support</div>
            <div class="value" style="color: <?= $openSupport > 0 ? 'var(--accent)' : 'inherit' ?>;"><?= $openSupport ?></div>
        </div>

        <div class="stat-card">
            <div class="label">Total Earnings</div>
            <div class="value">$<?= number_format($revenue, 2) ?></div>
        </div>
    </section>

    <div class="adm-grid">

        <a href="routes/view_routes.php" class="adm-card">
            <div class="adm-icon">🛣</div>
            <h3>Routes</h3>
            <p>Add new travel paths or update existing ones.</p>
        </a>

        <a href="pods/view_pods.php" class="adm-card">
            <div class="adm-icon">🚄</div>
            <h3>Pods</h3>
            <p>Check on your pods and manage their details.</p>
        </a>

        <a href="schedules/view_schedule.php" class="adm-card">
            <div class="adm-icon">⏰</div>
            <h3>Schedules</h3>
            <p>Set departure times and ticket prices.</p>
        </a>

        <a href="view_bookings.php" class="adm-card">
            <div class="adm-icon">📄</div>
            <h3>Bookings</h3>
            <p>See who is traveling and manage ticket records.</p>
        </a>

        <a href="support_manage.php" class="adm-card">
            <div class="adm-icon">📡</div>
            <h3>Support Desk</h3>
            <p>Reply to passenger inquiries and resolve issues.</p>
        </a>

        <a href="validate_gate.php" class="adm-card">
            <div class="adm-icon">🛂</div>
            <h3>Gate Control</h3>
            <p>Validate QR tickets at terminal entry points.</p>
        </a>

    </div>

</div>

<?php include("../includes/footer.php"); ?>