<?php
require_once "config.php";
$roomId = (int)($_GET["room_id"] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM rooms WHERE id = ? AND is_active = 1");
$stmt->execute([$roomId]); $room = $stmt->fetch();
if (!$room) { header("Location: rooms.php"); exit; }
$checkin = $_GET["checkin"] ?? ""; $checkout = $_GET["checkout"] ?? "";
$guests = max(1, (int)($_GET["guests"] ?? 1));
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["customer_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $in = $_POST["checkin"] ?? ""; $out = $_POST["checkout"] ?? "";
    $guestCount = (int)($_POST["guests"] ?? 1);
    $today = new DateTimeImmutable(date("Y-m-d"));
    $checkinDate = DateTimeImmutable::createFromFormat("!Y-m-d", $in);
    $checkoutDate = DateTimeImmutable::createFromFormat("!Y-m-d", $out);
    $validCheckin = $checkinDate && $checkinDate->format("Y-m-d") === $in;
    $validCheckout = $checkoutDate && $checkoutDate->format("Y-m-d") === $out;
    if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === "") {
        $error = "Please enter your name, a valid email address and phone number.";
    } elseif (!$validCheckin || !$validCheckout || $checkinDate < $today || $checkoutDate <= $checkinDate) {
        $error = "Please choose valid future dates. Check-out must be after check-in.";
    } elseif ($guestCount < 1 || $guestCount > (int)$room["capacity"]) {
        $error = "The selected room cannot accommodate that number of guests.";
    } else {
        $check = $pdo->prepare("SELECT COUNT(*) FROM reservations WHERE room_id = ? AND status = 'Confirmed' AND checkin < ? AND checkout > ?");
        $check->execute([$roomId, $out, $in]);
        if ((int)$check->fetchColumn() > 0) {
            $error = "Sorry, this room is not available for those dates. Please choose another date.";
        } else {
            $nights = $checkinDate->diff($checkoutDate)->days;
            $total = $nights * (float)$room["price_per_night"];
            $insert = $pdo->prepare("INSERT INTO reservations (room_id, customer_name, email, phone, checkin, checkout, guests, total_price, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Confirmed')");
            $insert->execute([$roomId, $name, $email, $phone, $in, $out, $guestCount, $total]);
            header("Location: confirmation.php?id=" . $pdo->lastInsertId()); exit;
        }
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Book your stay | StayEase</title><link rel="stylesheet" href="assets/style.css"></head><body>
<header class="site-header"><a class="brand" href="index.php"><span class="brand-mark">S</span> StayEase</a><nav><a href="index.php">Home</a><a class="active" href="rooms.php">Rooms</a><a href="admin/login.php">Admin</a></nav></header>
<main class="page-wrap narrow"><div class="page-heading"><span class="eyebrow">JUST ONE MORE STEP</span><h1>Book your stay</h1><p>Complete your details to reserve your room.</p></div>
<div class="booking-layout"><section class="form-card">
<?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="booking-form">
<label>Full name<input name="customer_name" required value="<?= e($_POST["customer_name"] ?? "") ?>" placeholder="Your full name"></label>
<label>Email address<input type="email" name="email" required value="<?= e($_POST["email"] ?? "") ?>" placeholder="you@example.com"></label>
<label>Phone number<input name="phone" required value="<?= e($_POST["phone"] ?? "") ?>" placeholder="+1 555 000 0000"></label>
<div class="form-row"><label>Check-in<input type="date" name="checkin" id="booking-checkin" required value="<?= e($_POST["checkin"] ?? $checkin) ?>"></label><label>Check-out<input type="date" name="checkout" id="booking-checkout" required value="<?= e($_POST["checkout"] ?? $checkout) ?>"></label></div>
<label>Guests<select name="guests"><?php for($i=1;$i<=(int)$room["capacity"];$i++): ?><option value="<?= $i ?>" <?= $i === $guests ? "selected" : "" ?>><?= $i ?> guest<?= $i>1?"s":"" ?></option><?php endfor; ?></select></label>
<button class="button button-primary full-button" type="submit">Confirm reservation <span>→</span></button>
</form></section>
<aside class="summary-card"><div class="summary-image <?= e($room["image_class"]) ?>"></div><span class="eyebrow">YOUR ROOM</span><h2><?= e($room["name"]) ?></h2><p><?= e($room["room_type"]) ?> · Up to <?= (int)$room["capacity"] ?> guests</p><div class="summary-price">$<?= number_format((float)$room["price_per_night"],0) ?><small> / night</small></div><p class="small-muted">Your reservation will be confirmed once you submit this form. No online payment is collected.</p><p class="small-muted">Demo site: please don't enter real personal details. Bookings are visible in the public demo admin panel.</p></aside></div></main>
<footer><a class="brand" href="index.php"><span class="brand-mark">S</span> StayEase</a><span>© <?= date("Y") ?> StayEase Hotel.</span><span>Made for memorable stays.</span></footer></body></html>
