<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>HyperloopX — High-Speed Reservation System</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">

<style>
:root {
    --bg-dark: #070b14;
    --bg-mid: #0f172a;
    --orange-main: #f97316;
    --orange-glow: #fb923c;
    --blue-main: #2563eb;
    --glass-bg: rgba(255, 255, 255, 0.03);
    --glass-border: rgba(255, 255, 255, 0.08);
    --text-main: #f8fafc;
    --text-muted: #94a3b8;
    --radius-xl: 30px;
    --radius-lg: 20px;
}

* { margin: 0; padding: 0; box-sizing: border-box; }
html { scroll-behavior: smooth; }

body {
    font-family: "Inter", sans-serif;
    background: var(--bg-dark);
    color: var(--text-main);
    overflow-x: hidden;
    line-height: 1.6;
}

/* Background Atmosphere */
body::before {
    content: "";
    position: fixed;
    top: 0; left: 0; width: 100%; height: 100%;
    background: 
        radial-gradient(circle at 15% 15%, rgba(249, 115, 22, 0.08) 0%, transparent 40%),
        radial-gradient(circle at 85% 85%, rgba(37, 99, 235, 0.08) 0%, transparent 40%);
    z-index: -1;
}


.hero {
    position: relative;
    min-height: 100vh;
    display: flex;
    align-items: center;
    padding: 120px 5% 60px;
    background-image: linear-gradient(to right, var(--bg-dark) 40%, transparent 100%), 
                      url('assets/images/index_hero.png'); /* The Golden Pod Tunnel */
    background-size: cover;
    background-position: center;
}

.hero-content {
    max-width: 1250px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1.2fr 0.8fr;
    gap: 60px;
    align-items: center;
}

.hero-text h1 {
    font-family: "Space Grotesk", sans-serif;
    font-size: clamp(48px, 6vw, 75px);
    font-weight: 700;
    line-height: 1;
    margin-bottom: 24px;
    background: linear-gradient(to bottom, #fff 60%, var(--orange-glow));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.hero-text p {
    font-size: 20px;
    color: var(--text-muted);
    max-width: 500px;
    margin-bottom: 40px;
}

.hero-visual {
    position: relative;
    height: 500px;
    border-radius: var(--radius-xl);
    overflow: hidden;
    border: 1px solid var(--glass-border);
    box-shadow: 0 30px 60px rgba(0,0,0,0.5);
}

.hero-visual img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.7s ease;
}

.hero-visual:hover img { transform: scale(1.05); }

/* Buttons */
.btn {
    padding: 18px 40px;
    border-radius: 50px;
    font-weight: 700;
    text-decoration: none;
    transition: 0.3s;
    display: inline-flex;
    text-transform: uppercase;
    font-size: 13px;
    letter-spacing: 1px;
}

.btn-primary {
    background: var(--orange-main);
    color: white;
    box-shadow: 0 10px 25px rgba(249, 115, 22, 0.4);
}

.btn-primary:hover { background: #ff8533; transform: translateY(-3px); }

.btn-outline {
    background: rgba(255,255,255,0.05);
    border: 1px solid var(--glass-border);
    color: white;
    margin-left: 15px;
    backdrop-filter: blur(10px);
}


.about-section {
    max-width: 1200px;
    margin: 100px auto;
    padding: 0 20px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 80px;
    align-items: center;
}

.about-image {
    position: relative;
    border-radius: var(--radius-lg);
    overflow: hidden;
    width: 90%;
    margin-top: 10%;
    height: 90%;
    margin-left: 6%;
    border: 1px solid var(--orange-glow);
    animation: float 4s ease-in-out infinite;
}

.about-image img {
    width:100%;
    display: block;
    filter: saturate(1.2);
}
@keyframes float {
    0% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-15px); /* Move up by 15px */
    }
    100% {
        transform: translateY(0px);
    }
}
.about-image::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, var(--bg-dark), transparent);
}

.about-text h2 {
    font-family: "Space Grotesk", sans-serif;
    font-size: 44px;
    margin-bottom: 25px;
}

.about-text span { color: var(--orange-main); }

.stat-group {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    margin-top: 40px;
}

.stat-item strong {
    display: block;
    font-size: 32px;
    color: var(--orange-glow);
    font-family: "Space Grotesk", sans-serif;
}

.stat-item span {
    color: var(--text-muted);
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* Responsive */
@media (max-width: 1024px) {
    .hero { background-image: none; background: var(--bg-dark); }
    .hero-content, .about-section { grid-template-columns: 1fr; text-align: center; }
    .hero-text p { margin: 0 auto 40px; }
    .hero-actions { justify-content: center; }
    .about-image { order: 2; }
}
</style>
</head>
<body>

<section class="hero">
    <div class="hero-content">
        <div class="hero-text">
            <h1>Reserve at<br>Near-Supersonic Speed</h1>
            <p>Experience the fifth mode of transport. HyperloopX delivers AI-optimized travel at 1,200 km/h.</p>

            <div class="hero-actions">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php" class="btn btn-primary">Go to Dashboard</a>
                    <a href="auth/logout.php" class="btn btn-outline">Logout</a>
                <?php else: ?>
                    <a href="auth/register.php" class="btn btn-primary">Start Booking</a>
                    <a href="auth/login.php" class="btn btn-outline">Login Access</a>
                <?php endif; ?>
            </div>
        </div>
        
    </div>
</section>

<section class="about-section" id="about">
    <div class="about-image">
        <img src="assets/images/index_about.png" alt="Hyperloop Propulsion System">
    </div>
    <div class="about-text">
        <h2>About <span>HyperloopX</span></h2>
        <p>By utilizing low-pressure tubes and proprietary magnetic levitation, we are shrinking the world. Our mission is to make long-distance travel as frequent as a subway ride with zero direct emissions.</p>
        
        <div class="stat-group">
            <div class="stat-item">
                <strong>1,200 km/h</strong>
                <span>Top Velocity</span>
            </div>
            <div class="stat-item">
                <strong>0%</strong>
                <span>Direct Emissions</span>
            </div>
            <div class="stat-item">
                <strong>99.9%</strong>
                <span>Safety Rating</span>
            </div>
            <div class="stat-item">
                <strong>24/7</strong>
                <span>AI Operation</span>
            </div>
        </div>
    </div>
</section>

<footer style="padding: 60px; text-align: center; color: var(--text-muted); border-top: 1px solid var(--glass-border);">
    © <?= date('Y') ?> HyperloopX — Next-Gen Transport Systems
</footer>

</body>
</html>