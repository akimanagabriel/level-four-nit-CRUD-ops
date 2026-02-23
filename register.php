<?php
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    extract($_POST);
    $password = password_hash($password, PASSWORD_DEFAULT); //encrypt the password
    $sql = "INSERT INTO users (`username`, `password`, `firstname`, `lastname`) VALUES ('$yourname', '$password','$Firstname', '$Lastname')";

    include "connection.php";
    $connection->query($sql);
    echo "new user is registered";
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
    <form method="POST">
        username:<input type="text" placeholder="ex: john doe" name="yourname">
        <br>
        Password: <input type="password" name="password">
        <br>
        First name: <input type="text" name="Firstname">

        <br>
        Last name: <input type="text" name="Lastname">
        <br>
        <input type="submit" value="signup">



    </form>
    <p>Already have account <a href="login.php">Signin</a></p>
</body>

</html>