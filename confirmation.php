<?php
require_once "config.php";
$id = (int)($_GET["id"] ?? 0);
$stmt = $pdo->prepare("SELECT r.*, rooms.name AS room_name FROM reservations r JOIN rooms ON rooms.id = r.room_id WHERE r.id = ?");
$stmt->execute([$id]); $booking = $stmt->fetch();
if (!$booking) { header("Location: index.php"); exit; }
$nights = (new DateTime($booking["checkin"]))->diff(new DateTime($booking["checkout"]))->days;
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Reservation confirmed | StayEase</title><link rel="stylesheet" href="assets/style.css"></head><body>
<header class="site-header"><a class="brand" href="index.php"><span class="brand-mark">S</span> StayEase</a><nav><a href="index.php">Home</a><a href="rooms.php">Rooms</a></nav></header>
<main class="page-wrap narrow"><section class="confirmation-card"><div class="success-icon">✓</div><span class="eyebrow">THANK YOU FOR CHOOSING STAYEASE</span><h1>Your stay is confirmed!</h1><p>We look forward to welcoming you. Here are your reservation details.</p>
<div class="booking-reference">BOOKING REFERENCE <strong>#SE-<?= str_pad((string)$booking["id"], 5, "0", STR_PAD_LEFT) ?></strong></div>
<div class="confirmation-details"><div><small>GUEST</small><strong><?= e($booking["customer_name"]) ?></strong></div><div><small>ROOM</small><strong><?= e($booking["room_name"]) ?></strong></div><div><small>CHECK-IN</small><strong><?= e($booking["checkin"]) ?></strong></div><div><small>CHECK-OUT</small><strong><?= e($booking["checkout"]) ?></strong></div><div><small>DURATION</small><strong><?= $nights ?> night(s)</strong></div><div><small>TOTAL</small><strong>$<?= number_format((float)$booking["total_price"],2) ?></strong></div></div>
<a class="button button-primary" href="index.php">Back to homepage <span>→</span></a></section></main>
<footer><a class="brand" href="index.php"><span class="brand-mark">S</span> StayEase</a><span>© <?= date("Y") ?> StayEase Hotel.</span><span>Made for memorable stays.</span></footer></body></html>
