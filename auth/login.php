<?php
require_once __DIR__ . "/../config/session.php";

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../config/csrf.php";
$error = "";
$email = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {
	    if (!validateCsrfToken($_POST["csrf_token"] ?? "")) {
        http_response_code(403);
        $error = "Invalid security token. Please refresh the page.";
    } else {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $ipAddress = $_SERVER["REMOTE_ADDR"] ?? "unknown";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === "") {

        $error = "Please enter a valid email and password.";

    } else {

        // Check previous login attempts
        $attemptStmt = $pdo->prepare(
            "SELECT attempts, locked_until
             FROM login_attempts
             WHERE email = ? AND ip_address = ?"
        );

        $attemptStmt->execute([$email, $ipAddress]);
        $attemptData = $attemptStmt->fetch();

        // Check whether this email and IP are locked
        $isLocked = (
            $attemptData &&
            !empty($attemptData["locked_until"]) &&
            strtotime($attemptData["locked_until"]) > time()
        );

        if ($isLocked) {

            $error = "Too many failed login attempts. Please try again in 15 minutes.";

        } else {

            // Find user
            $stmt = $pdo->prepare(
                "SELECT id, full_name, email, password
                 FROM users
                 WHERE email = ?"
            );

            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user["password"])) {

                // Clear failed attempts after successful login
                $deleteAttempts = $pdo->prepare(
                    "DELETE FROM login_attempts
                     WHERE email = ? AND ip_address = ?"
                );

                $deleteAttempts->execute([$email, $ipAddress]);

                session_regenerate_id(true);

                $_SESSION["user_id"] = $user["id"];
                $_SESSION["user_name"] = $user["full_name"];
                $_SESSION["user_email"] = $user["email"];

                header("Location: ../index.php");
                exit;

            } else {

                // Calculate failed attempts
                if ($attemptData) {

                    if (
                        !empty($attemptData["locked_until"]) &&
                        strtotime($attemptData["locked_until"]) <= time()
                    ) {
                        $attempts = 1;
                    } else {
                        $attempts = (int) $attemptData["attempts"] + 1;
                    }

                    $lockedUntil = $attempts >= 5
                        ? date("Y-m-d H:i:s", time() + 900)
                        : null;

                    $updateAttempts = $pdo->prepare(
                        "UPDATE login_attempts
                         SET attempts = ?, last_attempt = NOW(),
                             locked_until = ?
                         WHERE email = ? AND ip_address = ?"
                    );

                    $updateAttempts->execute([
                        $attempts,
                        $lockedUntil,
                        $email,
                        $ipAddress
                    ]);

                } else {

                    $attempts = 1;

                    $insertAttempt = $pdo->prepare(
                        "INSERT INTO login_attempts
                         (email, ip_address, attempts, last_attempt)
                         VALUES (?, ?, 1, NOW())"
                    );

                    $insertAttempt->execute([$email, $ipAddress]);
                }

                if ($attempts >= 5) {
                    $error = "Too many failed login attempts. Please try again in 15 minutes.";
                } else {
                    $error = "Incorrect email or password.";
                }
            }
        }
    }
  }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | TaskFlow</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg?v=2">
    <link rel="stylesheet" href="<?= APP_BASE_PATH ?>/css/style.css?v=10">
</head>
<body>

<div class="auth-container">
    <div class="auth-card">

        <h1>Welcome Back</h1>
        <p>Login to continue using TaskFlow.</p>

        <?php if (isset($_SESSION["success"])): ?>
            <p class="auth-success">
                <?= htmlspecialchars($_SESSION["success"]) ?>
            </p>
            <?php unset($_SESSION["success"]); ?>
        <?php endif; ?>

        <?php if ($error !== ""): ?>
            <div class="auth-errors">
                <p><?= htmlspecialchars($error) ?></p>
            </div>
        <?php endif; ?>

        <form method="POST">
	    <input
	    type="hidden"
	    name="csrf_token"
	    value="<?= htmlspecialchars(generateCsrfToken(), ENT_QUOTES, 'UTF-8') ?>"
	>
            <label>Email Address</label>
            <input
                type="email"
                name="email"
                value="<?= htmlspecialchars($email) ?>"
                required
            >

            <label>Password</label>
            <input
                type="password"
                name="password"
                required
            >

            <button type="submit" class="primary-button">
                Login
            </button>

        </form>

        <p class="auth-footer">
            Don't have an account?
            <a href="register.php">Create Account</a>
        </p>

    </div>
</div>

</body>
</html>
