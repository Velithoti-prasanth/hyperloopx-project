<?php
include("../includes/auth_check.php");
include("../config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = (int)$_SESSION['user_id'];
    $message = trim($_POST['message']);

    if (!empty($message)) {
        // Use prepared statements for security
        $stmt = $conn->prepare("INSERT INTO support_tickets (user_id, message, status, created_at) VALUES (?, ?, 'Open', NOW())");
        $stmt->bind_param("is", $user_id, $message);
        
        if ($stmt->execute()) {
            header("Location: support.php?status=sent");
        } else {
            header("Location: support.php?status=error");
        }
        $stmt->close();
    } else {
        header("Location: support.php");
    }
} else {
    header("Location: support.php");
}
?>