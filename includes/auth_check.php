
<?php

require_once __DIR__ . "/../config/session.php";

// Verify that the user is authenticated
if (
    !isset($_SESSION["user_id"]) ||
    !filter_var($_SESSION["user_id"], FILTER_VALIDATE_INT) ||
    (int) $_SESSION["user_id"] <= 0
) {
    $_SESSION = [];
    session_destroy();

    header("Location: " . APP_BASE_PATH . "/auth/login.php");
    exit;
}
