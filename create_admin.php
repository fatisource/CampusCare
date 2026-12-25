
<?php
if (PHP_SAPI !== "cli") {
    http_response_code(404);
    exit("Administrator setup is available only from the command line.");
}

require_once "config/database.php";

$name = getenv("CAMPUSCARE_ADMIN_NAME");
$email = getenv("CAMPUSCARE_ADMIN_EMAIL");
$password = getenv("CAMPUSCARE_ADMIN_PASSWORD");

if ($name === false || trim($name) === "") {
    $name = "CampusCare Administrator";
}

if (
    $email === false
    || !filter_var(trim($email), FILTER_VALIDATE_EMAIL)
    || $password === false
    || strlen($password) < 12
) {
    fwrite(STDERR, "Set CAMPUSCARE_ADMIN_EMAIL and a CAMPUSCARE_ADMIN_PASSWORD of at least 12 characters before setup.\n");
    exit(1);
}

$email = trim($email);
$role = "admin";

$check = $conn->prepare(
    "SELECT id FROM users WHERE email = ?"
);
$check->bind_param("s", $email);
$check->execute();

if ($check->get_result()->num_rows > 0) {
    die("Administrator account already exists.");
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare(
    "INSERT INTO users (name, email, password, role)
     VALUES (?, ?, ?, ?)"
);

$stmt->bind_param(
    "ssss",
    $name,
    $email,
    $hashedPassword,
    $role
);

if ($stmt->execute()) {
    echo "Administrator account created successfully!";
} else {
    echo "Error creating administrator account.";
}

$stmt->close();
$check->close();
$conn->close();
?>
