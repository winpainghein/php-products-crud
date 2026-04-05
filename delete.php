<?php

$conn = mysqli_connect("localhost", "wph", "qwerasdf", "crud_testing");

if (!$conn) {
    die(mysqli_connect_error());
};

$productID = $_GET["id"];

$sql = "DELETE FROM products WHERE id = $productID" ;

$query = mysqli_query($conn,$sql);

if($query){
 header("location:index.php");
};