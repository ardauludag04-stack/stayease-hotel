<?php
require_once "../config.php";
if (empty($_SESSION["is_admin"])) { header("Location: login.php"); exit; }
if (empty($_SESSION["admin_csrf_token"])) {
    $_SESSION["admin_csrf_token"] = bin2hex(random_bytes(32));
}
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["cancel"])) {
    $submittedToken = $_POST["csrf_token"] ?? "";
    if (!hash_equals($_SESSION["admin_csrf_token"], $submittedToken)) {
        http_response_code(403);
        exit("Invalid security token. Please return to the dashboard and try again.");
    }
    $cancel = $pdo->prepare("UPDATE reservations SET status='Cancelled' WHERE id=? AND status='Confirmed'");
    $cancel->execute([(int)$_POST["cancel"]]);
    header("Location: dashboard.php"); exit;
}
$reservations = $pdo->query("SELECT reservations.*, rooms.name AS room_name FROM reservations JOIN rooms ON rooms.id=reservations.room_id ORDER BY reservations.created_at DESC")->fetchAll();
$total = (int)$pdo->query("SELECT COUNT(*) FROM reservations")->fetchColumn();
$confirmed = (int)$pdo->query("SELECT COUNT(*) FROM reservations WHERE status='Confirmed'")->fetchColumn();
$rooms = (int)$pdo->query("SELECT COUNT(*) FROM rooms WHERE is_active=1")->fetchColumn();
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Admin Dashboard | StayEase</title><link rel="stylesheet" href="../assets/style.css"></head><body>
<header class="site-header"><a class="brand" href="../index.php"><span class="brand-mark">S</span> StayEase</a><nav><a href="../index.php">View website</a><form method="post" action="logout.php" class="logout-form"><input type="hidden" name="csrf_token" value="<?= e($_SESSION["admin_csrf_token"]) ?>"><button type="submit" class="nav-logout">Log out</button></form></nav></header>
<main class="page-wrap"><div class="page-heading dashboard-heading"><div><span class="eyebrow">STAYEASE MANAGEMENT</span><h1>Dashboard</h1><p>Welcome back. Here is your reservation overview.</p></div><a class="button button-primary" href="../rooms.php">View website ↗</a></div>
<div class="stats-grid"><article class="stat-card"><span>Total bookings</span><strong><?= $total ?></strong><small>All reservations</small></article><article class="stat-card"><span>Confirmed bookings</span><strong><?= $confirmed ?></strong><small>Currently confirmed</small></article><article class="stat-card"><span>Available room types</span><strong><?= $rooms ?></strong><small>Active room listings</small></article></div>
<section class="table-card"><div class="table-heading"><div><span class="eyebrow">BOOKING MANAGEMENT</span><h2>Recent reservations</h2></div></div>
<div class="table-scroll"><table><thead><tr><th>Guest</th><th>Room</th><th>Dates</th><th>Total</th><th>Status</th><th>Action</th></tr></thead><tbody>
<?php if(!$reservations): ?><tr><td colspan="6">No reservations yet.</td></tr><?php endif; ?>
<?php foreach($reservations as $r): ?><tr><td><strong><?= e($r["customer_name"]) ?></strong><small><?= e($r["email"]) ?></small></td><td><?= e($r["room_name"]) ?></td><td><?= e($r["checkin"]) ?><small>to <?= e($r["checkout"]) ?></small></td><td>$<?= number_format((float)$r["total_price"],2) ?></td><td><span class="status <?= $r["status"]==="Confirmed"?"status-confirmed":"status-cancelled" ?>"><?= e($r["status"]) ?></span></td><td><?php if($r["status"]==="Confirmed"): ?><form method="post" action="dashboard.php" onsubmit="return confirm('Cancel this reservation?')"><input type="hidden" name="csrf_token" value="<?= e($_SESSION["admin_csrf_token"]) ?>"><input type="hidden" name="cancel" value="<?= (int)$r["id"] ?>"><button type="submit" class="cancel-link">Cancel</button></form><?php else: ?>—<?php endif; ?></td></tr><?php endforeach; ?>
</tbody></table></div></section></main><footer><a class="brand" href="../index.php"><span class="brand-mark">S</span> StayEase</a><span>Admin dashboard</span><span>© <?= date("Y") ?> StayEase Hotel.</span></footer></body></html>
