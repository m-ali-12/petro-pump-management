<?php
include '../../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date = $_POST['entry_date'];
    $name = $_POST['customer_name'];
    $detail = $_POST['vehicle_no'];
    $debit = $_POST['debit'];
    $credit = $_POST['credit'];
    
    // Balance calculation (Pichla balance + Naya Debit - Naya Credit)
    // Note: Professional system mein ye query mazeed complex hoti hai, 
    // filhaal hum current entry ka net balance nikal rahe hain.
    $balance = $debit - $credit;

    try {
        $sql = "INSERT INTO credit_ledger (customer_name, vehicle_no, debit, credit, balance, entry_date) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$name, $detail, $debit, $credit, $balance, $date]);

        header("Location: ledger.php?status=success");
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>