<?php 
require_once 'config.php';
require_once 'includes/db_connect.php';
require_once 'includes/header.php'; 

$today = date('Y-m-d');
$summary = $conn->query("SELECT SUM(total_amount) as total, SUM(credit_amount) as credit FROM daily_sales WHERE sale_date = '$today'")->fetch();
$products = $conn->query("SELECT * FROM products")->fetchAll();
$recent_sales = $conn->query("SELECT s.*, p.name FROM daily_sales s JOIN products p ON s.product_id = p.id WHERE s.sale_date = '$today' ORDER BY s.id DESC LIMIT 5")->fetchAll();
?>

<div class="container-fluid p-4" id="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">Al-Madina Petroleum Dashboard</h2>
        <span class="badge bg-white text-dark shadow-sm p-2 border">Today: <?= date('d M, Y') ?></span>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="card shadow-sm border-0 p-3 bg-primary text-white"><small>Today's Sale</small><h3 class="fw-bold">RS <?= number_format($summary['total'] ?? 0) ?></h3></div></div>
        <div class="col-md-4"><div class="card shadow-sm border-0 p-3 bg-danger text-white"><small>Credit (Udhaar)</small><h3 class="fw-bold">RS <?= number_format($summary['credit'] ?? 0) ?></h3></div></div>
        <div class="col-md-4"><div class="card shadow-sm border-0 p-3 bg-success text-white"><small>Cash in Hand</small><h3 class="fw-bold">RS <?= number_format(($summary['total'] - $summary['credit']) ?? 0) ?></h3></div></div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm p-4 mb-4">
                <h5 class="fw-bold mb-3 text-primary"><i class="fas fa-print me-2"></i>Recent Sales (Print Invoices)</h5>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light"><tr><th>ID</th><th>Product</th><th>Amount</th><th>Action</th></tr></thead>
                        <tbody>
                            <?php if($recent_sales): foreach($recent_sales as $sale): ?>
                            <tr>
                                <td>#<?= $sale['id'] ?></td>
                                <td><?= $sale['name'] ?></td>
                                <td class="fw-bold">RS <?= number_format($sale['total_amount']) ?></td>
                                <td>
                                    <a href="modules/sales/print_invoice.php?id=<?= $sale['id'] ?>" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fas fa-print"></i> Print</a>
                                </td>
                            </tr>
                            <?php endforeach; else: ?>
                            <tr><td colspan="4" class="text-center py-3">No sales today. Pehle Daily Sale save karein.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4">
                <h5 class="fw-bold mb-3"><i class="fas fa-gas-pump me-2 text-warning"></i>Stock Status</h5>
                <?php foreach($products as $p): ?>
                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1"><span><?= $p['name'] ?></span><b><?= number_format($p['stock_qty']) ?> Ltr</b></div>
                    <div class="progress" style="height: 7px;"><div class="progress-bar bg-info" style="width: 60%;"></div></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>