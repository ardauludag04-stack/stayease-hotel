<?php
require_once "config.php";
$roomCount = (int)$pdo->query("SELECT COUNT(*) FROM rooms WHERE is_active = 1")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>StayEase | Find your perfect stay</title><link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header">
  <a class="brand" href="index.php"><span class="brand-mark">S</span> StayEase</a>
  <nav><a class="active" href="index.php">Home</a><a href="rooms.php">Rooms</a><a href="admin/login.php">Admin</a></nav>
</header>
<main>
  <section class="hero">
    <div class="hero-content">
      <span class="eyebrow">A BETTER WAY TO STAY</span>
      <h1>Find your place.<br><em>Feel at home.</em></h1>
      <p>Thoughtfully designed rooms, warm hospitality, and a stay worth remembering.</p>
      <a class="button button-light" href="rooms.php">Explore rooms <span>→</span></a>
    </div>
    <div class="hero-note"><span class="note-dot"></span> Your next stay starts here</div>
  </section>
  <section class="search-panel">
    <form action="rooms.php" method="get" class="search-form">
      <label>CHECK-IN<input type="date" name="checkin" id="checkin" required></label>
      <label>CHECK-OUT<input type="date" name="checkout" id="checkout" required></label>
      <label>GUESTS<select name="guests"><option>1</option><option selected>2</option><option>3</option><option>4</option></select></label>
      <button class="button button-primary" type="submit">Find a room <span>→</span></button>
    </form>
  </section>
  <section class="section intro-section">
    <div><span class="eyebrow">WELCOME TO STAYEASE</span><h2>Comfort in every<br>little detail.</h2></div>
    <div class="intro-copy"><p>Whether you're planning a weekend escape or a longer visit, StayEase makes finding and booking your room simple.</p><a class="text-link" href="rooms.php">Discover our rooms <span>↗</span></a></div>
  </section>
  <section class="section feature-strip">
    <article><span class="feature-icon">✦</span><h3>Thoughtful comfort</h3><p>Spaces designed to help you relax and recharge.</p></article>
    <article><span class="feature-icon">⌖</span><h3>Easy booking</h3><p>Choose your dates and reserve in just a few steps.</p></article>
    <article><span class="feature-icon">♡</span><h3>Warm hospitality</h3><p>A welcoming experience from arrival to departure.</p></article>
  </section>
  <section class="cta-band"><div><span class="eyebrow">MAKE YOURSELF AT HOME</span><h2>Your room is waiting.</h2></div><a class="button button-light" href="rooms.php">View all rooms <span>→</span></a></section>
</main>
<footer><a class="brand" href="index.php"><span class="brand-mark">S</span> StayEase</a><span>© <?= date("Y") ?> StayEase Hotel. All rights reserved.</span><span>Made for memorable stays.</span></footer>
<script src="assets/script.js"></script>
</body></html>
