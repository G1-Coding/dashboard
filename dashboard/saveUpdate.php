<?php

    include "../connection/connection.php";
    global $connect;
    if(isset($_POST['btnUpdate'])) {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $price = $_POST['price'];
        $qty = $_POST['qty'];
        $cat_id = $_POST['category'];
        $old_img = $_POST['old_img'];
        $days = date("Y-m-d");
        if(empty($_FILES['file']['name'])) {
            $update = "UPDATE tb_product SET name = '$name',
                                         price = '$price',
                                         qty = '$qty', 
                                         cat_id = '$cat_id',  
                                         created = '$days' WHERE id = '$id'";
        } else {
            $file_name = $_FILES['file']['name'];
            $file_tmp = $_FILES['file']['tmp_name'];
            $file_size = $_FILES['file']['size'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $allow_ext = ['jpg', 'jpeg', 'png', 'gif'];
            if(!in_array($file_ext, $allow_ext)) {
                echo "Only JPG, JPEG, PNG, & GIF File are allow";
                exit;
            }
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime_type = finfo_file($finfo, $file_tmp);
            finfo_close($finfo);
            $allow_mime = ['image/jpeg', 'image/png', 'image/gif'];
            if(!in_array($mime_type, $allow_mime)) {
                echo "Invalid file content";
                exit;
            }
            if($file_size > (2 * 102 * 1024)) {
                echo "Image size must be less than 2MB";
                exit;
            }
            $new_file_name = uniqid('emp_', true).'.'.$file_ext;
            $path = 'imgs/'.$new_file_name;
            if(move_uploaded_file($file_tmp, $path)) {
                if(!empty($old_img) && file_exists($old_img)) {
                    unlink($old_img);
                }
                $update = "UPDATE tb_product SET name = '$name',
                                                price = '$price',
                                                qty = '$qty', 
                                                cat_id = '$cat_id', 
                                                img = '$path', 
                                                created = '$days' WHERE id = '$id'";
            }
        }
        $exe = mysqli_query($connect, $update);
        if($exe) {
            header('location: productList.php');
        } else {
            echo "Can`t insert data to DB!!!!!!";
        }
    }

?>