<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

include("../config/db.php");
$current_page = basename($_SERVER['PHP_SELF']);

// --- FETCH UNREAD NOTIFICATIONS ---
$unread_count = 0;
$user_id = $_SESSION['user_id'];
$count_stmt = $conn->prepare("SELECT COUNT(*) as unread FROM notifications WHERE user_id = ? AND is_read = 0");
$count_stmt->bind_param("i", $user_id);
$count_stmt->execute();
$unread_res = $count_stmt->get_result()->fetch_assoc();
$unread_count = $unread_res['unread'];
$count_stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>HyperloopX | Passenger Terminal</title>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Sora:wght@700;800&display=swap" rel="stylesheet">

<style>
:root {
    --bg-dark: #060a16;
    --accent: #f97316;
    --accent-glow: rgba(249, 115, 22, 0.4);
    --glass: rgba(15, 23, 42, 0.8);
    --border: rgba(255, 255, 255, 0.08);
}

body {
    margin: 0;
    padding-top: 80px; 
    background-color: var(--bg-dark);
    font-family: 'Manrope', sans-serif;
}

/* ===== HIGH-TECH HUD HEADER ===== */
.site-header {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: 70px;
    background: var(--glass);
    backdrop-filter: blur(15px) saturate(160%);
    -webkit-backdrop-filter: blur(15px) saturate(160%);
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
}

.site-header::after {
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
}

.logo-mark span {
    transform: rotate(-45deg);
    color: #fff;
    font-family: 'Sora', sans-serif;
    font-weight: 800;
    font-size: 18px;
}

.brand:hover .logo-mark {
    background: var(--accent);
    box-shadow: 0 0 15px var(--accent);
}

.brand h1 {
    font-family: 'Sora', sans-serif;
    font-size: 20px;
    margin: 0;
    letter-spacing: 1px;
    text-transform: uppercase;
    background: linear-gradient(to right, #fff 20%, var(--accent) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.nav-menu {
    display: flex;
    align-items: center;
    gap: 5px;
}

.nav-item {
    position: relative;
    color: #94a3b8;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 8px 18px;
    transition: 0.3s;
}

.nav-item:hover, .nav-item.active {
    color: #fff;
}

.nav-item::before {
    content: "";
    position: absolute;
    bottom: 0;
    left: 50%;
    width: 0;
    height: 2px;
    background: var(--accent);
    transition: 0.3s ease;
    transform: translateX(-50%);
}

.nav-item:hover::before, .nav-item.active::before {
    width: 40%;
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
    font-size: 11px;
    color: #4ade80;
    text-transform: uppercase;
    font-weight: 700;
    background: rgba(74, 222, 128, 0.1);
    padding: 5px 12px;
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

.noti-btn {
    position: relative;
    text-decoration: none;
    font-size: 18px;
    display: flex;
    align-items: center;
    transition: 0.3s;
}

.noti-btn:hover {
    transform: scale(1.1);
}

.unread-badge {
    position: absolute;
    top: -5px;
    right: -8px;
    background: #ef4444;
    color: white;
    font-size: 9px;
    font-weight: 800;
    min-width: 15px;
    height: 15px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid var(--bg-dark);
}

.btn-logout {
    background: transparent;
    border: 1px solid rgba(255,255,255,0.2);
    color: #fff;
    padding: 8px 18px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    transition: 0.3s;
}

.btn-logout:hover {
    background: #ef4444;
    border-color: #ef4444;
    box-shadow: 0 0 15px rgba(239, 68, 68, 0.4);
}

@media (max-width: 1100px) {
    .nav-menu, .status-indicator { display: none; }
}
</style>
</head>
<body>

<header class="site-header">
    <div class="header-container">
        <a href="dashboard.php" class="brand">
            <div class="logo-mark"><span>X</span></div>
            <h1>HyperloopX</h1>
        </a>

        <nav class="nav-menu">
            <a href="dashboard.php" class="nav-item <?= $current_page=='dashboard.php'?'active':'' ?>">Home</a>
            <a href="search.php" class="nav-item <?= $current_page=='search.php'?'active':'' ?>">Find Pods</a>
            <a href="my_bookings.php" class="nav-item <?= $current_page=='my_bookings.php'?'active':'' ?>">My Bookings</a>
            <a href="support.php" class="nav-item <?= $current_page=='support.php'?'active':'' ?>">Support Hub</a>
            <a href="profile.php" class="nav-item <?= $current_page=='profile.php'?'active':'' ?>">Profile</a>
        </nav>

        <div class="header-right">
           

            <div class="status-indicator">
                <div class="status-dot"></div>
                System Online
            </div>
            <a href="../auth/logout.php" class="btn-logout">Logout</a>
        </div>
    </div>
</header>