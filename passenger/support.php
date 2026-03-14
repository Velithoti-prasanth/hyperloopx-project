<?php
include("../includes/auth_check.php");
include("../config/db.php");
include("../includes/passenger_header.php");

$user_id = (int)$_SESSION['user_id'];

// Fetch tickets with reply status
$history_query = "SELECT * FROM support_tickets WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($history_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$history_result = $stmt->get_result();
?>

<style>
    :root { --bg-deep: #060a16; --accent: #f97316; --glass: rgba(255, 255, 255, 0.03); --glass-border: rgba(255, 255, 255, 0.08); }
    body { background: var(--bg-deep); color: #f8fafc; font-family: 'Manrope', sans-serif; }
    .page { max-width: 1000px; margin: auto; padding: 40px 20px; }
    .support-box { background: var(--glass); border: 1px solid var(--glass-border); padding: 30px; border-radius: 30px; backdrop-filter: blur(10px); margin-bottom: 30px; }
    textarea { width: 100%; height: 120px; background: rgba(0,0,0,0.2); border: 1px solid var(--glass-border); border-radius: 15px; color: white; padding: 15px; margin-bottom: 15px; }
    .btn-send { width: 100%; padding: 15px; background: var(--accent); border: none; border-radius: 12px; color: white; font-weight: 800; cursor: pointer; }
    
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th { text-align: left; padding: 15px; color: var(--accent); font-size: 11px; text-transform: uppercase; border-bottom: 1px solid var(--glass-border); }
    td { padding: 15px; font-size: 14px; border-bottom: 1px solid rgba(255,255,255,0.02); }
    
    .status-badge { padding: 4px 10px; border-radius: 6px; font-size: 10px; font-weight: 800; }
    .status-Open { background: rgba(249, 115, 22, 0.1); color: var(--accent); }
    .status-Resolved { background: rgba(34, 197, 94, 0.1); color: #4ade80; }
    .reply-alert { font-size: 10px; color: #4ade80; font-weight: 800; display: block; margin-top: 5px; }
</style>

<div class="page">
    <div style="text-align:center; margin-bottom:40px;">
        <h1 style="font-family:'Sora';">Support Manifest</h1>
        <p style="color:#94a3b8;">Active Uplink to Station Command</p>
    </div>

    <div class="support-box">
        <form action="send_ticket.php" method="POST">
            <textarea name="message" required placeholder="Describe your issue or request assistance..."></textarea>
            <button type="submit" class="btn-send">Broadcast Transmission</button>
        </form>
    </div>

    <div class="support-box">
        <h3>Transmission Logs</h3>
        <table>
            <thead>
                <tr>
                    <th>Timestamp</th>
                    <th>Message Fragment</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $history_result->fetch_assoc()): ?>
                <tr>
                    <td><?= date('M d, H:i', strtotime($row['created_at'])) ?></td>
                    <td>
                        <?= htmlspecialchars(substr($row['message'], 0, 40)) ?>...
                        <?php if($row['admin_reply']): ?>
                            <span class="reply-alert">● NEW RESPONSE RECEIVED</span>
                        <?php endif; ?>
                    </td>
                    <td><span class="status-badge status-<?= $row['status'] ?>"><?= $row['status'] ?></span></td>
                    <td><a href="support_view.php?id=<?= $row['id'] ?>" style="color:var(--accent); text-decoration:none; font-weight:800; font-size:12px;">OPEN CHAT →</a></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include("../includes/footer.php"); ?>