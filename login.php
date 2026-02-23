<?php
session_start();

// $!session
if (isset($_SESSION['user'])) {
    header("location: dashboard.php");
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    extract($_POST);
    $sql = "Select * from users where username='$yourname'";

    include "connection.php";
    $response = $connection->query($sql);
    if ($response->num_rows == 0) {
        echo "Incorrect username";
    } else {
        // echo "correct credentials";
        $data = $response->fetch_object();
        if (password_verify($password, $data->password)) {
            // echo "Logged in successfully";
            // store data in a session
            $_SESSION['user'] = $data;
            // redirect logged in user to dashboard
            header("location: dashboard.php");
        } else {
            echo "Incorrect password";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>USER CREDENTIALS</h1>
    <form method="post">
        <label>username</label>
        <br>
        <input type="text" name="yourname">
        <br>
        <label>password</label>
        <br>
        <input type="password" name="password">
        <br>
        <button>login</button>
    </form>
</body>

</html>