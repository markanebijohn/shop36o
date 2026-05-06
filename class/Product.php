<?php
class product{
    public function getallproduct(){
                
        require "config/databaseconnect.php";

        $sql = "SELECT * FROM products where instock > 0";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC); 
        return $products;       
    }
}
?>