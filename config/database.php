<?php

$localConfig = __DIR__ . "/database.local.php";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
];

if (file_exists($localConfig)) {
    require $localConfig;

    $port = 3306;
} else {
    $host = getenv("DB_HOST") ?: "localhost";
    $dbname = getenv("DB_NAME") ?: "taskflow_db";
    $username = getenv("DB_USER") ?: "root";
    $password = getenv("DB_PASSWORD") ?: "";
    $port = getenv("DB_PORT") ?: "3306";

    // Enable TLS for remote database connections.
    if ($host !== "localhost" && $host !== "127.0.0.1") {
        $options[PDO::MYSQL_ATTR_SSL_CA] =
            "/etc/ssl/certs/ca-certificates.crt";

        $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
    }
}

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

    $pdo = new PDO($dsn, $username, $password, $options);

} catch (PDOException $e) {
    error_log("Database connection failed: " . $e->getMessage());
    die("Database connection failed. Please try again later.");
}
