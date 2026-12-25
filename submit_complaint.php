
<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "student") {
    header("Location: login.php");
    exit;
}

$message = "";

$categories = $conn->query(
    "SELECT id, category_name FROM categories ORDER BY category_name"
);

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $user_id = $_SESSION["user_id"];
    $category_id = (int) $_POST["category_id"];
    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);

    if ($category_id <= 0 || $title === "" || $description === "") {
        $message = "All fields are required.";
    } else {

        $check = $conn->prepare(
            "SELECT id FROM categories WHERE id = ?"
        );
        $check->bind_param("i", $category_id);
        $check->execute();
        $validCategory = $check->get_result()->num_rows > 0;
        $check->close();

        if (!$validCategory) {
            $message = "Please select a valid category.";
        } else {

            $stmt = $conn->prepare(
                "INSERT INTO complaints
                (user_id, category_id, title, description)
                VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "iiss",
                $user_id,
                $category_id,
                $title,
                $description
            );

            if ($stmt->execute()) {
                $message = "Complaint submitted successfully!";
            } else {
                $message = "Something went wrong. Please try again.";
            }

            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>CampusCare - Submit Complaint</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="app-body">
<div class="admin-layout">
    <aside class="sidebar">
        <div class="sidebar-brand"><h2>CampusCare</h2><p>STUDENT PORTAL</p></div>
        <nav class="sidebar-nav" aria-label="Student navigation">
            <a href="dashboard.php">Overview</a>
            <a href="submit_complaint.php" class="active">Submit a complaint</a>
            <a href="my_complaints.php">My complaints</a>
        </nav>
        <div class="sidebar-bottom"><p>Campus Management System</p><a href="logout.php" class="logout-link">Log out</a></div>
    </aside>
    <main class="admin-main">
        <header class="admin-header">
            <div>
                <p class="eyebrow">CAMPUSCARE / NEW REQUEST</p>
                <h1>Submit a complaint</h1>
                <p class="page-subtitle">Share the details so the right campus team can help.</p>
            </div>
        </header>
        <section class="content-card form-card">
            <div class="section-heading">
                <div><h2>Complaint details</h2><p>Fields marked below are required.</p></div>
            </div>
            <p class="alert" role="status"><?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?></p>
            <form method="POST" action="submit_complaint.php">
                <div class="field">
                    <label for="category_id">Complaint category</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Select a category</option>
                        <?php while ($category = $categories->fetch_assoc()) { ?>
                            <option value="<?php echo (int)$category['id']; ?>"><?php echo htmlspecialchars($category['category_name'], ENT_QUOTES, "UTF-8"); ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="field">
                    <label for="title">Complaint title</label>
                    <input id="title" type="text" name="title" maxlength="150" placeholder="Briefly describe the issue" required>
                </div>
                <div class="field">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="6" placeholder="Include the location and any details that may help." required></textarea>
                </div>
                <div class="button-row">
                    <button type="submit">Submit complaint</button>
                    <a class="button button-secondary" href="dashboard.php">Cancel</a>
                </div>
            </form>
        </section>
        <footer class="admin-footer">CampusCare © 2026 — Campus Complaint Management System</footer>
    </main>
</div>
</body>
</html>
