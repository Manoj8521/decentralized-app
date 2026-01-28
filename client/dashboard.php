<?php
session_start();

/* BLOCK UNAUTHORIZED ACCESS */
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>
<h1>Welcome, <?php echo htmlspecialchars($_SESSION['user']['username']); ?></h1>
<a href="/discuss/server/index.php">logout</a>
