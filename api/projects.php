
<?php

require_once __DIR__ . "/../config/session.php";

header("Content-Type: application/json");

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../config/csrf.php";
// Handle unexpected API errors safely
set_exception_handler(function ($exception) {

    error_log("Projects API error: " . $exception->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "An unexpected server error occurred. Please try again later."
    ]);

    exit;
});
// Check login
if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode([
        "success" => false,
        "message" => "Unauthorized. Please log in."
    ]);
    exit;
}

$userId = (int) $_SESSION["user_id"];
$method = $_SERVER["REQUEST_METHOD"];

// Validate CSRF token for database-changing requests
if (in_array($method, ["POST", "PUT", "DELETE"], true)) {

    $csrfToken = $_SERVER["HTTP_X_CSRF_TOKEN"] ?? "";

    if (!validateCsrfToken($csrfToken)) {

        http_response_code(403);

        echo json_encode([
            "success" => false,
            "message" => "Invalid CSRF token. Please refresh the page."
        ]);

        exit;
    }
}

// GET: Load only this user's projects
if ($method === "GET") {

    $stmt = $pdo->prepare(
        "SELECT id, name, description,
                start_date AS startDate,
                deadline, status
         FROM projects
         WHERE user_id = ?
         ORDER BY created_at DESC"
    );

    $stmt->execute([$userId]);

    echo json_encode([
        "success" => true,
        "projects" => $stmt->fetchAll()
    ]);

    exit;
}

// POST: Create a project
if ($method === "POST") {

    $data = json_decode(file_get_contents("php://input"), true);

    if (!is_array($data)) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "Invalid data."
        ]);
        exit;
    }

        // Validate project name
    $name = $data["name"] ?? "";

    if (!is_string($name)) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Invalid project name."]);
        exit;
    }

    $name = trim($name);

    if ($name === "" || strlen($name) > 255) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Project name must be between 1 and 255 characters."]);
        exit;
    }

    // Validate description
    $description = $data["description"] ?? "";

    if (!is_string($description) || strlen($description) > 5000) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Invalid project description."]);
        exit;
    }

    $description = trim($description);

    // Validate project status
    $status = $data["status"] ?? "Planning";

    if (!in_array($status, ["Planning", "In Progress", "Completed", "On Hold"], true)) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Invalid project status."]);
        exit;
    }

    // Validate project dates
    $startDate = $data["startDate"] ?? null;
    $deadline = $data["deadline"] ?? null;

    foreach (["Start date" => &$startDate, "Deadline" => &$deadline] as $label => &$dateValue) {

        if ($dateValue === "") {
            $dateValue = null;
        }

        if ($dateValue !== null) {

            if (
                !is_string($dateValue) ||
                !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateValue)
            ) {
                http_response_code(400);
                echo json_encode(["success" => false, "message" => "Invalid " . strtolower($label) . "."]);
                exit;
            }

            $parsedDate = DateTime::createFromFormat("!Y-m-d", $dateValue);

            if (!$parsedDate || $parsedDate->format("Y-m-d") !== $dateValue) {
                http_response_code(400);
                echo json_encode(["success" => false, "message" => "Invalid calendar date for " . strtolower($label) . "."]);
                exit;
            }
        }
    }

    unset($dateValue);

    if ($startDate !== null && $deadline !== null && $deadline < $startDate) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Deadline cannot be before the start date."]);
        exit;
    }

    // Save project
    $stmt = $pdo->prepare(
        "INSERT INTO projects
         (user_id, name, description, start_date, deadline, status)
         VALUES (?, ?, ?, ?, ?, ?)"
    );

    $stmt->execute([
        $userId,
        $name,
        $description,
        $startDate,
        $deadline,
        $status
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Project created successfully.",
        "id" => (int) $pdo->lastInsertId()
    ]);

    exit;
}

// PUT: Update a project
if ($method === "PUT") {

        $data = json_decode(file_get_contents("php://input"), true);

    if (!is_array($data)) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Invalid data."]);
        exit;
    }

    // Validate project ID
    $id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);

    if ($id === false || $id === null || $id <= 0) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Invalid project ID."]);
        exit;
    }

    // Validate project name
    $name = $data["name"] ?? "";

    if (!is_string($name)) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Invalid project name."]);
        exit;
    }

    $name = trim($name);

    if ($name === "" || strlen($name) > 255) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Project name must be between 1 and 255 characters."]);
        exit;
    }

    // Validate description
    $description = $data["description"] ?? "";

    if (!is_string($description) || strlen($description) > 5000) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Invalid project description."]);
        exit;
    }

    $description = trim($description);

    // Validate status
    $status = $data["status"] ?? "Planning";

    if (!in_array($status, ["Planning", "In Progress", "Completed", "On Hold"], true)) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Invalid project status."]);
        exit;
    }

    // Validate dates
    $startDate = $data["startDate"] ?? null;
    $deadline = $data["deadline"] ?? null;

    foreach (["Start date" => &$startDate, "Deadline" => &$deadline] as $label => &$dateValue) {

        if ($dateValue === "") {
            $dateValue = null;
        }

        if ($dateValue !== null) {

            if (
                !is_string($dateValue) ||
                !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateValue)
            ) {
                http_response_code(400);
                echo json_encode(["success" => false, "message" => "Invalid " . strtolower($label) . "."]);
                exit;
            }

            $parsedDate = DateTime::createFromFormat("!Y-m-d", $dateValue);

            if (!$parsedDate || $parsedDate->format("Y-m-d") !== $dateValue) {
                http_response_code(400);
                echo json_encode(["success" => false, "message" => "Invalid calendar date."]);
                exit;
            }
        }
    }

    unset($dateValue);

    if ($startDate !== null && $deadline !== null && $deadline < $startDate) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Deadline cannot be before the start date."]);
        exit;
    }

    // Update project
    $stmt = $pdo->prepare(
        "UPDATE projects
         SET name = ?, description = ?, start_date = ?,
             deadline = ?, status = ?
         WHERE id = ? AND user_id = ?"
    );

    $stmt->execute([
        $name,
        $description,
        $startDate,
        $deadline,
        $status,
        $id,
        $userId
    ]);


    $check = $pdo->prepare(
        "SELECT id FROM projects WHERE id = ? AND user_id = ?"
    );

    $check->execute([$id, $userId]);

    if (!$check->fetch()) {
        http_response_code(404);
        echo json_encode([
            "success" => false,
            "message" => "Project not found."
        ]);
        exit;
    }

    echo json_encode([
        "success" => true,
        "message" => "Project updated successfully."
    ]);

    exit;
}

// DELETE: Delete a project
if ($method === "DELETE") {

    $id = (int) ($_GET["id"] ?? 0);

    if ($id <= 0) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "Invalid project ID."
        ]);
        exit;
    }

    $stmt = $pdo->prepare(
        "DELETE FROM projects
         WHERE id = ? AND user_id = ?"
    );

    $stmt->execute([$id, $userId]);

    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode([
            "success" => false,
            "message" => "Project not found."
        ]);
        exit;
    }

    echo json_encode([
        "success" => true,
        "message" => "Project deleted successfully."
    ]);

    exit;
}

http_response_code(405);

echo json_encode([
    "success" => false,
    "message" => "Method not allowed."
]);
