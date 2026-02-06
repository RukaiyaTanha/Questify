<?php
session_start();
require 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$currentPage = 'my_quests';
$user_id = $_SESSION['user_id'];

/* Created quests */
$createdQuests = [];
$stmt = $conn->prepare(
    "SELECT * FROM quests WHERE creator_id=? ORDER BY created_at DESC"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
while($row = $res->fetch_assoc()){
    $createdQuests[] = $row;
}

/* Attempted quests */
$attemptedQuests = [];
$stmt2 = $conn->prepare(
    "SELECT qa.score, qa.attempted_at, q.title, q.difficulty
     FROM quest_attempts qa
     JOIN quests q ON qa.quest_id = q.quest_id
     WHERE qa.user_id=?
     ORDER BY qa.attempted_at DESC"
);
$stmt2->bind_param("i", $user_id);
$stmt2->execute();
$res2 = $stmt2->get_result();
while($row = $res2->fetch_assoc()){
    $attemptedQuests[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Quests - Quest Manager</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/my_quests.css">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg'><text y='32' font-size='32'>📜</text></svg>">
</head>
<body>

<div class="dashboard-container">
    <?php include 'sidebar.php'; ?>
    <div class="content-wrapper">
            <?php include 'topbar.php'; ?>

    <main class="main-content">
        <h1>My Quests</h1>

        <!-- Created quests -->
        <section class="section">
            <h2>Quests You Created</h2>

            <?php if(empty($createdQuests)): ?>
                <p class="empty">You haven’t created any quests yet.</p>
            <?php else: ?>
                <div class="card-grid">
                    <?php foreach($createdQuests as $q): ?>
                        <div class="card">
    <h3><?php echo htmlspecialchars($q['title']); ?></h3>

    <p>
        <?php echo htmlspecialchars(substr($q['description'],0,90)); ?>...
    </p>

    <span class="badge">
        <?php echo htmlspecialchars($q['difficulty']); ?>
    </span>

    <div class="card-actions">
        <a href="edit_quest.php?id=<?php echo $q['quest_id']; ?>" class="btn edit">
            Edit
        </a>

        <form method="POST" action="delete_quest.php" onsubmit="return confirm('Delete this quest?');">
            <input type="hidden" name="quest_id" value="<?php echo $q['quest_id']; ?>">
            <button type="submit" class="btn delete">Delete</button>
        </form>
    </div>
    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <!-- Attempted quests -->
        <section class="section">
            <h2>Quests You Attempted</h2>

            <?php if(empty($attemptedQuests)): ?>
                <p class="empty">No quests attempted yet.</p>
            <?php else: ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Quest</th>
                            <th>Difficulty</th>
                            <th>Score</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($attemptedQuests as $a): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($a['title']); ?></td>
                                <td><?php echo htmlspecialchars($a['difficulty']); ?></td>
                                <td><?php echo $a['score']; ?></td>
                                <td><?php echo date("d M Y", strtotime($a['attempted_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>

    </main>
  </div>
</div>
</body>
</html>
