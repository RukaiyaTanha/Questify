<?php
session_start();
require 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$currentPage = 'review_attempts';
$user_id = $_SESSION['user_id'];

// Handle approve/reject actions
if(isset($_GET['action'], $_GET['attempt_id'])){
    $attempt_id = intval($_GET['attempt_id']);
    $action = $_GET['action'];

    // Get attempt info and ensure current user is the creator
    $stmt = $conn->prepare("
        SELECT qa.quest_id 
        FROM quest_attempts qa
        JOIN quests q ON qa.quest_id = q.quest_id
        WHERE qa.attempt_id=? AND q.creator_id=?
    ");
    $stmt->bind_param("ii", $attempt_id, $user_id);
    $stmt->execute();
    $res = $stmt->get_result();

    if($res->num_rows > 0){
        $score = 0;
        $status = '';
        if($action=='approve'){
            $score = 10; // or dynamic score based on difficulty
            $status = 'approved';
        } elseif($action=='reject'){
            $score = 0;
            $status = 'rejected';
        }
        $upd = $conn->prepare("UPDATE quest_attempts SET status=?, score=? WHERE attempt_id=?");
        $upd->bind_param("sii", $status, $score, $attempt_id);
        $upd->execute();
    }
}

// Fetch all attempts on quests created by this user
$sql = "
    SELECT qa.*, q.title AS quest_title, u.username 
    FROM quest_attempts qa
    JOIN quests q ON qa.quest_id = q.quest_id
    JOIN users u ON qa.user_id = u.user_id
    WHERE q.creator_id=?
    ORDER BY qa.attempted_at DESC
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$attempts = [];
while($row = $result->fetch_assoc()){
    $attempts[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Review Attempts - Quest Manager</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg'><text y='32' font-size='32'>🔍</text></svg>">
    <style>
        .attempt-table { width:100%; border-collapse: collapse; margin-top:20px; }
        .attempt-table th, .attempt-table td { border:1px solid #ccc; padding:8px; text-align:left; }
        .attempt-table th { background:#f0f0f0; }
        .btn-action { padding:5px 10px; margin-right:5px; text-decoration:none; border-radius:5px; color:#fff; }
        .approve { background:green; }
        .reject { background:red; }
        .status-approved { color:green; font-weight:bold; }
        .status-rejected { color:red; font-weight:bold; }
        .status-pending { color:orange; font-weight:bold; }
    </style>
</head>
<body>
<div class="dashboard-container">
    <?php include 'sidebar.php'; ?>
    <div class="content-wrapper">
        <?php include 'topbar.php'; ?>
        <main class="main-content">
            <h1>Review Attempts</h1>
            <?php if(empty($attempts)) echo "<p>No attempts yet on your quests.</p>"; ?>
            <?php if(!empty($attempts)): ?>
                <table class="attempt-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Quest</th>
                            <th>Answer</th>
                            <th>Score</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($attempts as $a): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($a['username']); ?></td>
                            <td><?php echo htmlspecialchars($a['quest_title']); ?></td>
                            <td><?php echo nl2br(htmlspecialchars($a['answer'])); ?></td>
                            <td><?php echo $a['score']; ?></td>
                            <td class="status-<?php echo $a['status']; ?>"><?php echo ucfirst($a['status']); ?></td>
                            <td>
                                <?php if($a['status']=='pending'): ?>
                                    <a href="?attempt_id=<?php echo $a['attempt_id']; ?>&action=approve" class="btn-action approve">Approve</a>
                                    <a href="?attempt_id=<?php echo $a['attempt_id']; ?>&action=reject" class="btn-action reject">Reject</a>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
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
