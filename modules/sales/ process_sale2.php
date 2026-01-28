<?php
include '../../includes/db_connect.php';
include '../../config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = $_POST['product_id'];
    $sale_date  = $_POST['sale_date'];
    $opening    = $_POST['opening'];
    $closing    = $_POST['closing'];
    $rate       = $_POST['rate'];
    $cash_from_counting = $_POST['cash_received']; // Notes counting se aaya hua total
    
    // Auto Calculations
    $litres = $closing - $opening;
    $total_amount = $litres * $rate;
    // Credit wo amount hai jo total mein se cash nikalne ke baad bachi
    $credit = $total_amount - $cash_from_counting;

    try {
        $conn->beginTransaction();

        // 1. Sales Table mein entry
        $sql = "INSERT INTO daily_sales (sale_date, product_id, opening_reading, closing_reading, total_litres, rate_per_litre, total_amount, cash_collected, credit_amount) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$sale_date, $product_id, $opening, $closing, $litres, $rate, $total_amount, $cash_from_counting, $credit]);

        // 2. Stock Auto-Update (Stock minus karna)
        $updateStock = "UPDATE products SET stock_qty = stock_qty - ? WHERE id = ?";
        $conn->prepare($updateStock)->execute([$litres, $product_id]);

        // 3. Bank Deposits Entry (Aapki sheet ke mutabiq ABL, HBL, PSO)
        if (isset($_POST['bank'])) {
            $bank_sql = "INSERT INTO bank_deposits (bank_name, amount, deposit_date) VALUES (?, ?, ?)";
            $bank_stmt = $conn->prepare($bank_sql);
            foreach ($_POST['bank'] as $bank_name => $amount) {
                if ($amount > 0) {
                    $bank_stmt->execute([$bank_name, $amount, $sale_date]);
                }
            }
        }

        $conn->commit();
        // Entry ke baad wapis page par bhej dena aur success message dikhana
        header("Location: manage_sales.php?status=success");
    } catch (Exception $e) {
        $conn->rollBack();
        echo "Error: " . $e->getMessage();
    }
}
?>