<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Al-Madina Petroleum | Admin Panel</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="/assets/css/style.css">

    <style>
        #wrapper { overflow-x: hidden; display: flex; }
        #sidebar-wrapper {
            min-height: 100vh;
            width: 250px;
            margin-left: -250px;
            transition: margin .25s ease-out;
            background: #003366; /* Deep Petroleum Blue */
        }
        #wrapper.toggled #sidebar-wrapper { margin-left: 0; }
        #page-content-wrapper { min-width: 100vw; }
        @media (min-width: 768px) {
            #sidebar-wrapper { margin-left: 0; }
            #wrapper.toggled #sidebar-wrapper { margin-left: -250px; }
            #page-content-wrapper { min-width: 0; width: 100%; }
        }
        .nav-link { color: white !important; padding: 15px 20px; }
        .nav-link:hover { background: rgba(255,255,255,0.1); }
    </style>
</head>
<body>

<div class="d-flex" id="wrapper">
    <div class="border-end" id="sidebar-wrapper">
        <div class="sidebar-heading p-4 text-white fs-4 fw-bold border-bottom">PetroFlow</div>
        <div class="list-group list-group-flush">
            <a href="/index.php" class="nav-link"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
            <a href="/modules/sales/manage_sales.php" class="nav-link"><i class="fas fa-gas-pump me-2"></i> Daily Sales</a>
            <a href="/modules/stock/inventory.php" class="nav-link"><i class="fas fa-boxes me-2"></i> Stock/Tanks</a>
            <a href="/modules/credit/ledger.php" class="nav-link"><i class="fas fa-users me-2"></i> Credit Customers</a>
            <li>
            <a href="/reports/monthly_report.php" class="nav-link"><i class="fas fa-chart-bar me-2"></i> Reports</a>
            <ul>
            <a href="/reports/bank_report.php" class="nav-link"><i class="fas fa-chart-bar me-2"></i>Bank Reports</a>
            <a href="/reports/profit_loss.php" class="nav-link"><i class="fas fa-file-invoice-dollar me-2"></i>Profit & Loss</a>
            <!-- 
            <a href="modules/reports/summary_table.php" class="nav-link text-white">
            <i class="fas fa-file-invoice-dollar me-2"></i> Sales Summary
            </a>
            -->
            </ul>
            </li>

            <li class="nav-item">
    <a href="/modules/expenses/add_expense.php" class="nav-link text-white">
        <i class="fas fa-minus-circle me-2"></i> Add Expense
    </a>
</li>
            
        </div>
    </div>

    <div id="page-content-wrapper">
        <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
            <div class="container-fluid">
                <button class="btn btn-outline-dark border-0 shadow-none" id="menu-toggle">
                    <i class="fas fa-bars" style="font-size: 24px; color: #003366;"></i>
                </button>
                
                <div class="ms-auto pe-3">
                    <span class="fw-bold text-dark">Admin Panel</span>
                    <div class="ms-auto pe-3 d-flex align-items-center">
    <span class="fw-bold text-dark me-3"><i class="fas fa-user-circle"></i> Admin</span>
    <a href="/logout.php" class="btn btn-sm btn-outline-danger">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>
</div>
                </div>
            </div>
        </nav>