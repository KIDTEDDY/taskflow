
<?php
require_once __DIR__ . "/../config/session.php";

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../config/csrf.php";

$errors = [];
$fullName = "";
$email = "";
$accountDeleted = isset($_GET["deleted"]) && $_GET["deleted"] === "1";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (!validateCsrfToken($_POST["csrf_token"] ?? "")) {
        http_response_code(403);
        $errors[] = "Invalid security token. Please refresh the page.";
    }
    $fullName = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    // Validate full name
if ($fullName === "" || strlen($fullName) > 100) {
    $errors[] = "Full name must be between 1 and 100 characters.";
}

// Validate email
if (
    strlen($email) > 150 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL)
) {
    $errors[] = "Please enter a valid email address (maximum 150 characters).";
}

// Validate password
if (strlen($password) < 8) {
    $errors[] = "Password must contain at least 8 characters.";
}

if (strlen($password) > 72) {
    $errors[] = "Password cannot exceed 72 characters.";
}

    if ($password !== $confirmPassword) {
        $errors[] = "Passwords do not match.";
    }

    if (empty($errors)) {
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->fetch()) {
            $errors[] = "This email is already registered.";
        } else {

            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $insert = $pdo->prepare(
                "INSERT INTO users (full_name, email, password)
                 VALUES (?, ?, ?)"
            );

            $insert->execute([
                $fullName,
                $email,
                $hashedPassword
            ]);

            $_SESSION["success"] = "Registration successful. Please log in.";

            header("Location: login.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | TaskFlow</title>
    <link rel="stylesheet" href="<?= APP_BASE_PATH ?>/css/style.css?v=10">
</head>
<body>

<div class="auth-container">

    <div class="auth-card">

        <h1>Create Account</h1>
        <p>Join TaskFlow and organize your work.</p>

	<?php if ($accountDeleted): ?>
    <div class="auth-success">
        Your account and associated data have been permanently deleted.
    </div>
<?php endif; ?>
        <?php if (!empty($errors)): ?>
            <div class="auth-errors">
                <?php foreach ($errors as $error): ?>
                    <p><?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST">

    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars(generateCsrfToken(), ENT_QUOTES, 'UTF-8') ?>"
    >

            <label>Full Name</label>
            <input
                type="text"
                name="full_name"
                value="<?= htmlspecialchars($fullName) ?>"
                required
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
                minlength="8"
                required
            >

            <label>Confirm Password</label>
            <input
                type="password"
                name="confirm_password"
                minlength="8"
                required
            >

            <button type="submit" class="primary-button">
                Create Account
            </button>

        </form>

        <p class="auth-footer">
            Already have an account?
            <a href="login.php">Login</a>
        </p>

    </div>

</div>

</body>
</html>
