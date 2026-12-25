
<?php
session_start();
require_once "config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare(
        "SELECT id, name, email, password, role
         FROM users WHERE email = ?"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["name"] = $user["name"];
            $_SESSION["email"] = $user["email"];
            $_SESSION["role"] = $user["role"];

            if ($user["role"] === "admin") {
                header("Location: admin.php");
                exit;
            } else {
                header("Location: dashboard.php");
                exit;
            }

        } else {
            $message = "Incorrect email or password.";
        }

    } else {
        $message = "Incorrect email or password.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CampusCare - Login</title>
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
                <h1>Welcome back.</h1>
                <p>Your campus requests and updates are all in one place.</p>
            </div>
            <span class="auth-note">Campus Complaint and Maintenance Management</span>
        </section>
        <section class="auth-form-panel">
            <h2>Log in to your account</h2>
            <p>Enter your registered email and password.</p>
            <p class="alert" role="alert"><?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?></p>
            <form method="POST" action="login.php">
                <div class="field">
                    <label for="email">Email address</label>
                    <input id="email" type="email" name="email" autocomplete="username" required>
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" autocomplete="current-password" required>
                </div>
                <button type="submit">Log in</button>
            </form>
            <p class="auth-footer">New to CampusCare? <a href="register.php">Create an account</a></p>
        </section>
    </div>
</main>
</body>
</html>
