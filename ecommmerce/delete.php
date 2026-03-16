<?php
include "db.php";
$id = $_GET['id'];

// Get current image
$result = mysqli_query($conn,"SELECT image FROM products WHERE id=$id");
$row = mysqli_fetch_assoc($result);
$image = $row['image'];

// Delete image from folder
if(file_exists("upload/".$image)){
    unlink("upload/".$image);
}

// Delete product from database
mysqli_query($conn,"DELETE FROM products WHERE id=$id");

header("Location:dashboard.php?msg=deleted");
?>