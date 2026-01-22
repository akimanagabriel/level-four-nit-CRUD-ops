<?php

$id = $_GET["recordId"];
// DELETE FROM sensors WHERE id = $id
include "connection.php";
$connection->query("DELETE FROM sensors WHERE id = $id");

// echo "record is removed";
header("location:display.php");