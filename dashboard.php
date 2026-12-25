
<?php

session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "student") {
    header("Location: login.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>CampusCare - Student Dashboard</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="app-body">
<div class="admin-layout">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <h2>CampusCare</h2>
            <p>STUDENT PORTAL</p>
        </div>
        <nav class="sidebar-nav" aria-label="Student navigation">
            <a href="dashboard.php" class="active">Overview</a>
            <a href="submit_complaint.php">Submit a complaint</a>
            <a href="my_complaints.php">My complaints</a>
        </nav>
        <div class="sidebar-bottom">
            <p>Campus Management System</p>
            <a href="logout.php" class="logout-link">Log out</a>
        </div>
    </aside>
    <main class="admin-main">
        <header class="admin-header">
            <div>
                <p class="eyebrow">CAMPUSCARE / STUDENT PORTAL</p>
                <h1>Your dashboard</h1>
                <p class="page-subtitle">Welcome back, <?php echo htmlspecialchars($_SESSION["name"], ENT_QUOTES, "UTF-8"); ?>. How can we help?</p>
            </div>
            <div class="admin-profile">
                <div class="profile-avatar"><?php echo htmlspecialchars(strtoupper(substr($_SESSION["name"], 0, 1)), ENT_QUOTES, "UTF-8"); ?></div>
                <div><strong><?php echo htmlspecialchars($_SESSION["name"], ENT_QUOTES, "UTF-8"); ?></strong><span>Student account</span></div>
            </div>
        </header>
        <section class="section-heading">
            <div>
                <h2>Manage your campus requests</h2>
                <p>Submit an issue or check on a request you've already made.</p>
            </div>
        </section>
        <div class="stats-grid">
            <article class="stat-card action-card">
                <span class="stat-label">Need to report an issue?</span>
                <h2>Submit a complaint</h2>
                <p>Tell campus staff what needs attention.</p>
                <p class="button-row dashboard-actions"><a class="button" href="submit_complaint.php">Start a report</a></p>
            </article>
            <article class="stat-card progress-card action-card">
                <span class="stat-label">Already submitted?</span>
                <h2>Track progress</h2>
                <p>Review details and see the latest status.</p>
                <p class="button-row dashboard-actions"><a class="button button-secondary" href="my_complaints.php">View my complaints</a></p>
            </article>
        </div>
        <footer class="admin-footer">CampusCare © 2026 — Campus Complaint Management System</footer>
    </main>
</div>
</body>
</html>
