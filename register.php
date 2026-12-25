
<?php
require_once "config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if ($name === "" || $email === "" || $password === "") {
        $message = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } elseif (strlen($password) < 6) {
        $message = "Password must contain at least 6 characters.";
    } else {

        $check = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $message = "This email is already registered.";
        } else {

            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $role = "student";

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
                $message = "Registration successful! You can now login.";
            } else {
                $message = "Registration failed. Please try again.";
            }

            $stmt->close();
        }

        $check->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CampusCare - Student Registration</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<main class="auth-page">
    <div class="auth-layout">
        <section class="auth-intro">
            <a class="landing-brand" href="index.php">CampusCare</a>
            <div>
                <h1>Your campus. Your voice.</h1>
                <p>Create an account to submit maintenance issues and follow each update.</p>
            </div>
            <span class="auth-note">Campus Complaint and Maintenance Management</span>
        </section>
        <section class="auth-form-panel">
            <h2>Create your account</h2>
            <p>Register as a student to get started.</p>
            <p class="alert" role="status"><?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?></p>
            <form method="POST" action="register.php">
                <div class="field">
                    <label for="name">Full name</label>
                    <input id="name" type="text" name="name" maxlength="100" autocomplete="name" required>
                </div>
                <div class="field">
                    <label for="email">Email address</label>
                    <input id="email" type="email" name="email" maxlength="100" autocomplete="email" required>
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" minlength="6" autocomplete="new-password" required>
                    <span class="form-hint">Use at least 6 characters.</span>
                </div>
                <button type="submit">Create account</button>
            </form>
            <p class="auth-footer">Already registered? <a href="login.php">Log in</a></p>
        </section>
    </div>
</main>
</body>
</html>
