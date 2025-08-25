<?php
include_once('../config/dbconnection.php');

if(isset($_POST(['upload']))


    $target = "image/".basename($_FILES['image']['name']);

     $title = $_POST['title'];
     $description = $_POST['description'];

    $image = $_FILES['image']['name'];



    $sql = "insert into blog (title,description,image,created_at) VALUES ('$title','$description','$image',now())";

    mysql_query($db,$sql);

    if(move_uploaded_file($_FILES['image']['tmp_name'], $target)){

        $msg = "image uploaded successfully";

    }else{
        $msg = "There was a problem uploading image";

    }




?>