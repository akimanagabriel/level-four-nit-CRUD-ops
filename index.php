<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="insert.php" method="post">
        <label for="">sensor name</label><br>
        <input type="text" name="sname" placeholder="Enter sensor name">
        <br><br>
        <label for="">sensor value</label><br>
        <input type="number" name="svalue" placeholder="Enter sensor value">
        <br><br>
        <button type="submit">Save</button>
    </form>
    <a href="display.php">View all records</a>
</body>

</html>