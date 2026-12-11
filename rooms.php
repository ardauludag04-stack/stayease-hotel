<?php
require_once "config.php";
$checkin = $_GET["checkin"] ?? "";
$checkout = $_GET["checkout"] ?? "";
$guests = max(1, (int)($_GET["guests"] ?? 1));
$rooms = $pdo->query("SELECT * FROM rooms WHERE is_active = 1 ORDER BY price_per_night ASC")->fetchAll();
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Our Rooms | StayEase</title><link rel="stylesheet" href="assets/style.css"></head><body>
<header class="site-header"><a class="brand" href="index.php"><span class="brand-mark">S</span> StayEase</a><nav><a href="index.php">Home</a><a class="active" href="rooms.php">Rooms</a><a href="admin/login.php">Admin</a></nav></header>
<main class="page-wrap">
  <div class="page-heading"><span class="eyebrow">STAY A LITTLE LONGER</span><h1>Rooms & suites</h1><p>Find the space that feels just right for your stay.</p></div>
  <?php if (isset($_GET["error"])): ?><div class="alert"><?= e($_GET["error"]) ?></div><?php endif; ?>
  <div class="room-grid">
  <?php foreach ($rooms as $room): ?>
    <article class="room-card">
      <div class="room-image <?= e($room["image_class"]) ?>"><span class="room-tag"><?= e($room["room_type"]) ?></span></div>
      <div class="room-info"><div class="room-title-row"><h2><?= e($room["name"]) ?></h2><span class="price">$<?= number_format((float)$room["price_per_night"], 0) ?><small> / night</small></span></div>
      <p><?= e($room["description"]) ?></p><div class="room-meta"><span>♧ Up to <?= (int)$room["capacity"] ?> guests</span><span>✦ Free Wi-Fi</span></div>
      <a class="button button-primary full-button" href="booking.php?room_id=<?= (int)$room["id"] ?>&checkin=<?= e($checkin) ?>&checkout=<?= e($checkout) ?>&guests=<?= $guests ?>">Book this room <span>→</span></a></div>
    </article>
  <?php endforeach; ?>
  </div>
</main><footer><a class="brand" href="index.php"><span class="brand-mark">S</span> StayEase</a><span>© <?= date("Y") ?> StayEase Hotel.</span><span>Made for memorable stays.</span></footer></body></html>
