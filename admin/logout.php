<?php
require_once "../config.php";
if (empty($_SESSION["is_admin"]) || $_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}
$submittedToken = $_POST["csrf_token"] ?? "";
if (empty($_SESSION["admin_csrf_token"]) || !hash_equals($_SESSION["admin_csrf_token"], $submittedToken)) {
    http_response_code(403);
    exit("Invalid security token. Please return to the dashboard and try again.");
}
$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), "", time() - 42000, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
}
session_destroy();
header("Location: login.php");
exit;
