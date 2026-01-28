<?php
include '../../includes/db_connect.php';
include '../../config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = $_POST['product_id'];
    $sale_date  = $_POST['sale_date'];
    $opening    = $_POST['opening'];
    $closing    = $_POST['closing'];
    $rate       = $_POST['rate'];
    $cash       = $_POST['cash_received']; 
    
    $litres = $closing - $opening;
    $total_amount = $litres * $rate;
    $credit = $total_amount - $cash;

    try {
        $conn->beginTransaction();

        // 1. Sale record save karein
        $sql = "INSERT INTO daily_sales (sale_date, product_id, opening_reading, closing_reading, total_litres, rate_per_litre, total_amount, cash_collected, credit_amount) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $conn->prepare($sql)->execute([$sale_date, $product_id, $opening, $closing, $litres, $rate, $total_amount, $cash, $credit]);

        // 2. Stock minus karein
        $conn->prepare("UPDATE products SET stock_qty = stock_qty - ? WHERE id = ?")->execute([$litres, $product_id]);

        // 3. Bank deposits save karein (ABL, HBL, PSO)
        if(isset($_POST['bank'])){
            foreach($_POST['bank'] as $name => $amt){
                if($amt > 0){
                    $conn->prepare("INSERT INTO bank_deposits (bank_name, amount, deposit_date) VALUES (?, ?, ?)")
                         ->execute([$name, $amt, $sale_date]);
                }
            }
        }

        $conn->commit();
        header("Location: manage_sales.php?status=success");
    } catch (Exception $e) {
        $conn->rollBack();
        echo "Error: " . $e->getMessage();
    }
}
?>