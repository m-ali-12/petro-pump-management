<?php 
require_once 'config.php';
require_once 'includes/db_connect.php';
require_once 'includes/header.php'; 

// Data Fetching
$today = date('Y-m-d');
$summary = $conn->query("SELECT SUM(total_amount) as total, SUM(credit_amount) as credit FROM daily_sales WHERE sale_date = '$today'")->fetch();
$products = $conn->query("SELECT * FROM products")->fetchAll();
?>

<div class="container-fluid p-4" style="background: #f8f9fa; min-height: 100vh;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center">
            <button class="btn btn-primary me-3" id="menu-toggle">
                <i class="fas fa-bars"></i>
            </button>
            <h2 class="fw-bold text-primary mb-0">Al-Madina Petroleum Dashboard</h2>
        </div>
        <span class="badge bg-white text-dark shadow-sm p-2 border">Today: <?= date('d M, Y') ?></span>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 p-3 bg-primary text-white">
                <small>Today's Total Sale</small>
                <h3 class="fw-bold">RS <?= number_format($summary['total'] ?? 0) ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 p-3 bg-danger text-white">
                <small>Today's Credit (Udhaar)</small>
                <h3 class="fw-bold">RS <?= number_format($summary['credit'] ?? 0) ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 p-3 bg-success text-white">
                <small>Cash in Hand</small>
                <h3 class="fw-bold">RS <?= number_format(($summary['total'] - $summary['credit']) ?? 0) ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 p-3 bg-info text-white">
                <small>Active Nozzles</small>
                <h3 class="fw-bold">8</h3>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm p-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="fas fa-gas-pump me-2 text-warning"></i>Current Stock Status</h5>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Quantity (Ltrs)</th>
                                <th>Status</th>
                                <th>Invoice</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($products as $p): ?>
                            <tr>
                                <td><?= $p['name'] ?></td>
                                <td class="fw-bold"><?= number_format($p['stock_qty']) ?> Ltrs</td>
                                <td>
                                    <div class="progress" style="height: 10px;">
                                        <div class="progress-bar bg-info" style="width: 70%;"></div>
                                    </div>
                                </td>
                                <td>
                                    <a href="modules/sales/print_invoice.php?id=<?= $p['id'] ?>" target="_blank" class="btn btn-sm btn-light border shadow-sm">
                                        <i class="fas fa-print text-primary"></i> Print
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 bg-white mb-4">
                <h5 class="fw-bold text-primary mb-3">Bank Summary</h5>
                <ul class="list-group list-group-flush small">
                    <li class="list-group-item d-flex justify-content-between"><span>ABL Amanat</span> <b>RS 0</b></li>
                    <li class="list-group-item d-flex justify-content-between"><span>ABL Sales</span> <b>RS 0</b></li>
                    <li class="list-group-item d-flex justify-content-between"><span>HBL</span> <b>RS 0</b></li>
                    <li class="list-group-item d-flex justify-content-between"><span>PSO</span> <b>RS 0</b></li>
                </ul>
            </div>

            <div class="card border-0 shadow-sm p-4 bg-dark text-white">
                <h5 class="fw-bold text-warning mb-3">Cash Counting</h5>
                <div class="small">
                    <div class="d-flex justify-content-between"><span>5000 x 0</span> <span>0</span></div>
                    <div class="d-flex justify-content-between border-bottom pb-1 mb-1"><span>1000 x 0</span> <span>0</span></div>
                    <h6 class="text-end text-warning mt-2">Total Cash: RS 0</h6>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('menu-toggle').addEventListener('click', function() {
        var sidebar = document.getElementById('sidebar'); // Ensure your sidebar ID is 'sidebar'
        if (sidebar) {
            sidebar.classList.toggle('d-none'); // Agar 'd-none' class use ho rahi hai toggle karne ke liye
        }
    });
</script>

<?php include 'includes/footer.php'; ?>