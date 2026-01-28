<?php
require_once '../../config.php';
require_once '../../includes/db_connect.php';

$id = $_GET['id']; // Sale ID
$stmt = $conn->prepare("SELECT s.*, p.name as product_name FROM daily_sales s JOIN products p ON s.product_id = p.id WHERE s.id = ?");
$stmt->execute([$id]);
$sale = $stmt->fetch();

if (!$sale) { die("Record not found!"); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Invoice #<?= $sale['id'] ?></title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; width: 300px; margin: auto; padding: 20px; border: 1px solid #eee; }
        .text-center { text-center: center; display: block; text-align: center; }
        .divider { border-top: 1px dashed #000; margin: 10px 0; }
        table { width: 100%; }
        .bold { font-weight: bold; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="text-center">
        <h2 style="margin:0;">AL-MADINA</h2>
        <p style="margin:0;">Petroleum Service Sahiwal</p>
        <small>Date: <?= date('d-m-Y H:i', strtotime($sale['sale_date'])) ?></small>
    </div>
    
    <div class="divider"></div>
    
    <table>
        <tr><td>Invoice No:</td><td class="bold">#<?= $sale['id'] ?></td></tr>
        <tr><td>Product:</td><td class="bold"><?= $sale['product_name'] ?></td></tr>
        <tr><td>Rate:</td><td class="bold">RS <?= $sale['rate_per_litre'] ?></td></tr>
        <tr><td>Litres:</td><td class="bold"><?= $sale['total_litres'] ?> Ltr</td></tr>
    </table>
    
    <div class="divider"></div>
    
    <div style="font-size: 1.2em; display: flex; justify-content: space-between;">
        <span class="bold">TOTAL:</span>
        <span class="bold">RS <?= number_format($sale['total_amount']) ?></span>
    </div>

    <div class="divider"></div>
    <p class="text-center">Thank You! Drive Safely.</p>
    
    <button class="no-print" onclick="window.print()" style="width:100%; padding:10px; margin-top:10px;">Print Again</button>
    <a href="manage_sales.php" class="no-print text-center" style="display:block; margin-top:10px;">Back to Sales</a>
</body>
</html>