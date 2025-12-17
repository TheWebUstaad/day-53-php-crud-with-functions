<?php 
include "crud.php";

crud("insert","users",
[
    "name"=> $_POST["name"],
    "email"=> $_POST["email"]
]
);


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form  method="post">
        <input type="text" name="name" id="">
        <input type="email" name="email" id="">
        <button type="submit">Submit</button>
    </form>
</body>
</html>