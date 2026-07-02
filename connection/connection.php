<?php
    $serverName = "localhost";
    $userName = "root";
    $password = "";
    $dbName = "db_it012a2";
    try{
        $connect = mysqli_connect($serverName, $userName, $password, $dbName);
        // echo "connected successfully";
    } catch(Exception $err) {
        $err->getMessage();
    }
?>