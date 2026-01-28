<?php
include '../../includes/db_connect.php';
include '../../config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = $_POST['product_id'];
    $sale_date  = $_POST['sale_date'];
    $opening    = $_POST['opening'];
    $closing    = $_POST['closing'];
    $rate       = $_POST['rate'];
    $cash       = $_POST['cash'];
    
    // Auto Calculations
    $litres = $closing - $opening;
    $total_amount = $litres * $rate;
    $credit = $total_amount - $cash;

    try {
        $conn->beginTransaction();

        // 1. Sales Table mein entry
        $sql = "INSERT INTO daily_sales (sale_date, product_id, opening_reading, closing_reading, total_litres, rate_per_litre, total_amount, cash_collected, credit_amount) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$sale_date, $product_id, $opening, $closing, $litres, $rate, $total_amount, $cash, $credit]);

        // 2. Stock Auto-Update (Stock minus karna)
        $updateStock = "UPDATE products SET stock_qty = stock_qty - ? WHERE id = ?";
        $conn->prepare($updateStock)->execute([$litres, $product_id]);

        $conn->commit();
        header("Location: manage_sales.php?status=success");
    } catch (Exception $e) {
        $conn->rollBack();
        echo "Error: " . $e->getMessage();
    }
}
?>