<?php
include("../includes/auth_check.php");
include("../config/db.php");

/* ===== LOGIC: UPDATE HANDLER ===== */
$user_id = (int)$_SESSION['user_id'];
$status = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = trim($conn->real_escape_string($_POST['name']));
    $email    = trim($conn->real_escape_string($_POST['email']));
    $password = $_POST['password'];

    // Update Name & Email
    $sql = "UPDATE users SET name='$name', email='$email' WHERE id=$user_id";
    
    if ($conn->query($sql)) {
        $_SESSION['name'] = $name; // Sync header name immediately

        // Update Password only if field is not empty
        if (!empty(trim($password))) {
            $hashed_pw = password_hash($password, PASSWORD_DEFAULT);
            $conn->query("UPDATE users SET password='$hashed_pw' WHERE id=$user_id");
        }
        $status = 'success';
    } else {
        $status = 'error';
    }
}

/* ===== DATA: FETCH USER DETAILS ===== */
$user = $conn->query("SELECT name, email FROM users WHERE id=$user_id")->fetch_assoc();

include("../includes/passenger_header.php");
?>

<style>
:root {
    --bg-deep: #060a16;
    --accent: #f97316;
    --accent-glow: rgba(249, 115, 22, 0.4);
    --glass: rgba(255, 255, 255, 0.03);
    --glass-border: rgba(255, 255, 255, 0.08);
    --text-dim: #94a3b8;
}

body {
    background-color: var(--bg-deep) !important;
    /* FULL PAGE BACKGROUND */
    background-image: 
        linear-gradient(rgba(6, 10, 22, 0.85), rgba(6, 10, 22, 0.85)), 
        url('../assets/images/pd_hero.png'); 
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    color: #f8fafc;
    font-family: 'Manrope', sans-serif;
}

.profile-container {
    max-width: 600px;
    margin: 80px auto;
    padding: 0 20px;
}

/* PREMIUM GLASS CARD */
.settings-card {
    background: rgba(255, 255, 255, 0.02);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid var(--glass-border);
    border-radius: 40px;
    padding: 50px;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    position: relative;
    overflow: hidden;
}

/* SUBTLE GLOW DECORATION */
.settings-card::before {
    content: "";
    position: absolute;
    top: -50px;
    right: -50px;
    width: 150px;
    height: 150px;
    background: var(--accent);
    filter: blur(80px);
    opacity: 0.1;
}

.card-header {
    text-align: center;
    margin-bottom: 40px;
}

.card-header i {
    font-size: 40px;
    color: var(--accent);
    display: block;
    margin-bottom: 15px;
    filter: drop-shadow(0 0 10px var(--accent-glow));
}

.card-header h2 { font-size: 32px; font-weight: 800; margin: 0; }
.card-header p { color: var(--text-dim); margin-top: 5px; font-size: 15px; }

/* FORM STYLING */
.form-group { margin-bottom: 25px; }

.form-group label {
    display: block;
    font-size: 11px;
    font-weight: 800;
    color: var(--accent);
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-bottom: 10px;
    padding-left: 5px;
}

.form-input {
    width: 100%;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid var(--glass-border);
    border-radius: 15px;
    padding: 16px 20px;
    color: #fff;
    font-size: 15px;
    transition: all 0.3s ease;
}

.form-input:focus {
    outline: none;
    border-color: var(--accent);
    background: rgba(255, 255, 255, 0.08);
    box-shadow: 0 0 20px rgba(249, 115, 22, 0.1);
}

.btn-update {
    width: 100%;
    background: var(--accent);
    color: #fff;
    border: none;
    padding: 18px;
    border-radius: 15px;
    font-weight: 800;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    cursor: pointer;
    transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    box-shadow: 0 10px 20px var(--accent-glow);
    margin-top: 10px;
}

.btn-update:hover {
    transform: translateY(-3px) scale(1.01);
    box-shadow: 0 15px 30px rgba(249, 115, 22, 0.5);
}

/* STATUS ALERTS */
.alert {
    padding: 15px;
    border-radius: 12px;
    margin-bottom: 30px;
    text-align: center;
    font-size: 14px;
    font-weight: 700;
    animation: fadeIn 0.5s ease;
}
@keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } }

.alert-success { background: rgba(34, 197, 94, 0.1); color: #4ade80; border: 1px solid rgba(34, 197, 94, 0.2); }
.alert-error { background: rgba(239, 68, 68, 0.1); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.2); }

@media (max-width: 500px) {
    .settings-card { padding: 30px 20px; }
}
</style>

<div class="profile-container">
    <div class="settings-card">
        <div class="card-header">
            <i>🛡️</i>
            <h2>Security Vault</h2>
            <p>Manage your passenger identity credentials</p>
        </div>

        <?php if($status == 'success'): ?>
            <div class="alert alert-success">✓ Profile manifests updated successfully</div>
        <?php elseif($status == 'error'): ?>
            <div class="alert alert-error">⚠ Update failed. Check system connection.</div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label>Legal Name</label>
                <input type="text" name="name" class="form-input" value="<?= htmlspecialchars($user['name']) ?>" required>
            </div>

            <div class="form-group">
                <label>Secure Email</label>
                <input type="email" name="email" class="form-input" value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>

            <hr style="border: 0; border-top: 1px solid var(--glass-border); margin: 30px 0;">

            <div class="form-group">
                <label>Reset Access Password</label>
                <input type="password" name="password" class="form-input" placeholder="Enter new password or leave blank">
                <p style="color: var(--text-dim); font-size: 11px; margin-top: 10px; line-height: 1.4;">
                    Leave blank to maintain your current encrypted access key.
                </p>
            </div>

            <button type="submit" class="btn-update">Synchronize Profile</button>
        </form>
    </div>
</div>

<?php include("../includes/footer.php"); ?>