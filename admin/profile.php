<?php
include("../includes/admin_header.php"); // Includes db.php and session_start
$admin_id = $_SESSION['user_id'];
$message = "";
$error = "";

// Fetch current admin data
$stmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$admin = $stmt->get_result()->fetch_assoc();

// Handle Update
if (isset($_POST['update_profile'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $new_pass = $_POST['new_password'];

    // Update Name and Email
    $update_stmt = $conn->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
    $update_stmt->bind_param("ssi", $name, $email, $admin_id);
    
    if ($update_stmt->execute()) {
        $message = "Profile updated successfully.";
        // Update session name if displayed elsewhere
        $_SESSION['user_name'] = $name;
        
        // Handle Password Update if not empty
        if (!empty($new_pass)) {
            $hashed_pass = password_hash($new_pass, PASSWORD_BCRYPT);
            $pass_stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $pass_stmt->bind_param("si", $hashed_pass, $admin_id);
            $pass_stmt->execute();
            $message .= " Password also updated.";
        }
    } else {
        $error = "Update failed. Email might already be in use.";
    }
}
?>

<style>
.profile-page {
    max-width: 600px;
    margin: 60px auto;
    padding: 20px;
}

.profile-card {
    background: rgba(255, 255, 255, 0.03);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 30px;
    padding: 40px;
}

.profile-card h2 {
    font-family: 'Sora';
    color: #fff;
    margin-bottom: 30px;
}

.profile-card h2 span { color: var(--accent); }

.form-group { margin-bottom: 20px; }

.form-group label {
    display: block;
    font-size: 11px;
    color: #f97316;
    text-transform: uppercase;
    font-weight: 800;
    margin-bottom: 8px;
}

.form-group input {
    width: 100%;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    padding: 14px;
    border-radius: 12px;
    color: #fff;
    box-sizing: border-box;
}

.btn-update {
    width: 100%;
    background: #f97316;
    color: #000;
    padding: 16px;
    border: none;
    border-radius: 14px;
    font-weight: 800;
    cursor: pointer;
    text-transform: uppercase;
    margin-top: 20px;
}

.msg { padding: 15px; border-radius: 10px; margin-bottom: 20px; font-size: 14px; text-align: center; }
.success { background: rgba(34, 197, 94, 0.2); color: #22c55e; border: 1px solid #22c55e; }
.err { background: rgba(239, 68, 68, 0.2); color: #ef4444; border: 1px solid #ef4444; }
</style>

<div class="profile-page">
    <div class="profile-card">
        <h2>Admin <span>Profile</span></h2>

        <?php if($message): ?> <div class="msg success"><?= $message ?></div> <?php endif; ?>
        <?php if($error): ?> <div class="msg err"><?= $error ?></div> <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($admin['name']) ?>" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" value="<?= htmlspecialchars($admin['email']) ?>" required>
            </div>

            <div class="form-group">
                <label>New Password (leave blank to keep current)</label>
                <input type="password" name="new_password" placeholder="••••••••">
            </div>

            <button type="submit" name="update_profile" class="btn-update">Save Changes</button>
        </form>
    </div>
</div>

<?php include("../includes/footer.php"); ?>