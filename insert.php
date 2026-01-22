<?php
// var_dump($_POST);
// return;
extract($_POST);
include("connection.php");
$q = "INSERT INTO sensors(name,data) values('$sname','$svalue')";
$connection->query($q);
echo "data inserted";
header("location:display.php");