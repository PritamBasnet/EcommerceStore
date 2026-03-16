<?php
include "db.php";

if(isset($_POST['update'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    if($image){
        move_uploaded_file($tmp,"upload/".$image);
        $sql = "UPDATE products SET name='$name', price='$price', image='$image' WHERE id=$id";
    }else{
        $sql = "UPDATE products SET name='$name', price='$price' WHERE id=$id";
    }

    mysqli_query($conn,$sql);
    header("Location:dashboard.php?msg=updated");
}
?>