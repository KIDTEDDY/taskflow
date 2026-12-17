<?php

// Application base path:
// Local XAMPP: /taskflow
// Production: empty string
$basePath = getenv("APP_BASE_PATH");

if ($basePath === false) {
    $isProduction = !empty($_SERVER["RENDER"]);
    $basePath = $isProduction ? "" : "/taskflow";
}

define("APP_BASE_PATH", rtrim($basePath, "/"));

// Configure secure session handling
if (session_status() === PHP_SESSION_NONE) {

    ini_set("session.use_strict_mode", "1");
    ini_set("session.use_only_cookies", "1");
    ini_set("session.use_trans_sid", "0");

    session_set_cookie_params([
        "lifetime" => 0,
        "path" => APP_BASE_PATH . "/",
        "domain" => "",
        "secure" => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
        "httponly" => true,
        "samesite" => "Lax"
    ]);

    session_start();
}
