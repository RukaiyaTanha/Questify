<?php
// expects session already started
$username = $_SESSION['username'] ?? 'User';
?>
<header class="topbar">
    <div class="topbar-right">
        <span class="user-name">
            <?php echo htmlspecialchars($username); ?>
        </span>

        <a href="profile.php" class="topbar-btn">Profile</a>
        <a href="logout.php" class="topbar-btn logout">Logout</a>
    </div>
</header>
