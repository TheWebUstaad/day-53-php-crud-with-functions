<?php

include "crud.php";
crud("insert","products",["product_name"=>$_POST["product_name"],"price"=>$_POST["price"]]);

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
        <input type="text" name="product_name" id="">
        <input type="number" name="price" id="">
        <button type="submit">Submit</button>
    </form>
</body>
</html>