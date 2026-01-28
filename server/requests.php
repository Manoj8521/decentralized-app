<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /discuss");
    exit;
}

session_start();
include(__DIR__ . '/../client/common/db.php');

/* SIGNUP */
if (isset($_POST['signup'])) {

    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $address  = $_POST['address'];

    $sql = "INSERT INTO users (username,email,password,address)
            VALUES ('$username','$email','$password','$address')";

    if ($conn->query($sql)) {
      echo $user_id =$conn->insert_id;
        $_SESSION['user'] = [
            'id'=>$user_id,
            'username' => $username,
            'email' => $email
        ];
        echo "Signup User ID: " . $user_id;
        // header("Location: /discuss/server");  
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}

/* LOGIN */
else if (isset($_POST['login'])) {

    $email    = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT id, username, email 
            FROM users 
            WHERE email='$email' AND password='$password'";

    $result = $conn->query($sql);

    if ($result && $result->num_rows === 1) {

        $user = $result->fetch_assoc();

        $_SESSION['user'] = [
            'id'       => $user['id'],        // ✅ FIX
            'username' => $user['username'],
            'email'    => $user['email']
        ];

        header("Location: /discuss/server");
        exit;

    } else {
        echo "Invalid email or password";
    }
}
else if (isset($_POST['ask'])) {

    if (!isset($_SESSION['user']['id'])) {
        die("User not logged in");
    }

    $title       = $_POST['title'];
    $category_id = $_POST['category'];
    $user_id     = $_SESSION['user']['id'];

    $sql = "INSERT INTO questions (title, category_id, user_id)
            VALUES ('$title', '$category_id', '$user_id')";

    if ($conn->query($sql)) {
        echo "Question saved successfully";
        // header("Location: /discuss");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
  

}



 
 

?>
