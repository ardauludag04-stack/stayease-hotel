<?php
require_once "../config.php";
$error = "";
// Coursework demo account. The password is stored as a one-way hash, not plain text.
$adminUsername = "admin";
$adminPasswordHash = '$2y$12$IQezETbDYA6H8nXoWFQXTus2J5e4tIDerjVKY2NYqm9N13VbD08ie';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $submittedUsername = $_POST["username"] ?? "";
    $submittedPassword = $_POST["password"] ?? "";
    if ($submittedUsername === $adminUsername && password_verify($submittedPassword, $adminPasswordHash)) {
        session_regenerate_id(true);
        $_SESSION["is_admin"] = true;
        $_SESSION["admin_csrf_token"] = bin2hex(random_bytes(32));
        header("Location: dashboard.php"); exit;
    } else { $error = "Incorrect username or password."; }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Admin Login | StayEase</title><link rel="stylesheet" href="../assets/style.css"></head><body>
<header class="site-header"><a class="brand" href="../index.php"><span class="brand-mark">S</span> StayEase</a><nav><a href="../index.php">Home</a><a href="../rooms.php">Rooms</a></nav></header>
<main class="page-wrap narrow"><div class="page-heading"><span class="eyebrow">STAFF ACCESS</span><h1>Admin login</h1><p>Sign in to manage room reservations.</p></div><section class="form-card login-card">
<?php if($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="booking-form"><label>Username<input name="username" required></label><label>Password<input type="password" name="password" required></label><button class="button button-primary full-button">Sign in <span>→</span></button></form>
<p class="small-muted">Demo login: <strong>admin</strong> / <strong>admin123</strong></p></section></main>
<footer><a class="brand" href="../index.php"><span class="brand-mark">S</span> StayEase</a><span>© <?= date("Y") ?> StayEase Hotel.</span><span>Staff area</span></footer></body></html>
