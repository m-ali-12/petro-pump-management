<?php
require_once '../../config.php';
require_once '../../includes/db_connect.php';

// Check karein ke ID mili hai ya nahi
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Error: No Sale ID provided! Pehle entry save karein.");
}

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT s.*, p.name as product_name FROM daily_sales s JOIN products p ON s.product_id = p.id WHERE s.id = ?");
$stmt->execute([$id]);
$sale = $stmt->fetch();

if (!$sale) { 
    // Agar database mein entry nahi hai to ye message aayega
    die("Record not found! Database mein is ID ka koi data nahi hai."); 
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Invoice #<?= $sale['id'] ?></title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; width: 300px; margin: auto; padding: 20px; border: 1px solid #ccc; }
        .text-center { text-align: center; }
        .divider { border-top: 1px dashed #000; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; }
        .bold { font-weight: bold; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="text-center">
        <h2 style="margin:0;">AL-MADINA</h2>
        <p style="margin:0;">Petroleum Service Sahiwal</p>
        <small>Date: <?= date('d-m-Y', strtotime($sale['sale_date'])) ?></small>
    </div>
    
    <div class="divider"></div>
    
    <table>
        <tr><td>Invoice:</td><td class="bold">#<?= $sale['id'] ?></td></tr>
        <tr><td>Item:</td><td class="bold"><?= $sale['product_name'] ?></td></tr>
        <tr><td>Rate:</td><td class="bold">RS <?= number_format($sale['rate_per_litre'], 2) ?></td></tr>
        <tr><td>Qty:</td><td class="bold"><?= number_format($sale['total_litres'], 2) ?> Ltr</td></tr>
    </table>
    
    <div class="divider"></div>
    
    <div style="font-size: 1.2em; display: flex; justify-content: space-between;">
        <span class="bold">TOTAL:</span>
        <span class="bold">RS <?= number_format($sale['total_amount']) ?></span>
    </div>

    <div class="divider"></div>
    <p class="text-center" style="font-size: 12px;">Software by: Al-Madina Tech</p>
    
    <div class="no-print">
        <button onclick="window.print()" style="width:100%; padding:10px; margin-top:10px; background:#003366; color:white; border:none; cursor:pointer;">Click to Print</button>
        <a href="../../index.php" style="display:block; text-align:center; margin-top:10px; color:#333;">Back to Dashboard</a>
    </div>
</body>
</html>