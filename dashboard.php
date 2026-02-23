<?php
session_start();

// check if user is logged in
if (!isset($_SESSION['user'])) {
    header("location: login.php");
}

$user = $_SESSION["user"];


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Welcome <?php echo $user->lastname, " ", $user->firstname ?> to dashboard</h1>


    <a href="logout.php">
        <button>Signout</button>
    </a>
</body>

</html>