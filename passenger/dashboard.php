<?php
include("../includes/auth_check.php");
include("../config/db.php");
include("../includes/passenger_header.php");

/* ===== SESSION & DATA ===== */
$user_id   = (int)($_SESSION['user_id'] ?? 0);
$user_name = $_SESSION['name'] ?? 'Passenger';

// 1. Data Aggregation (Simplified terms)
$activeTrips = $conn->query("SELECT COUNT(*) total FROM bookings WHERE user_id=$user_id AND status='Confirmed' AND travel_date >= CURDATE()")->fetch_assoc()['total'] ?? 0;
$totalHistory = $conn->query("SELECT COUNT(*) total FROM bookings WHERE user_id=$user_id")->fetch_assoc()['total'] ?? 0;
$unreadAlerts  = $conn->query("SELECT COUNT(*) total FROM notifications WHERE user_id=$user_id AND is_read=0")->fetch_assoc()['total'] ?? 0;
$loyaltyPoints = 1250; 

// 2. FETCH THE NEXT UPCOMING JOURNEY (Fixed Logic)
// We order by travel_date and departure_time to find the very next one
$nextJourney = $conn->query("
    SELECT b.id, b.travel_date, b.pnr_number, r.source, r.destination, s.departure_time 
    FROM bookings b 
    JOIN schedules s ON b.schedule_id = s.id 
    JOIN routes r ON s.route_id = r.id 
    WHERE b.user_id = $user_id 
    AND b.status = 'Confirmed' 
    AND (b.travel_date > CURDATE() OR (b.travel_date = CURDATE() AND s.departure_time >= CURTIME()))
    ORDER BY b.travel_date ASC, s.departure_time ASC 
    LIMIT 1
")->fetch_assoc();
?>

<style>
:root {
    --bg-deep: #060a16;
    --accent: #f97316;
    --accent-glow: rgba(249, 115, 22, 0.4);
    --glass-surface: rgba(255, 255, 255, 0.03);
    --glass-border: rgba(255, 255, 255, 0.08);
    --text-dim: #94a3b8;
    --inner-glow: inset 0 1px 1px rgba(255,255,255,0.05);
}

body {
    background-color: var(--bg-deep) !important;
    background-image: 
        radial-gradient(circle at 10% 10%, rgba(249, 115, 22, 0.05) 0%, transparent 40%),
        radial-gradient(circle at 90% 90%, rgba(30, 58, 138, 0.12) 0%, transparent 40%);
    color: #f8fafc;
    font-family: 'Manrope', sans-serif;
}

.page { max-width: 1200px; margin: auto; padding: 40px 20px 100px; }

/* REVEAL ON SCROLL */
.reveal { opacity: 0; transform: translateY(20px); transition: 0.8s cubic-bezier(0.2, 1, 0.3, 1); }
.reveal.show { opacity: 1; transform: translateY(0); }

/* HERO SECTION */
.hero-card {
    background: linear-gradient(90deg, #020617 40%, rgba(2, 6, 23, 0.2) 100%), 
                url('../assets/images/pd_hero.png'); 
    background-size: cover;
    background-position: center right;
    border: 1px solid var(--glass-border);
    padding: 80px 60px;
    border-radius: 40px;
    margin-bottom: 40px;
    position: relative;
    overflow: hidden;
    backdrop-filter: blur(10px); /* Makes the card look like frosted glass over the body image */
}
.hero-card::before {
    content: ""; position: absolute; top: -50%; right: -10%; width: 400px; height: 400px;
    background: var(--accent); filter: blur(150px); opacity: 0.1;
}

/* JOURNEY CARD */
.next-trip-card {
    background: rgba(249, 115, 22, 0.05);
    border: 1px solid rgba(249, 115, 22, 0.3);
    padding: 30px;
    border-radius: 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 40px;
    backdrop-filter: blur(10px);
}

/* STATS GRID */
.stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 40px; }
.stat-item {
    background: var(--glass-surface);
    border: 1px solid var(--glass-border);
    padding: 25px;
    border-radius: 25px;
    box-shadow: var(--inner-glow);
}
.stat-item span { display: block; font-size: 11px; color: var(--text-dim); text-transform: uppercase; letter-spacing: 1.5px; }
.stat-item .val { font-size: 32px; font-weight: 800; font-family: 'Sora'; margin-top: 5px; color: #fff; }

/* ACTION CARDS */
.action-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
.action-box {
    background: var(--glass-surface);
    border: 1px solid var(--glass-border);
    padding: 35px;
    border-radius: 30px;
    text-decoration: none;
    transition: 0.4s ease;
}
.action-box:hover {
    transform: translateY(-10px);
    border-color: var(--accent);
    background: rgba(249, 115, 22, 0.02);
}
.action-box i { font-size: 32px; display: block; margin-bottom: 15px; }
.action-box h3 { margin: 0; color: #fff; font-size: 20px; }
.action-box p { color: var(--text-dim); margin-top: 8px; font-size: 14px; line-height: 1.5; }

/* TABLE REFINEMENT */
.log-table {
    width: 100%; border-collapse: collapse; margin-top: 20px;
}
.log-table th { text-align: left; color: var(--text-dim); font-size: 11px; padding: 15px; border-bottom: 1px solid var(--glass-border); }
.log-table td { padding: 15px; border-bottom: 1px solid rgba(255,255,255,0.02); }

@media (max-width: 900px) {
    .stats-grid { grid-template-columns: 1fr 1fr; }
    .action-grid { grid-template-columns: 1fr; }
}
</style>

<div class="page">
    
    <header class="hero-card reveal">
        <h4 style="color: var(--accent); font-weight: 800; font-size: 12px; letter-spacing: 3px; text-transform: uppercase;">HyperloopX Main Dashboard</h4>
        <h1 style="font-size: 48px; font-weight: 800; margin: 15px 0;">Welcome, <?= htmlspecialchars($user_name) ?></h1>
        <p style="color: var(--text-dim); font-size: 18px; max-width: 500px; line-height: 1.6;">
            Your upcoming travel plans and recent bookings are ready for review.
        </p>
        <div style="margin-top: 30px;">
            <a href="search.php" style="background: var(--accent); color: #fff; padding: 15px 35px; border-radius: 15px; text-decoration: none; font-weight: 800; font-size: 14px; text-transform: uppercase; box-shadow: 0 10px 25px var(--accent-glow); display: inline-block;">Book a New Trip</a>
        </div>
    </header>

    <?php if($nextJourney): ?>
    <div class="next-trip-card reveal">
        <div>
            <span style="color: var(--accent); font-size: 10px; font-weight: 800; letter-spacing: 2px;">YOUR NEXT TRIP</span>
            <h2 style="margin: 5px 0 0; font-family: 'Sora';">
                <?= htmlspecialchars($nextJourney['source']) ?> ➔ <?= htmlspecialchars($nextJourney['destination']) ?>
                <span style="background: var(--accent); color:#000; padding: 2px 8px; border-radius: 5px; font-size: 12px; margin-left: 10px;"><?= $nextJourney['pnr_number'] ?></span>
            </h2>
            <p style="color: var(--text-dim); margin-top: 8px;">
                Departs: <strong><?= date('M d, Y', strtotime($nextJourney['travel_date'])) ?></strong> at <strong><?= date('h:i A', strtotime($nextJourney['departure_time'])) ?></strong>
            </p>
        </div>
        <a href="ticket.php?booking_id=<?= $nextJourney['id'] ?>" style="background: #fff; color: #000; padding: 12px 25px; border-radius: 12px; text-decoration: none; font-weight: 700; font-size: 13px;">View Ticket</a>
    </div>
    <?php endif; ?>

    <div class="stats-grid">
        <div class="stat-item reveal">
            <span>Active Trips</span>
            <div class="val" data-target="<?= $activeTrips ?>">0</div>
        </div>
        <div class="stat-item reveal">
            <span>Total Journeys</span>
            <div class="val" data-target="<?= $totalHistory ?>">0</div>
        </div>
        <div class="stat-item reveal">
            <span>New Alerts</span>
            <div class="val" data-target="<?= $unreadAlerts ?>">0</div>
        </div>
        <div class="stat-item reveal">
            <span>Miles Earned</span>
            <div class="val" data-target="<?= $loyaltyPoints ?>">0</div>
        </div>
    </div>

    <div class="action-grid">
        <a href="my_bookings.php" class="action-box reveal">
            <i>📅</i>
            <h3>My Bookings</h3>
            <p>Check your current tickets and full travel history.</p>
        </a>
        <a href="profile.php" class="action-box reveal">
            <i>👤</i>
            <h3>Account Settings</h3>
            <p>Update your personal info and security preferences.</p>
        </a>
        <a href="support.php" class="action-box reveal">
            <i>💬</i>
            <h3>Help Center</h3>
            <p>Get in touch with our team for immediate assistance.</p>
        </a>
    </div>

    <div style="margin-top: 50px;" class="reveal">
        <h3 style="font-family: 'Sora'; margin-bottom: 20px;">Recent Activity</h3>
        <div style="background: var(--glass-surface); border: 1px solid var(--glass-border); border-radius: 30px; padding: 20px;">
            <table class="log-table">
                <thead>
                    <tr><th>Trip ID</th><th>Route</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php
                    $recent = $conn->query("
                        SELECT b.id, b.status, r.source, r.destination 
                        FROM bookings b 
                        JOIN schedules s ON b.schedule_id = s.id 
                        JOIN routes r ON s.route_id = r.id 
                        WHERE b.user_id=$user_id ORDER BY b.id DESC LIMIT 5
                    ");
                    while($r=$recent->fetch_assoc()):
                    ?>
                    <tr>
                        <td style="font-family: monospace; font-weight: 700; color: var(--accent);">#<?= str_pad($r['id'], 5, '0', STR_PAD_LEFT) ?></td>
                        <td><?= htmlspecialchars($r['source']) ?> to <?= htmlspecialchars($r['destination']) ?></td>
                        <td>
                            <span style="font-size: 10px; font-weight: 800; text-transform: uppercase; color: <?= ($r['status'] == 'Confirmed') ? '#4ade80' : '#f97316' ?>;">
                                ● <?= $r['status'] ?>
                            </span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
// SCROLL REVEAL
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if(entry.isIntersecting) entry.target.classList.add('show');
    });
}, { threshold: 0.1 });
document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

// NUMBER COUNTER
document.querySelectorAll('.val').forEach(el => {
    const target = +el.getAttribute('data-target');
    const updateCount = () => {
        const current = +el.innerText;
        const inc = target / 30;
        if(current < target) {
            el.innerText = Math.ceil(current + inc);
            setTimeout(updateCount, 40);
        } else { el.innerText = target; }
    };
    updateCount();
});
</script>

<?php include("../includes/footer.php"); ?>