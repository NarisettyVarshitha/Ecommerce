<?php
include 'includes/db.php'; // make sure this file creates a PDO connection in $conn

$products = [
    ["Product 1", 100.00, "Description for product 1", "product1.jpg"],
    ["Product 2", 150.00, "Description for product 2", "product2.jpg"],
    ["Product 3", 200.00, "Description for product 3", "product3.jpg"],
    ["Product 4", 250.00, "Description for product 4", "product4.jpg"],
    ["Product 5", 300.00, "Description for product 5", "product5.png"],
];

foreach ($products as $p) {
    $sql = "INSERT INTO products (name, price, description, image) VALUES (:name, :price, :description, :image)";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':name', $p[0]);
    $stmt->bindParam(':price', $p[1]);
    $stmt->bindParam(':description', $p[2]);
    $stmt->bindParam(':image', $p[3]);
    
    if($stmt->execute()){
        echo "$p[0] added successfully!<br>";
    } else {
        $errorInfo = $stmt->errorInfo();
        echo "Error adding $p[0]: ".$errorInfo[2]."<br>";
    }
}

// PDO closes automatically when the script ends, no need for $conn->close();
?>
