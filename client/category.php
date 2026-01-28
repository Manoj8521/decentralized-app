<select class="form-control" name="category" id="category">
<option value="">SELECT A CATEGORY</option>

<?php
include(__DIR__ . "/common/db.php");

$query = "SELECT * FROM category";
$result = $conn->query($query);

if (!$result) {
    die("Query Error: " . $conn->error);
}

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<option value='{$row['id']}'>" . htmlspecialchars($row['name']) . "</option>";
    }
}
?>

</select>
