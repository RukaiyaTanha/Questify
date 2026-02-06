<?php
session_start();
require 'config.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");

$user_id = $_SESSION['user_id'];
$currentPage = 'notifications';

// Fetch notifications
$stmt = $conn->prepare("
    SELECT n.*, u.username as sender_name, q.title as quest_title
    FROM notifications n
    JOIN users u ON n.sender_id = u.user_id
    LEFT JOIN quests q ON n.quest_id = q.quest_id
    WHERE n.user_id=?
    ORDER BY n.created_at DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
$notifications = $res->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Notifications - Quest Manager</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/notifications.css">
</head>
<body>
<div class="dashboard-container">
    <?php include 'sidebar.php'; ?>
    <div class="content-wrapper">
        <?php include 'topbar.php'; ?>
        <main class="main-content">
            <h1>Notifications</h1>
            <?php if(empty($notifications)): ?>
                <p>No notifications yet.</p>
            <?php else: ?>
                <ul class="notifications-list">
    <?php foreach($notifications as $n): ?>
        <li class="<?php echo $n['is_read'] ? '' : 'unread'; ?>">
            <span><?php echo htmlspecialchars($n['message']); ?></span>
            <small><?php echo date("d M Y, H:i", strtotime($n['created_at'])); ?></small>
            
            <!-- Add this link -->
            <?php if(!$n['is_read']): ?>
                <a href="mark_read.php?id=<?php echo $n['notification_id']; ?>">Mark as Read</a>
            <?php endif; ?>
        </li>
    <?php endforeach; ?>
</ul>

            <?php endif; ?>
        </main>
    </div>
</div>
</body>
</html>
