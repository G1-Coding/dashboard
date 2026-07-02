<?php
    include "../connection/connection.php";
    global $connect;
    $id = $_GET['id'];
    // $delete = "DELETE FROM tb_product WHERE id = $id";
    $delete = "UPDATE tb_product SET status = 0 WHERE id = $id";
    $exec = mysqli_query($connect, $delete);
    if($exec) {
        echo "<script>window.location.href='productList.php'</script>";
    }


?>