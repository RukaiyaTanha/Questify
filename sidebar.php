<!-- sidebar.php -->
<?php
// make sure session is started and $conn is available
// session_start(); // if not already started in your main file
// require 'config.php'; // if not already included

$user_id = $_SESSION['user_id'];

// count unread notifications
$stmt = $conn->prepare("
    SELECT COUNT(*) AS unread_count
    FROM notifications
    WHERE user_id = ? AND is_read = 0
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$unread_count = $data['unread_count'];
?>
<!-- sidebar.php -->
<aside class="sidebar">
    <div class="brand"><h2>Questify</h2></div>
    
    <ul class="sidebar-menu">
        <li><a href="dashboard.php" class="<?php if($currentPage=='dashboard') echo 'active'; ?>">Dashboard</a></li>
        <li><a href="my_quests.php" class="<?php if($currentPage=='my_quests') echo 'active'; ?>">My Quests</a></li>
        <li><a href="review_attempts.php" class="<?php if($currentPage=='review_attempts') echo 'active'; ?>">Review Attempts</a></li>
        <li><a href="create_quest.php" class="<?php if($currentPage=='create') echo 'active'; ?>">Create Quest</a></li>
        <li><a href="leaderboard.php" class="<?php if($currentPage=='leaderboard') echo 'active'; ?>">Leaderboard</a></li>
        <li>
            <a href="notifications.php" class="<?php if($currentPage=='notifications') echo 'active'; ?>">
                Notifications
                <?php if($unread_count > 0): ?>
                    <span class="badge"><?php echo $unread_count; ?></span>
                <?php endif; ?>
            </a>
        </li>
    </ul>
</aside>