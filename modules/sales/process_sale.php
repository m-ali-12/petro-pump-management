<?php
require_once '../../config.php';
require_once '../../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Form se data lena (Aapke form ke 'name' tags ke mutabiq)
    $sale_date  = $_POST['sale_date'] ?? date('Y-m-d');
    $product_id = $_POST['product_id'] ?? 1;
    $opening    = floatval($_POST['opening'] ?? 0);
    $closing    = floatval($_POST['closing'] ?? 0);
    $rate       = floatval($_POST['rate'] ?? 0);
    
    // Calculations
    $total_litres = $closing - $opening;
    $total_amount = $total_litres * $rate;

    // Validation
    if ($closing <= $opening) {
        die("Error: Closing reading ($closing) opening ($opening) se zyada honi chahiye.");
    }

    try {
        // Table columns: opening_reading, closing_reading, total_litres, rate_per_litre, total_amount
        $sql = "INSERT INTO daily_sales (sale_date, product_id, opening_reading, closing_reading, total_litres, rate_per_litre, total_amount, credit_amount) 
                VALUES (?, ?, ?, ?, ?, ?, ?, 0)";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute([$sale_date, $product_id, $opening, $closing, $total_litres, $rate, $total_amount]);

        // Stock update logic
        $updateStock = $conn->prepare("UPDATE products SET stock_qty = stock_qty - ? WHERE id = ?");
        $updateStock->execute([$total_litres, $product_id]);

        header("Location: ../../index.php?status=success");
        exit();
    } catch (PDOException $e) {
        die("Database Error: " . $e->getMessage() . " <br><br><b>Hal:</b> phpMyAdmin mein 'rate_per_litre' column add karein.");
    }
}
?>