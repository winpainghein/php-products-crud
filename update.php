<?php

$conn = mysqli_connect("localhost", "wph", "qwerasdf", "crud_testing");

if (!$conn) {
    die(mysqli_connect_error());
};

$id = $_POST["product_id"];
$name = $_POST["product_name"];
$price = $_POST["product_price"];
$stock = $_POST["product_stock"];

$sql = "UPDATE products SET name='$name', price = $price, stock = $stock WHERE id=$id ";

$query = mysqli_query($conn, $sql);

if ($query) {
    header("location:index.php");
}
