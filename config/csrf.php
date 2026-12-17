<?php

require_once __DIR__ . "/session.php";
// Generate or retrieve CSRF token
function generateCsrfToken(): string
{
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }

    return $_SESSION["csrf_token"];
}

// Validate submitted CSRF token
function validateCsrfToken(?string $token): bool
{
    if (
        empty($_SESSION["csrf_token"]) ||
        empty($token)
    ) {
        return false;
    }

    return hash_equals($_SESSION["csrf_token"], $token);
}
