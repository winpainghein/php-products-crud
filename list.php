<?php

echo "<pre>";

$conn = mysqli_connect("localhost", "wph", "qwerasdf", "crud_testing");

if (!$conn) {
    die(mysqli_connect_error());
};

$sql = "SELECT * FROM products";

$query = mysqli_query($conn,$sql);

// var_dump($query);

while ($i = mysqli_fetch_assoc($query)){
    print_r($i["name"] . "\n");
};

// while ($i = mysqli_fetch_object($query)){
//     print_r($i->name . "\n");
// };