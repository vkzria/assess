<?php
include 'insert.php';

if($_SERVER['REQUEST_METHOD'] === 'POST') {

    $product_id = $_POST['product_id'];
    $amount = $_POST['total_order'];
    $total = $_POST["total_price"];

    $customer_name = $_POST["customer_name"];
    $contact = $_POST["contact"];
    $address = $_POST["address"];


    $sql = "SELECT * FROM product WHERE product_id  = '$product_id'";
    $result = $conn->query($sql);

    $row = $result->fetch_assoc();


    $orderId = 1;
    $res = $conn->query("SELECT MAX(order_id) AS order_id FROM data2");
    if ($res && $ids = $res->fetch_assoc()){
        $orderId = $ids['order_id'] + 1;

        $sql_insert = "INSERT INTO `data2` (`order_id`, `product_id`, `customer_name`, `customer_number`, `customer_address`, `product_name`, `amount`, `total_price`)
        VALUES ('$orderId', '$row[product_id]', '$customer_name' , '$contact' , '$address' , '{$row['product_name']}', '$amount', '$total')";
        
        if($conn->query($sql_insert) === TRUE) {
            $newStock = $row[''] - $amount;
        }
    
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $product_id = $_POST['product_id'];
    $quantity = $_POST['total_order'];

     $sql = "SELECT * FROM product WHERE product_id  = '$product_id'";
     $result = $conn->query($sql);

    if ($quantity > $row['product_stock']) {
        echo "<script>alert('Order exceeds available stocks! Only {$row['product_stock']} left.'); window.location.href='prac2.php';</script>";
    } else {
        $stockremain = $row['product_stock'] - $quantity;

        $sql_update = "UPDATE product SET product_stock='$stockremain' WHERE  product_id='$product_id'";
        $result_sql = $conn->query($sql_update);

        echo "<script>alert('Order placed successfully!'); window.location.href='prac2.php';</script>";
        exit();
    }
    }
    
}
?>