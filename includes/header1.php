<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetroFlow | Pump Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<div class="d-flex" id="wrapper">
    <div class="sidebar p-3 shadow" id="sidebar-wrapper">
        <div class="sidebar-heading text-center mb-4">
            <h4 class="text-white"><i class="fas fa-gas-pump me-2"></i>PetroFlow</h4>
            <hr class="text-white">
        </div>
        <div class="list-group list-group-flush custom-nav">
            <a href="/index.php" class="list-group-item list-group-item-action bg-transparent text-white">
                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
            </a>
            <a href="/modules/sales/manage_sales.php" class="list-group-item list-group-item-action bg-transparent text-white">
                <i class="fas fa-file-invoice-dollar me-2"></i> Daily Sales
            </a>
            <a href="/modules/stock/inventory.php" class="list-group-item list-group-item-action bg-transparent text-white">
                <i class="fas fa-boxes me-2"></i> Stock/Tanks
            </a>
            <a href="/modules/credit/ledger.php" class="list-group-item list-group-item-action bg-transparent text-white">
                <i class="fas fa-users me-2"></i> Credit Customers
            </a>
            <a href="/reports/profit_loss.php" class="list-group-item list-group-item-action bg-transparent text-white">
                <i class="fas fa-chart-line me-2"></i> Reports & Profit
            </a>
        </div>
    </div>
    <div id="page-content-wrapper" class="w-100">
        <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom p-3">
            <div class="container-fluid">
                <button class="btn btn-outline-primary" id="menu-toggle"><i class="fas fa-bars"></i></button>
                <div class="ms-auto d-flex align-items-center">
                    <span class="me-3 fw-bold text-primary">Admin Panel</span>
                    <div class="status-indicator bg-success"></div>
                </div>
            </div>
        </nav>