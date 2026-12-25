
<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$totalQuery = $conn->query("SELECT COUNT(*) AS total FROM complaints");
$total = $totalQuery->fetch_assoc()['total'];

$pendingQuery = $conn->query("SELECT COUNT(*) AS total FROM complaints WHERE status='Pending'");
$pending = $pendingQuery->fetch_assoc()['total'];

$progressQuery = $conn->query("SELECT COUNT(*) AS total FROM complaints WHERE status='In Progress'");
$progress = $progressQuery->fetch_assoc()['total'];

$resolvedQuery = $conn->query("SELECT COUNT(*) AS total FROM complaints WHERE status='Resolved'");
$resolved = $resolvedQuery->fetch_assoc()['total'];

$sql = "SELECT complaints.*, users.name, categories.category_name
        FROM complaints
        JOIN users ON complaints.user_id = users.id
        JOIN categories ON complaints.category_id = categories.id
        ORDER BY complaints.created_at DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusCare | Admin Dashboard</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="admin-body">

<div class="admin-layout">

    <aside class="sidebar">
        <div class="sidebar-brand">
            <h2>CampusCare</h2>
            <p>ADMIN PANEL</p>
        </div>

        <nav class="sidebar-nav">
            <a href="admin.php" class="active">Dashboard</a>
            <a href="report.php">Reports</a>
        </nav>

        <div class="sidebar-bottom">
            <p>Campus Management System</p>
            <a href="logout.php" class="logout-link">Logout</a>
        </div>
    </aside>

    <main class="admin-main">

        <header class="admin-header">
            <div>
                <p class="eyebrow">CAMPUSCARE / OVERVIEW</p>
                <h1>Admin Dashboard</h1>
                <p class="page-subtitle">Manage and monitor campus complaints.</p>
            </div>

            <div class="admin-profile">
                <div class="profile-avatar">A</div>
                <div>
                    <strong>Administrator</strong>
                    <span>System Admin</span>
                </div>
            </div>
        </header>

        <section class="stats-grid">

            <div class="stat-card">
                <span class="stat-label">Total Complaints</span>
                <h2><?php echo $total; ?></h2>
                <p>All submitted complaints</p>
            </div>

            <div class="stat-card pending-card">
                <span class="stat-label">Pending</span>
                <h2><?php echo $pending; ?></h2>
                <p>Awaiting attention</p>
            </div>

            <div class="stat-card progress-card">
                <span class="stat-label">In Progress</span>
                <h2><?php echo $progress; ?></h2>
                <p>Currently being handled</p>
            </div>

            <div class="stat-card resolved-card">
                <span class="stat-label">Resolved</span>
                <h2><?php echo $resolved; ?></h2>
                <p>Successfully completed</p>
            </div>

        </section>

        <section class="complaints-section">

            <div class="section-heading">
                <div>
                    <h2>All Complaints</h2>
                    <p>Review complaints and update their status.</p>
                </div>
                <span class="record-count"><?php echo $total; ?> Records</span>
            </div>

            <div class="table-wrapper">
                <table class="complaints-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student</th>
                            <th>Category</th>
                            <th>Complaint</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Update</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>

                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo (int)$row['id']; ?></td>

                                <td>
                                    <?php echo htmlspecialchars($row['name']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['category_name']); ?>
                                </td>

                                <td>
                                    <strong><?php echo htmlspecialchars($row['title']); ?></strong>
                                    <small class="complaint-description">
                                        <?php echo htmlspecialchars($row['description']); ?>
                                    </small>
                                </td>

                                <td>
                                    <?php echo date('d M Y', strtotime($row['created_at'])); ?>
                                </td>

                                <td>
                                    <span class="status-badge status-<?php echo strtolower(str_replace(' ', '-', $row['status'])); ?>">
                                        <?php echo htmlspecialchars($row['status']); ?>
                                    </span>
                                </td>

                                <td>
                                    <form action="update_status.php" method="POST" class="status-form">
                                        <input type="hidden" name="complaint_id"
                                               value="<?php echo (int)$row['id']; ?>">
                                        <input type="hidden" name="csrf_token"
                                               value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">

                                        <select name="status" required>
                                            <option value="Pending" <?php if ($row['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                                            <option value="In Progress" <?php if ($row['status'] == 'In Progress') echo 'selected'; ?>>In Progress</option>
                                            <option value="Resolved" <?php if ($row['status'] == 'Resolved') echo 'selected'; ?>>Resolved</option>
                                        </select>

                                        <button type="submit">Save</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="empty-state">
                                No complaints have been submitted yet.
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </section>

        <footer class="admin-footer">
            CampusCare © 2026 — Campus Complaint Management System
        </footer>

    </main>
</div>

</body>
</html>
