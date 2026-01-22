<?php
include("connection.php");

// prepare sql statements to be executed
$db_query = "SELECT * FROM sensors";

$result = $connection->query($db_query);

while($row = $result->fetch_assoc()){
    $id = $row["id"];
    echo "<br>ID:". $row["id"];
    echo "<br>NAME:". $row["name"];
    echo "<br>DATA:". $row["data"];
    ?>
    <br>
    <a href="delete.php?recordId=<?php echo $id ?>"> 
        <button>delete</button> 
    </a>

    <a href="edit.php?recordId=<?php echo $id; ?>">
        <button>edit</button>
    </a>
    <?php
    echo "<hr>";
}

