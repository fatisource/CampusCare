
<?php

session_start();
require_once "config/database.php";

// Admin access only
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit;
}

// Overall complaint statistics
$total = $conn->query(
    "SELECT COUNT(*) AS total FROM complaints"
)->fetch_assoc()["total"];

$pending = $conn->query(
    "SELECT COUNT(*) AS total FROM complaints
     WHERE status = 'Pending'"
)->fetch_assoc()["total"];

$progress = $conn->query(
    "SELECT COUNT(*) AS total FROM complaints
     WHERE status = 'In Progress'"
)->fetch_assoc()["total"];

$resolved = $conn->query(
    "SELECT COUNT(*) AS total FROM complaints
     WHERE status = 'Resolved'"
)->fetch_assoc()["total"];

// Category-wise complaint summary
$categoryReport = $conn->query(
    "SELECT cat.category_name,
            COUNT(c.id) AS complaint_count
     FROM categories cat
     LEFT JOIN complaints c
     ON cat.id = c.category_id
     GROUP BY cat.id, cat.category_name
     ORDER BY complaint_count DESC"
);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>CampusCare - Complaint Reports</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="app-body">
<div class="admin-layout">
    <aside class="sidebar">
        <div class="sidebar-brand"><h2>CampusCare</h2><p>ADMIN PANEL</p></div>
        <nav class="sidebar-nav" aria-label="Administrator navigation">
            <a href="admin.php">Dashboard</a>
            <a href="report.php" class="active">Reports</a>
        </nav>
        <div class="sidebar-bottom"><p>Campus Management System</p><a href="logout.php" class="logout-link">Log out</a></div>
    </aside>
    <main class="admin-main">
        <header class="admin-header">
            <div>
                <p class="eyebrow">CAMPUSCARE / ANALYTICS</p>
                <h1>Complaint reports</h1>
                <p class="page-subtitle">A summary of reported issues and their current status.</p>
            </div>
            <div class="admin-profile">
                <div class="profile-avatar"><?php echo htmlspecialchars(strtoupper(substr($_SESSION["name"], 0, 1)), ENT_QUOTES, "UTF-8"); ?></div>
                <div><strong><?php echo htmlspecialchars($_SESSION["name"], ENT_QUOTES, "UTF-8"); ?></strong><span>Administrator</span></div>
            </div>
        </header>
        <section class="stats-grid">
            <article class="stat-card"><span class="stat-label">Total complaints</span><h2><?php echo (int)$total; ?></h2><p>All submitted requests</p></article>
            <article class="stat-card pending-card"><span class="stat-label">Pending</span><h2><?php echo (int)$pending; ?></h2><p>Awaiting attention</p></article>
            <article class="stat-card progress-card"><span class="stat-label">In progress</span><h2><?php echo (int)$progress; ?></h2><p>Currently being handled</p></article>
            <article class="stat-card resolved-card"><span class="stat-label">Resolved</span><h2><?php echo (int)$resolved; ?></h2><p>Successfully completed</p></article>
        </section>
        <section class="content-card">
            <div class="section-heading">
                <div><h2>Category breakdown</h2><p>Complaint count by campus service area.</p></div>
                <button class="no-print" type="button" onclick="window.print()">Print report</button>
            </div>
            <div class="table-wrapper">
                <table class="complaints-table">
                    <thead><tr><th>Complaint category</th><th>Total complaints</th></tr></thead>
                    <tbody>
                    <?php while ($row = $categoryReport->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row["category_name"], ENT_QUOTES, "UTF-8"); ?></td>
                            <td><?php echo (int)$row["complaint_count"]; ?></td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>
        <footer class="admin-footer">CampusCare © 2026 — Campus Complaint Management System</footer>
    </main>
</div>
</body>
</html>
