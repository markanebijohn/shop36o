<?php
//create an instance of the customer class
require_once "class/customer.php";
$customerInstance = new Customer();
//call the getcustomer method
$customers = $customerInstance->getcustomer();
//call the greeting method
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>costomer</title>
</head>
<body>
    <h1><?= "hello welcome to my store"?></h1>
    <h2>Customer List</h2>
    <ol>
        <?php foreach($customers as $customer) { ?>
            <li><?= $customer["name"] . " - " . $customer["phone"] ?></li>
            
       <?php }?>
        </ol>
    
</body>
</html>




