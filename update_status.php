
<?php

session_start();
require_once "config/database.php";

// Only administrators can update complaint status
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: admin.php");
    exit;
}

if (
    !isset($_SESSION["csrf_token"], $_POST["csrf_token"])
    || !hash_equals($_SESSION["csrf_token"], (string) $_POST["csrf_token"])
) {
    http_response_code(403);
    exit("Invalid or expired form submission.");
}

$complaint_id = filter_input(
    INPUT_POST,
    "complaint_id",
    FILTER_VALIDATE_INT
);

$status = $_POST["status"] ?? "";

$allowed_statuses = [
    "Pending",
    "In Progress",
    "Resolved"
];

if (!$complaint_id || !in_array($status, $allowed_statuses, true)) {
    die("Invalid complaint ID or status.");
}

$stmt = $conn->prepare(
    "UPDATE complaints SET status = ? WHERE id = ?"
);

$stmt->bind_param("si", $status, $complaint_id);

if ($stmt->execute() && $stmt->affected_rows >= 0) {
    $stmt->close();
    header("Location: admin.php");
    exit;
}

$stmt->close();
die("Unable to update complaint status.");

?>
