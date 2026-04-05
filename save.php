<?php
echo "<pre>";

$conn = mysqli_connect("localhost", "wph", "qwerasdf", "crud_testing");

if (!$conn) {
    die(mysqli_connect_error());
};

// print_r($_POST);

$name = $_POST["product_name"];
$price = $_POST["product_price"];
$stock = $_POST["product_stock"];

if(empty($name) || empty($price) || empty($stock)  ){
        header("location:index.php");
};

$sql = "INSERT INTO products (name,price,stock) VALUES ('$name',$price,$stock)";
$query = mysqli_query($conn, $sql);
if ($query) {
    header("location:index.php");
};
// var_dump($query);
