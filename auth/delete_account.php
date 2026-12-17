
<?php

require_once __DIR__ . "/../config/session.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../config/csrf.php";

// Allow POST requests only
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method not allowed.");
}

// Verify CSRF token
if (!validateCsrfToken($_POST["csrf_token"] ?? "")) {
    http_response_code(403);
    exit("Invalid security token. Please refresh the page.");
}

// Verify authenticated user
$userId = filter_var(
    $_SESSION["user_id"] ?? null,
    FILTER_VALIDATE_INT
);

if (!$userId || $userId <= 0) {
    http_response_code(401);
    exit("Please log in again.");
}

// Get password confirmation
$password = $_POST["password"] ?? "";

if (!is_string($password) || $password === "") {
    http_response_code(400);
    exit("Password is required.");
}

try {

    // Get current user's password hash
    $stmt = $pdo->prepare(
        "SELECT password FROM users WHERE id = ?"
    );

    $stmt->execute([$userId]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user["password"])) {
        http_response_code(403);
        exit("Incorrect password.");
    }

    // Delete only the authenticated user's account
    $delete = $pdo->prepare(
        "DELETE FROM users WHERE id = ?"
    );

    $delete->execute([$userId]);

    if ($delete->rowCount() !== 1) {
        http_response_code(500);
        exit("Account deletion failed.");
    }

    // Clear session data
    $_SESSION = [];

    // Expire session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            "",
            [
                "expires" => time() - 42000,
                "path" => $params["path"],
                "domain" => $params["domain"],
                "secure" => $params["secure"],
                "httponly" => $params["httponly"],
                "samesite" => $params["samesite"]
            ]
        );
    }

    session_destroy();

    header("Location: register.php?deleted=1");
    exit;

} catch (PDOException $e) {

    error_log("Account deletion failed: " . $e->getMessage());

    http_response_code(500);
    exit("Account deletion failed. Please try again later.");
}
