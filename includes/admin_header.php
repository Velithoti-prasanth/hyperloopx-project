<?php
// includes/admin_header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include(__DIR__ . "/admin_check.php");
include(__DIR__ . "/../config/db.php");

$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>HyperloopX | Admin Command</title>

<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Sora:wght@700;800&display=swap" rel="stylesheet">

<style>
:root {
    --bg-dark: #060a16;
    --accent: #f97316;
    --accent-glow: rgba(249, 115, 22, 0.4);
    --glass: rgba(15, 23, 42, 0.9);
    --border: rgba(255, 255, 255, 0.08);
}

body {
    margin: 0;
    padding-top: 80px;
    background-color: var(--bg-dark);
    font-family: 'Manrope', sans-serif;
}

/* ===== HUD ADMIN HEADER ===== */
.admin-header {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: 75px;
    background: var(--glass);
    backdrop-filter: blur(15px) saturate(160%);
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    z-index: 1000;
}

.admin-header::after {
    content: "";
    position: absolute;
    bottom: -1px;
    left: 0;
    width: 100%;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--accent), transparent);
    box-shadow: 0 1px 10px var(--accent-glow);
}

.header-container {
    width: 100%;
    max-width: 1400px;
    margin: auto;
    padding: 0 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.brand {
    display: flex;
    align-items: center;
    gap: 15px;
    text-decoration: none;
}

.logo-mark {
    position: relative;
    width: 32px;
    height: 32px;
    border: 2px solid var(--accent);
    transform: rotate(45deg);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: 0.4s;
    border-radius: 4px;
}

.logo-mark span {
    transform: rotate(-45deg);
    color: #fff;
    font-family: 'Sora', sans-serif;
    font-weight: 800;
    font-size: 16px;
}

.brand h1 {
    font-family: 'Sora', sans-serif;
    font-size: 18px;
    margin: 0;
    letter-spacing: 1px;
    text-transform: uppercase;
    background: linear-gradient(to right, #fff 20%, var(--accent) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.nav-menu {
    display: flex;
    gap: 5px;
}

.nav-link {
    color: #94a3b8;
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 10px 16px;
    border-radius: 8px;
    transition: 0.3s;
}

.nav-link:hover {
    color: #fff;
    background: rgba(255,255,255,0.05);
}

.nav-link.active {
    color: var(--accent);
    background: rgba(249,115,22,0.08);
}

.header-right {
    display: flex;
    align-items: center;
    gap: 20px;
}

.status-indicator {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 10px;
    color: #4ade80;
    text-transform: uppercase;
    font-weight: 700;
    background: rgba(74, 222, 128, 0.05);
    padding: 6px 14px;
    border-radius: 20px;
    border: 1px solid rgba(74, 222, 128, 0.2);
}

.status-dot {
    width: 6px;
    height: 6px;
    background: #4ade80;
    border-radius: 50%;
    box-shadow: 0 0 8px #4ade80;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.4; }
    100% { opacity: 1; }
}

.btn-exit {
    color: #ef4444;
    text-decoration: none;
    font-size: 11px;
    font-weight: 800;
    border: 1px solid rgba(239, 68, 68, 0.4);
    padding: 8px 18px;
    border-radius: 8px;
    transition: 0.3s;
    text-transform: uppercase;
}

.btn-exit:hover {
    background: #ef4444;
    color: #fff;
    box-shadow: 0 0 15px rgba(239, 68, 68, 0.3);
}

@media (max-width: 1000px) {
    .nav-menu, .status-indicator { display: none; }
}
</style>
</head>
<body>

<header class="admin-header">
    <div class="header-container">
        <a href="<?= BASE_URL ?>admin/dashboard.php" class="brand">
            <div class="logo-mark"><span>HX</span></div>
            <h1>Core Admin</h1>
        </a>

        <nav class="nav-menu">
            <a href="<?= BASE_URL ?>admin/dashboard.php" class="nav-link <?= ($current_page=='dashboard.php')?'active':'' ?>">Dashboard</a>
            <a href="<?= BASE_URL ?>admin/pods/view_pods.php" class="nav-link <?= (strpos($current_page, 'pod') !== false)?'active':'' ?>">Pods</a>
            <a href="<?= BASE_URL ?>admin/routes/view_routes.php" class="nav-link <?= (strpos($current_page, 'route') !== false)?'active':'' ?>">Routes</a>
            <a href="<?= BASE_URL ?>admin/view_bookings.php" class="nav-link <?= ($current_page=='view_bookings.php')?'active':'' ?>">Bookings</a>
            <a href="<?= BASE_URL ?>admin/support_manage.php" class="nav-link <?= ($current_page=='support_manage.php')?'active':'' ?>">Support</a>
            <a href="<?= BASE_URL ?>admin/validate_gate.php" class="nav-link <?= ($current_page=='validate_gate.php')?'active':'' ?>">Gate Control</a>
        </nav>

        <div class="header-right">
            <div class="status-indicator">
                <div class="status-dot"></div>
                Admin Online
            </div>
            <a href="<?= BASE_URL ?>auth/logout.php" class="btn-exit">Logout</a>
        </div>
    </div>
</header>