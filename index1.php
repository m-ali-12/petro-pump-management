<?php 
require_once 'config.php';
require_once 'includes/db_connect.php';
require_once 'includes/header.php'; 

// Fetching Summary Data for Today
$today = date('Y-m-d');

// 1. Today's Total Sale
$stmt = $conn->prepare("SELECT SUM(total_amount) as total, SUM(credit_amount) as credit FROM daily_sales WHERE sale_date = :today");
$stmt->execute(['today' => $today]);
$summary = $stmt->fetch();

// 2. Low Stock Alert
$stmt_stock = $conn->query("SELECT name, stock_qty FROM products WHERE stock_qty < 1000");
$low_stock = $stmt_stock->fetchAll();
?>

<div class="container-fluid p-4">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold text-dark">Welcome to <?= PUMP_NAME ?> Dashboard</h2>
            <p class="text-muted">Today's Date: <?= date('d M, Y') ?></p>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card card-custom p-4 bg-primary text-white border-0">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small>Today's Total Sale</small>
                        <h3 class="fw-bold mb-0"><?= CURRENCY ?> <?= number_format($summary['total'] ?? 0) ?></h3>
                    </div>
                    <i class="fas fa-chart-line fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-custom p-4 bg-danger text-white border-0">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small>Today's Credit (Udhaar)</small>
                        <h3 class="fw-bold mb-0"><?= CURRENCY ?> <?= number_format($summary['credit'] ?? 0) ?></h3>
                    </div>
                    <i class="fas fa-hand-holding-usd fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-custom p-4 bg-success text-white border-0">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small>Cash in Hand</small>
                        <h3 class="fw-bold mb-0"><?= CURRENCY ?> <?= number_format(($summary['total'] - $summary['credit']) ?? 0) ?></h3>
                    </div>
                    <i class="fas fa-wallet fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-custom p-4 bg-info text-white border-0">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small>Active Nozzles</small>
                        <h3 class="fw-bold mb-0">8</h3>
                    </div>
                    <i class="fas fa-gas-pump fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card card-custom shadow-sm p-4 border-0">
                <h5 class="mb-4"><i class="fas fa-database text-warning me-2"></i>Current Stock Status</h5>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Quantity (Ltrs)</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $items = $conn->query("SELECT * FROM products")->fetchAll();
                            foreach($items as $item):
                                $percent = ($item['stock_qty'] / 20000) * 100; // Assuming 20k tank
                                $color = $percent < 20 ? 'bg-danger' : 'bg-info';
                            ?>
                            <tr>
                                <td class="fw-bold"><?= $item['name'] ?></td>
                                <td><?= number_format($item['stock_qty']) ?> Ltrs</td>
                                <td style="width: 30%;">
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar <?= $color ?>" style="width: <?= $percent ?>%"></div>
                                    </div>
                                </td>
                                <td><a href="/modules/stock/inventory.php" class="btn btn-sm btn-light border">Update</a></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-custom shadow-sm p-4 border-0 bg-light">
                <h5 class="text-danger mb-3"><i class="fas fa-exclamation-triangle me-2"></i>Stock Alerts</h5>
                <?php if(empty($low_stock)): ?>
                    <p class="text-success small">All tanks have sufficient fuel.</p>
                <?php else: ?>
                    <?php foreach($low_stock as $low): ?>
                        <div class="alert alert-warning py-2 small">
                            <strong><?= $low['name'] ?></strong> is running low! (<?= number_format($low['stock_qty']) ?> Ltrs left)
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                
                <hr>
                <a href="/modules/sales/manage_sales.php" class="btn btn-primary-custom w-100 py-3">
                    <i class="fas fa-plus-circle me-2"></i> Add New Sale Reading
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>