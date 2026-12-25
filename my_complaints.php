
<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "student") {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare(
    "SELECT c.id, c.title, c.description,
            c.status, c.created_at,
            cat.category_name
     FROM complaints c
     INNER JOIN categories cat
        ON c.category_id = cat.id
     WHERE c.user_id = ?
     ORDER BY c.created_at DESC"
);

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>CampusCare - My Complaints</title>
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
            <a href="submit_complaint.php">Submit a complaint</a>
            <a href="my_complaints.php" class="active">My complaints</a>
        </nav>
        <div class="sidebar-bottom"><p>Campus Management System</p><a href="logout.php" class="logout-link">Log out</a></div>
    </aside>
    <main class="admin-main">
        <header class="admin-header">
            <div>
                <p class="eyebrow">CAMPUSCARE / REQUEST HISTORY</p>
                <h1>My complaints</h1>
                <p class="page-subtitle">Welcome, <?php echo htmlspecialchars($_SESSION["name"], ENT_QUOTES, "UTF-8"); ?>. Track your submitted requests here.</p>
            </div>
            <a class="button no-print" href="submit_complaint.php">New complaint</a>
        </header>
        <section class="content-card">
            <div class="section-heading">
                <div><h2>Your requests</h2><p>Status updates from the campus team appear here.</p></div>
                <span class="record-count"><?php echo (int)$result->num_rows; ?> Records</span>
            </div>
            <?php if ($result->num_rows > 0) { ?>
                <div class="table-wrapper">
                    <table class="complaints-table">
                        <thead>
                            <tr>
                                <th>ID</th><th>Title</th><th>Category</th><th>Description</th><th>Status</th><th>Date submitted</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while ($row = $result->fetch_assoc()) { ?>
                            <tr>
                                <td>#<?php echo (int)$row["id"]; ?></td>
                                <td><strong><?php echo htmlspecialchars($row["title"], ENT_QUOTES, "UTF-8"); ?></strong></td>
                                <td><?php echo htmlspecialchars($row["category_name"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo htmlspecialchars($row["description"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><span class="status-badge status-<?php echo strtolower(str_replace(" ", "-", $row["status"])); ?>"><?php echo htmlspecialchars($row["status"], ENT_QUOTES, "UTF-8"); ?></span></td>
                                <td><?php echo htmlspecialchars($row["created_at"], ENT_QUOTES, "UTF-8"); ?></td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } else { ?>
                <div class="empty-state">You have not submitted any complaints yet. <a href="submit_complaint.php">Submit your first complaint</a>.</div>
            <?php } ?>
        </section>
        <footer class="admin-footer">CampusCare © 2026 — Campus Complaint Management System</footer>
    </main>
</div>
</body>
</html>

<?php
$stmt->close();
?>
