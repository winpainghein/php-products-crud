<?php

if (empty($_POST["home_width"]) || empty($_POST["home_breadth"])) {
    //    die("Required All Inputs");
    header("location:index.php");
}


// die("<br><br>-----------end-----------");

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

    $width = $_POST["home_width"];
    $breadth = $_POST["home_breadth"];
    $area = $width * $breadth;

    ?>
    <h2>Area is </h2>
    <h1>
        <?= $area ?> sqft
    </h1>
    <a href="./index.php">Calculate again</a>
</body>

</html>