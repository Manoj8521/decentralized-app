<?php
session_start();

/* BLOCK UNAUTHORIZED USERS */
if (!isset($_SESSION['user'])) {
    header("Location: /discuss?login=true");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Ask a Question</title>
    <?php include(__DIR__ . '/client/commonFiles.php'); ?>
</head>
<body>

<?php include(__DIR__ . '/client/header.php'); ?>

<div class="container">
    <h1>Ask a Question</h1>

    <form method="POST" action="/discuss/server/requests.php">
        <div class="mb-3 col-6">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3 col-6">
            <label class="form-label">Question</label>
            <textarea name="question" class="form-control" rows="5" required></textarea>
        </div>
        <div class="mb-3 col-6">
            <label class="form-label">category</label>
            <?php
            include(__DIR__ . '/client/category.php'); 
            ?>
        </div>

        <button type="submit" name="ask" class="btn btn-primary">
            Submit Question
        </button>
    </form>
</div>

</body>
</html>
