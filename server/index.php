<!DOCTYPE html>
<html lang="en">
<head>
    <title>Discuss</title>
    <?php include('../client/commonFiles.php'); ?>
</head>
<body>

<?php
if (session_status() === PHP_SESSION_NONE) session_start();

include('../client/header.php');

if (isset($_GET['signup']) && !isset($_SESSION['user']['username'])) {
    include('../client/signup.php');

} elseif (isset($_GET['login']) && !isset($_SESSION['user']['username'])) {
    include('../client/login.php');
}
elseif (isset($_GET['Ask a question']) && !isset($_SESSION['user']['username'])) {
    include('../client/ask.php');
} 
else{
    include('../client/questions.php');
}
// shows session information
// echo "<pre>";
// print_r($_SESSION);
// echo "</pre>";
?>

</body>
</html>
