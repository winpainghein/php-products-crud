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
    <section>
        <h1>Products Create Form</h1>
        <form action="./save.php" method="post">
            <div>
                <label for="product_name">Name : </label>
                <input type="text" name="product_name">
            </div>
            <br>
            <div>
                <label for="product_price">Price : </label>
                <input type="text" name="product_price">
            </div>
            <br>
            <div>
                <label for="product_stock">Stock : </label>
                <input type="number" name="product_stock">
            </div>
            <br>
            <button type="submit">Save</button>
        </form>
    </section>
    <br>
    <hr>
    <section>
        <h1>Products Table</h1>
        <table>
            <thead>
                <tr>
                    <th>
                        No.
                    </th>
                    <th>
                        Name
                    </th>
                    <th>
                        Price
                    </th>
                    <th>
                        Stock
                    </th>
                    <th>
                        Created Date
                    </th>
                    <th>
                        Action
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM products";
                $query = mysqli_query($conn, $sql);

                while ($product = mysqli_fetch_assoc($query)) :
                ?>
                    <tr>
                        <td><?= $product["id"] ?></td>
                        <td><?= $product["name"] ?></td>
                        <td><?= $product["price"] ?></td>
                        <td><?= $product["stock"] ?></td>
                        <td><?= $product["created_at"] ?></td>
                        <td>
                            <a href="./edit.php?id=<?= $product["id"] ?>">Edit</a> |
                            <a onclick="return confirm('Are you sure to delete?')" href="./delete.php?id=<?= $product["id"] ?>">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </section>
    <br>
    <hr>
    <section>
        <h1>Area Calculator</h1>
        <form action="./area.php" method="post">
            <div>
                <label for="home_width">Width : </label>
                <input type="text" name="home_width">
            </div>
            <br>
            <div>
                <label for="home_breadth">Breadth : </label>
                <input type="text" name="home_breadth">
            </div>
            <br>
            <button type="submit" name="calBtn">Calculate</button>
        </form>
    </section>
    <br>
    <hr>
    <section>
        <h1>Information</h1>
        <form action="info.php?id=12&order=desc&sort=2" method="post" enctype="multipart/form-data">
            <div>
                <label for="name">Name : </label>
                <input type="text" name="name">
            </div>
            <br>
            <div>
                <label for="birth_date">Birthday : </label>
                <input type="date" name="birth_date">
            </div>
            <br>
            <div>
                <label for="img">Image : </label>
                <input type="file" name="img">
            </div>
            <br>
            <button type="submit">Save</button>
        </form>
    </section>
</body>

</html>