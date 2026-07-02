<?php
    include "../connection/connection.php";
    global $connect;
    $id = $_GET['id'];
    $update = "UPDATE tb_product SET status = 1 WHERE id = '$id'";
    $exec = $connect->query($update);
    if($exec) {
        echo "<script>window.location.href='productList.php'</script>";
    }