<?php
require_once __DIR__ . '/includes/awal.php';

// Logout hanya diproses melalui POST.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), "", [
            "expires" => time() - 42000,
            "path" => $params["path"],
            "domain" => $params["domain"],
            "secure" => $params["secure"],
            "httponly" => $params["httponly"],
            "samesite" => "Lax"
        ]);
    }

    session_destroy();
}

header("Location: login.php");
exit;
