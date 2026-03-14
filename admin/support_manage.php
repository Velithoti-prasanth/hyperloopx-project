<?php
include("../config/db.php"); 
include("../includes/admin_check.php");

/* 1. AUTO-CLEANUP LOGIC 
   Deletes tickets that were 'Resolved' more than 2 days ago.
   This runs every time the page is loaded.
*/
$conn->query("DELETE FROM support_tickets 
              WHERE status = 'Resolved' 
              AND updated_at < NOW() - INTERVAL 2 DAY");

/* 2. HANDLE MANUAL RESOLUTION 
   Processes the admin's reply before any HTML is sent.
*/
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['ticket_id'])) {
    $tid = (int)$_POST['ticket_id'];
    $reply = $conn->real_escape_string($_POST['reply']);
    
    // update status and set updated_at to NOW for the 48-hour countdown
    $conn->query("UPDATE support_tickets 
                  SET admin_reply = '$reply', 
                      status = 'Resolved', 
                      updated_at = NOW() 
                  WHERE id = $tid");
    
    header("Location: support_manage.php?success=1");
    exit();
}

/* 3. FETCH DATA 
   Grabs all tickets and calculates how long they've been open.
*/
$tickets = $conn->query("SELECT t.*, u.name as passenger 
                         FROM support_tickets t 
                         JOIN users u ON t.user_id = u.id 
                         ORDER BY t.status DESC, t.created_at DESC");

// 4. INCLUDE THE HEADER (HTML output starts here)
include("../includes/admin_header.php");
?>

<style>
    /* Maintained your exact styling from previous screenshots */
    body { background: #020617; color: #fff; font-family: 'Manrope', sans-serif; padding: 40px; }
    .card { background: #0f172a; padding: 30px; border-radius: 20px; border: 1px solid #1e293b; margin-bottom: 20px; position: relative; }
    textarea { width: 100%; padding: 15px; border-radius: 10px; background: #020617; color: white; border: 1px solid #334155; margin-top: 10px; resize: none; }
    button { background: #f97316; border: none; padding: 10px 20px; border-radius: 8px; color: white; cursor: pointer; margin-top: 10px; font-weight: bold; transition: 0.2s; }
    button:hover { filter: brightness(1.2); transform: translateY(-1px); }
    
    .badge { padding: 5px 10px; border-radius: 5px; font-size: 12px; font-weight: bold; }
    .Open { background: #f97316; } 
    .Resolved { background: #22c55e; }
    
    .page-title { margin-bottom: 5px; font-family: 'Sora', sans-serif; }
    .cleanup-info { font-size: 11px; color: #94a3b8; display: block; margin-bottom: 30px; letter-spacing: 0.5px; }
    .time-stamp { font-size: 10px; color: #64748b; text-transform: uppercase; font-weight: 700; margin-top: 10px; display: block; }
</style>

<div style="max-width: 1200px; margin: auto; padding-top: 20px;">
    <h2 class="page-title">Ground Control: Support Desk</h2>
    <span class="cleanup-info">
        <span style="color: #f97316;">●</span> AUTO-PURGE ACTIVE: Resolved tickets are cleared from the system after 48 hours.
    </span>

    <?php if(isset($_GET['success'])): ?>
        <p style="color: #4ade80; background: rgba(74, 222, 128, 0.1); padding: 12px; border-radius: 10px; border: 1px solid #4ade80; margin-bottom: 25px; font-size: 14px;">
            ✔ Transmission authenticated. Response has been sent to the passenger.
        </p>
    <?php endif; ?>

    <?php if($tickets->num_rows > 0): ?>
        <?php while($t = $tickets->fetch_assoc()): ?>
            <div class="card">
                <div style="display:flex; justify-content:space-between; align-items: flex-start;">
                    <div>
                        <strong style="font-size: 18px;">Passenger: <?= htmlspecialchars($t['passenger']) ?></strong>
                        <span style="display: block; color: #64748b; font-size: 11px; margin-top: 4px;">TICKET-ID: #<?= $t['id'] ?></span>
                    </div>
                    <span class="badge <?= $t['status'] ?>"><?= $t['status'] ?></span>
                </div>

                <p style="background: rgba(255,255,255,0.03); padding: 18px; border-radius: 12px; margin-top: 20px; color: #cbd5e1; line-height: 1.6; border: 1px solid rgba(255,255,255,0.05);">
                    <?= htmlspecialchars($t['message']) ?>
                    <span class="time-stamp">Logged: <?= date('M d, Y | H:i', strtotime($t['created_at'])) ?></span>
                </p>

                <?php if($t['status'] == 'Open'): ?>
                    <form method="POST">
                        <input type="hidden" name="ticket_id" value="<?= $t['id'] ?>">
                        <textarea name="reply" placeholder="Compose official response..." required></textarea>
                        <button type="submit">Authorize & Send Response</button>
                    </form>
                <?php else: ?>
                    <div style="margin-top:20px; color:#4ade80; font-size:14px; background: rgba(34, 197, 94, 0.05); padding: 15px; border-radius: 12px; border-left: 3px solid #22c55e;">
                        <strong style="color:#94a3b8; font-size: 10px; text-transform: uppercase; display: block; margin-bottom: 8px;">Command Response:</strong> 
                        <?= htmlspecialchars($t['admin_reply']) ?>
                        <span class="time-stamp" style="color: #4ade80; opacity: 0.7;">Resolved: <?= date('M d, H:i', strtotime($t['updated_at'])) ?></span>
                    </div>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div style="text-align:center; padding:80px 20px; border: 1px dashed #1e293b; border-radius: 30px; background: rgba(255,255,255,0.01);">
            <div style="font-size: 40px; margin-bottom: 15px; filter: grayscale(1);">📡</div>
            <h3 style="color: #94a3b8; font-family: 'Sora';">No active support requests</h3>
            <p style="color: #64748b; font-size: 14px;">All transmissions are currently clear.</p>
        </div>
    <?php endif; ?>
</div>

<?php include("../includes/footer.php"); ?>