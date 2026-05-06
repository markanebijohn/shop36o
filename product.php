<?php
require "config/databaseconnect.php";

require_once "class/product.php";
$productInstance = new product();
$products = $productInstance->getallproduct();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRODUCT</title>
</head>
<body>
    <table border>
        <thead>
            <th>product_name</th>
            <th>product_category</th>
            <th>product_price</th>
            <th>product_quantity</th>
        </thead>
        <tbody>
        <?php foreach($products as $product){?>
        <tr>
        <td><?= $product["product_name"] ?></td>
        <td><?= $product["product_category"] ?></td>
        <td><?= $product["product_price"] ?></td>
        <td><?= $product["product_quantity"] ?></td>
        <tr>
            <?php }?>
        </tbody>
    </table>

    
</body>
</html>