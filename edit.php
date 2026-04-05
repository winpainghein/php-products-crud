<?php
$conn = mysqli_connect("localhost", "wph", "qwerasdf", "crud_testing");

if (!$conn) {
    die(mysqli_connect_error());
};

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php
    // echo "<pre>";

    $productID = $_GET["id"];
    $sql = "SELECT * FROM products WHERE id = $productID";
    $query = mysqli_query($conn, $sql);
    $product = mysqli_fetch_assoc($query);

    ?>

    <h1>Prouduct Edit Form</h1>
    <form action="./update.php" method="post">
        <input type="hidden" name="product_id" value="<?= $product["id"] ?>">
        <div>
            <label for="product_name">Name : </label>
            <input value="<?= $product["name"] ?>" type="text" name="product_name">
        </div>
        <br>
        <div>
            <label for="product_price">Price : </label>
            <input value="<?= $product["price"] ?>" type="text" name="product_price">
        </div>
        <br>
        <div>
            <label for="product_stock">Stock : </label>
            <input value="<?= $product["stock"] ?>" type="number" name="product_stock">
        </div>
        <br>
        <button type="submit">Update</button>
    </form>


</body>

</html>