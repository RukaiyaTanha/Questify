<?php
session_start();
require 'config.php';

// Redirect if not logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}
$currentPage = 'leaderboard';
// Get filter/search values
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$difficulty = isset($_GET['difficulty']) ? $_GET['difficulty'] : '';

// Build SQL dynamically
$sql = "SELECT u.username, SUM(qa.score) as total_score, COUNT(qa.attempt_id) as quests_completed
        FROM quest_attempts qa
        JOIN quests q ON qa.quest_id = q.quest_id
        JOIN users u ON qa.user_id = u.user_id
        WHERE 1 ";

$params = [];
$types = "";

// Filter by username
if($search !== ''){
    $sql .= " AND u.username LIKE ? ";
    $params[] = "%$search%";
    $types .= "s";
}

// Filter by quest difficulty
if($difficulty !== ''){
    $sql .= " AND q.difficulty = ? ";
    $params[] = $difficulty;
    $types .= "s";
}

$sql .= " GROUP BY qa.user_id ORDER BY total_score DESC, quests_completed DESC";

$stmt = $conn->prepare($sql);

// Bind parameters if any
if(count($params) > 0){
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
$leaderboard = [];
while($row = $result->fetch_assoc()){
    $leaderboard[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Leaderboard - Quest Manager</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/leaderboard.css">
    <script src="assets/js/leaderboard.js" defer></script>
     <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg'><text y='32' font-size='32'>🏆</text></svg>">
</head>
<body>
<div class="dashboard-container">
    <!-- Sidebar -->
    <?php include 'sidebar.php'; ?>
    <div class="content-wrapper">
            <?php include 'topbar.php'; ?>

    <!-- Main content -->
    <main class="main-content">
        <h1>Leaderboard</h1>

        <form method="GET" class="filter-form">
            <input type="text" name="search" placeholder="Search username" value="<?php echo htmlspecialchars($search); ?>">
            <select name="difficulty">
                <option value="">All Difficulties</option>
                <option value="Easy" <?php if($difficulty=="Easy") echo "selected"; ?>>Easy</option>
                <option value="Medium" <?php if($difficulty=="Medium") echo "selected"; ?>>Medium</option>
                <option value="Hard" <?php if($difficulty=="Hard") echo "selected"; ?>>Hard</option>
            </select>
            <button type="submit">Filter</button>
            <a href="leaderboard.php" class="reset">Reset</a>
        </form>

        <?php if(empty($leaderboard)): ?>
            <p>No attempts found.</p>
        <?php else: ?>
            <table class="leaderboard-table">
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Username</th>
                        <th>Total Points</th>
                        <th>Quests Completed</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $rank = 1; foreach($leaderboard as $user): ?>
                        <tr>
                            <td><?php echo $rank++; ?></td>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td><?php echo $user['total_score']; ?></td>
                            <td><?php echo $user['quests_completed']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

    </main>
</div>
</div>
</body>
</html>


    <?php if(empty($leaderboard)): ?>
        <p>No attempts found.</p>
    <?php else: ?>
        <table class="leaderboard-table">
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>Username</th>
                    <th>Total Points</th>
                    <th>Quests Completed</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $rank = 1;
                foreach($leaderboard as $user): ?>
                    <tr>
                        <td><?php echo $rank++; ?></td>
                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                        <td><?php echo $user['total_score']; ?></td>
                        <td><?php echo $user['quests_completed']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <a class="back-link" href="dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>
