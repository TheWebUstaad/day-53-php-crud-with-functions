<?php 
include "db.php";

function crud($action,$table,$data = [] , $where = ""){
    global $conn;
// insert 
        if($action == "insert"){
            $cols = implode(",",array_keys($data));
            $vals = "'" . implode("','",array_values($data)) . "'";
            $query = "INSERT INTO $table($cols) VALUES($vals)";
            mysqli_query($conn,$query);
        }
// select 
// update 
// delete 
// this is for testing the function
}



?>