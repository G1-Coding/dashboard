<?php

    include "../connection/connection.php";
    global $connect;
    if(isset($_POST['btnSubmit'])) {
        $name = $_POST['name'];
        $price = $_POST['price'];
        $qty = $_POST['qty'];
        $cat_id = $_POST['category'];
        $days = date("Y-m-d");
        $file_name = $_FILES['file']['name'];
        $file_tmp = $_FILES['file']['tmp_name'];
        $file_size = $_FILES['file']['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allow_ext = ['jpg', 'jpeg', 'png', 'gif'];
        if(!in_array($file_ext, $allow_ext)){
            echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
            exit;
        }
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $file_tmp);
        finfo_close($finfo);
        $allow_mime = ['image/jpeg', 'image/png', 'image/gif'];
        if(!in_array($mime_type, $allow_mime)) {
            echo "Invalid file content!!";
            exit;
        }
        if($file_size > (2 * 1024 * 1024)) {
            echo "Image size must be less than 2MB!";
            exit;
        }
        if(!is_dir('imgs')) {
            mkdir('imgs', 0755, true);
        }
        $new_file_name = uniqid('emp_', true).'.'.$file_ext;
        $path = 'imgs/'.$new_file_name;
        move_uploaded_file($file_tmp, $path);

        $insert = "INSERT INTO tb_product(name, price, qty, cat_id, img, status, created)
                                   VALUES('$name', '$price', '$qty', '$cat_id', '$path', 1, '$days')";
        $exe = mysqli_query($connect, $insert);
        if($exe) {
            header('location: formProduct.php');
        } else {
            echo "Can`t insert data to DB!!!!!!";
        }
    }
?>