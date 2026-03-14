<?php
include("../includes/auth_check.php");
include("../config/db.php");
include("../includes/passenger_header.php");

$ticket_id = (int)$_GET['id'];
$user_id = (int)$_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM support_tickets WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $ticket_id, $user_id);
$stmt->execute();
$ticket = $stmt->get_result()->fetch_assoc();

if (!$ticket) { die("<div class='page'>Unauthorized Access.</div>"); }
?>

<style>
    .page { max-width: 800px; margin: auto; padding: 40px 20px; }
    .chat-card { background: rgba(255,255,255,0.02); color:white;border: 1px solid rgba(255,255,255,0.1); border-radius: 30px; padding: 40px; }
    .bubble { padding: 20px; border-radius: 20px; margin-bottom: 25px; position: relative; }
    .user-bubble { background: rgba(249, 115, 22, 0.05); border: 1px solid rgba(249, 115, 22, 0.2); }
    .admin-bubble { background: rgba(74, 222, 128, 0.05); border: 1px solid rgba(74, 222, 128, 0.2); margin-left: 40px; }
    .label { font-size: 10px; font-weight: 800; text-transform: uppercase; margin-bottom: 8px; display: block; color: var(--accent); }
    .time { font-size: 10px; color: #64748b; margin-top: 10px; display: block; }
</style>

<div class="page">
    <a href="support.php" style="color:#94a3b8; text-decoration:none; font-size:14px;">← Back to Logs</a>
    <div class="chat-card" style="margin-top:20px;">
        <div class="bubble user-bubble">
            <span class="label">Passenger Message</span>
            <?= nl2br(htmlspecialchars($ticket['message'])) ?>
            <span class="time">Sent: <?= $ticket['created_at'] ?></span>
        </div>

        <?php if($ticket['admin_reply']): ?>
            <div class="bubble admin-bubble">
                <span class="label" style="color:#4ade80;">Station Command Response</span>
                <?= nl2br(htmlspecialchars($ticket['admin_reply'])) ?>
                <span class="time">Resolved: <?= $ticket['updated_at'] ?></span>
            </div>
        <?php else: ?>
            <div style="text-align:center; padding:20px; color:#64748b; font-style:italic;">
                Awaiting response from Ground Crew...
            </div>
        <?php endif; ?>
    </div>
</div>
<?php include("../includes/footer.php"); ?>