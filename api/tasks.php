<?php

require_once __DIR__ . "/../config/session.php";

header("Content-Type: application/json");

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../config/csrf.php";
// Handle unexpected API errors safely
set_exception_handler(function ($exception) {

    error_log("Tasks API error: " . $exception->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "An unexpected server error occurred. Please try again later."
    ]);

    exit;
});
// Ensure the user is logged in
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

// GET: Retrieve only the logged-in user's tasks
if ($method === "GET") {

    $stmt = $pdo->prepare(
        "SELECT id, title, description,
                due_date AS dueDate,
                priority, status
         FROM tasks
         WHERE user_id = ?
         ORDER BY created_at DESC"
    );

    $stmt->execute([$userId]);

    echo json_encode([
        "success" => true,
        "tasks" => $stmt->fetchAll()
    ]);

    exit;
}

// POST: Create a new task
if ($method === "POST" && ($_GET["action"] ?? "") !== "import") {

    $data = json_decode(file_get_contents("php://input"), true);

    if (!is_array($data)) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Invalid data."]);
        exit;
    }

        // Validate task title
    $title = $data["title"] ?? "";

    if (!is_string($title)) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Invalid task title."]);
        exit;
    }

    $title = trim($title);

    if ($title === "" || strlen($title) > 255) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Task title must be between 1 and 255 characters."]);
        exit;
    }

    // Validate description
    $description = $data["description"] ?? "";

    if (!is_string($description) || strlen($description) > 5000) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Description must be text and cannot exceed 5000 characters."]);
        exit;
    }

    $description = trim($description);

    // Validate priority
    $priority = $data["priority"] ?? "Medium";

    if (!in_array($priority, ["Low", "Medium", "High"], true)) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Invalid task priority."]);
        exit;
    }

    // Validate status
    $status = $data["status"] ?? "Pending";

    if (!in_array($status, ["Pending", "In Progress", "Completed"], true)) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Invalid task status."]);
        exit;
    }

    // Validate due date
    $dueDate = $data["dueDate"] ?? null;

    if ($dueDate === "") {
        $dueDate = null;
    }

    if ($dueDate !== null) {
        if (
            !is_string($dueDate) ||
            !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dueDate)
        ) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Invalid due date."]);
            exit;
        }

        $date = DateTime::createFromFormat("!Y-m-d", $dueDate);

        if (!$date || $date->format("Y-m-d") !== $dueDate) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Invalid calendar date."]);
            exit;
        }
    }

    $stmt = $pdo->prepare(
        "INSERT INTO tasks
         (user_id, title, description, due_date, priority, status)
         VALUES (?, ?, ?, ?, ?, ?)"
    );

    $stmt->execute([
        $userId,
        $title,
        $description,
        $dueDate,
        $priority,
        $status
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Task created successfully.",
        "id" => (int) $pdo->lastInsertId()
    ]);

    exit;
}


 // IMPORT: Save multiple tasks for the logged-in user
if ($method === "POST" && ($_GET["action"] ?? "") === "import") {

    $data = json_decode(file_get_contents("php://input"), true);

        if (
        !is_array($data) ||
        !isset($data["tasks"]) ||
        !is_array($data["tasks"]) ||
        count($data["tasks"]) === 0 ||
        count($data["tasks"]) > 500
    ) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "Import must contain between 1 and 500 tasks."
        ]);
        exit;
    }

    try {

        $pdo->beginTransaction();

        $insert = $pdo->prepare(
            "INSERT INTO tasks
             (user_id, title, description, due_date, priority, status)
             VALUES (?, ?, ?, ?, ?, ?)"
        );

        foreach ($data["tasks"] as $task) {

            if (!is_array($task)) {
                throw new Exception("Invalid task in import file.");
            }

            // Validate title
            $title = $task["title"] ?? "";

            if (!is_string($title)) {
                throw new Exception("Invalid task title.");
            }

            $title = trim($title);

            if ($title === "" || strlen($title) > 255) {
                throw new Exception("Task title must be between 1 and 255 characters.");
            }

            // Validate description
            $description = $task["description"] ?? "";

            if (!is_string($description) || strlen($description) > 5000) {
                throw new Exception("Invalid task description.");
            }

            $description = trim($description);

            // Validate priority
            $priority = $task["priority"] ?? "Medium";

            if (!in_array($priority, ["Low", "Medium", "High"], true)) {
                throw new Exception("Invalid task priority.");
            }

            // Validate status
            $status = $task["status"] ?? "Pending";

            if (!in_array($status, ["Pending", "In Progress", "Completed"], true)) {
                throw new Exception("Invalid task status.");
            }

            // Validate due date
            $dueDate = $task["dueDate"] ?? null;

            if ($dueDate === "") {
                $dueDate = null;
            }

            if ($dueDate !== null) {

                if (
                    !is_string($dueDate) ||
                    !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dueDate)
                ) {
                    throw new Exception("Invalid due date.");
                }

                $date = DateTime::createFromFormat("!Y-m-d", $dueDate);

                if (!$date || $date->format("Y-m-d") !== $dueDate) {
                    throw new Exception("Invalid calendar date.");
                }
            }

            $insert->execute([
                $userId,
                $title,
                $description,
                $dueDate,
                $priority,
                $status
            ]);
        }

        $pdo->commit();

        $pdo->commit();

        echo json_encode([
            "success" => true,
            "message" => "Tasks imported successfully."
        ]);

    } catch (Throwable $error) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => $error->getMessage()
        ]);
    }

    exit;
}

// PUT: Update an existing task
if ($method === "PUT") {

    $data = json_decode(file_get_contents("php://input"), true);

    if (!is_array($data)) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Invalid data."]);
        exit;
    }

	    // Validate task ID
    $id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);

    if ($id === false || $id === null || $id <= 0) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Invalid task ID."]);
        exit;
    }

    // Validate title
    $title = $data["title"] ?? "";

    if (!is_string($title)) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Invalid task title."]);
        exit;
    }

    $title = trim($title);

    if ($title === "" || strlen($title) > 255) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Task title must be between 1 and 255 characters."]);
        exit;
    }

    // Validate description
    $description = $data["description"] ?? "";

    if (!is_string($description) || strlen($description) > 5000) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Invalid task description."]);
        exit;
    }

    $description = trim($description);

    // Validate priority
    $priority = $data["priority"] ?? "Medium";

    if (!in_array($priority, ["Low", "Medium", "High"], true)) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Invalid task priority."]);
        exit;
    }

    // Validate status
    $status = $data["status"] ?? "Pending";

    if (!in_array($status, ["Pending", "In Progress", "Completed"], true)) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Invalid task status."]);
        exit;
    }

    // Validate due date
    $dueDate = $data["dueDate"] ?? null;

    if ($dueDate === "") {
        $dueDate = null;
    }

    if ($dueDate !== null) {
        if (
            !is_string($dueDate) ||
            !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dueDate)
        ) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Invalid due date."]);
            exit;
        }

        $date = DateTime::createFromFormat("!Y-m-d", $dueDate);

        if (!$date || $date->format("Y-m-d") !== $dueDate) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Invalid calendar date."]);
            exit;
        }
    }

    $stmt = $pdo->prepare(
        "UPDATE tasks
         SET title = ?, description = ?, due_date = ?,
             priority = ?, status = ?
         WHERE id = ? AND user_id = ?"
    );

    $stmt->execute([
        $title,
        $description,
        $dueDate,
        $priority,
        $status,
        $id,
        $userId
    ]);

    $check = $pdo->prepare(
        "SELECT id FROM tasks WHERE id = ? AND user_id = ?"
    );
    $check->execute([$id, $userId]);

    if (!$check->fetch()) {
        http_response_code(404);
        echo json_encode(["success" => false, "message" => "Task not found."]);
        exit;
    }

    echo json_encode(["success" => true, "message" => "Task updated successfully."]);
    exit;
}

// DELETE: Delete a task belonging to the logged-in user
if ($method === "DELETE") {

    $id = (int) ($_GET["id"] ?? 0);

    if ($id <= 0) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Invalid task ID."]);
        exit;
    }

    $stmt = $pdo->prepare(
        "DELETE FROM tasks WHERE id = ? AND user_id = ?"
    );

    $stmt->execute([$id, $userId]);

    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(["success" => false, "message" => "Task not found."]);
        exit;
    }

    echo json_encode(["success" => true, "message" => "Task deleted successfully."]);
    exit;
}

http_response_code(405);

echo json_encode([
    "success" => false,
    "message" => "Method not allowed."
]);
