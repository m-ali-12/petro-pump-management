<?php
// Is file ka kaam Credit Ledger update karna hai
include '../../includes/db_connect.php';

$customer = $_POST['customer_name']; // Example: ABL or HBL
$amount   = $_POST['credit_amount'];

$sql = "INSERT INTO credit_ledger (customer_name, debit, entry_date) VALUES (?, ?, NOW())";
$conn->prepare($sql)->execute([$customer, $amount]);
header("Location: ledger.php");
?>