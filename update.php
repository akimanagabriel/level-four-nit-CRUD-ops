<?php
include("connection.php");
extract($_POST);
$update="UPDATE sensors set name='$name', data='$data' where id=$id";
$connection->query($update);
header("location:display.php");
?>