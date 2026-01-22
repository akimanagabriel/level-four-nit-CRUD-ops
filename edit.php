<?php
include("connection.php");
$id=$_GET["recordId"];
$q="select * from sensors where id='$id'"; 
$result=$connection->query($q);
$data=$result->fetch_object();
// var_dump($data);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <center>
        <h1>Edit sensor details</h1>
        <form action="update.php" method="post">
            
            <input  value="<?php echo $data->data?>" type="number" name="data" placeholder="sensor value"><br>
            <input  value="<?php echo $data->id?>" type="hidden" name="id" placeholder="sensor value"><br>
            <input value="<?php echo $data->name?>" type="text" name="name" placeholder="sensor name"><br><br>
            <br>
          <button type="submit">Save changes</button>
        </form>
    </center>
    
</body>
</html>