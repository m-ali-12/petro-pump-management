<?php 
require_once 'config.php';
require_once 'includes/db_connect.php';
require_once 'includes/header.php'; 

// Filter Logic: User jo bhi select karega uske mutabiq data aaye ga
$filter = $_GET['filter'] ?? 'today';

if ($filter == 'weekly') {
    $condition = "YEARWEEK(sale_date, 1) = YEARWEEK(CURDATE(), 1)";
    $display_title = "This Week's Overview";
} elseif ($filter == 'monthly') {
    $condition = "MONTH(sale_date) = MONTH(CURDATE()) AND YEAR(sale_date) = YEAR(CURDATE())";
    $display_title = "This Month's Overview";
} elseif ($filter == 'yearly') {
    $condition = "YEAR(sale_date) = YEAR(CURDATE())";
    $display_title = "This Year's Overview";
} else {
    $condition = "sale_date = CURDATE()";
    $display_title = "Today's Overview";
}

// Stats Query: Sales, Credit aur Ltrs filter ke mutabiq nikalna
$stats_query = "SELECT SUM(total_amount) as total_sale, SUM(credit_amount) as total_credit, SUM(total_litres) as total_ltr 
                FROM daily_sales WHERE $condition";
$res = $conn->query($stats_query)->fetch();

$total_sale = $res['total_sale'] ?? 0;
$total_credit = $res['total_credit'] ?? 0;
$total_ltr = $res['total_ltr'] ?? 0;
$cash_in_hand = $total_sale - $total_credit;

// Recent Sales (Invoices) - 5 latest entries
$recent_sales = $conn->query("SELECT s.*, p.name FROM daily_sales s JOIN products p ON s.product_id = p.id ORDER BY s.id DESC LIMIT 5")->fetchAll();

// Stock Status
$stocks = $conn->query("SELECT name, stock_qty FROM products")->fetchAll();
?>

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-primary">Al-Madina Petroleum Dashboard</h2>
            <p class="text-muted mb-0"><?= $display_title ?> (<?= date('d M, Y') ?>)</p>
        </div>
        <form method="GET" class="d-flex gap-2">
            <select name="filter" class="form-select shadow-sm" style="width: 200px;" onchange="this.form.submit()">
                <option value="today" <?= $filter == 'today' ? 'selected' : '' ?>>Today</option>
                <option value="weekly" <?= $filter == 'weekly' ? 'selected' : '' ?>>This Week</option>
                <option value="monthly" <?= $filter == 'monthly' ? 'selected' : '' ?>>This Month</option>
                <option value="yearly" <?= $filter == 'yearly' ? 'selected' : '' ?>>This Year</option>
            </select>
        </form>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 bg-primary text-white shadow-sm p-4">
                <h6>Total Sale (<?= ucfirst($filter) ?>)</h6>
                <h2 class="fw-bold">RS <?= number_format($total_sale) ?></h2>
                <small><?= number_format($total_ltr, 2) ?> Litres Sold</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 bg-danger text-white shadow-sm p-4">
                <h6>Credit (Udhaar)</h6>
                <h2 class="fw-bold">RS <?= number_format($total_credit) ?></h2>
                <small>Total Outstanding Balance</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 bg-success text-white shadow-sm p-4">
                <h6>Cash in Hand</h6>
                <h2 class="fw-bold">RS <?= number_format($cash_in_hand) ?></h2>
                <small>Actual Cash Received</small>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm p-4">
                <h5 class="fw-bold mb-3"><i class="fas fa-file-invoice me-2 text-primary"></i>Recent Sales</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Product</th>
                                <th>Amount</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent_sales as $sale): ?>
                            <tr>
                                <td>#<?= $sale['id'] ?></td>
                                <td><?= $sale['name'] ?></td>
                                <td class="fw-bold">RS <?= number_format($sale['total_amount']) ?></td>
                                <td><a href="print_invoice.php?id=<?= $sale['id'] ?>" class="btn btn-outline-primary btn-sm"><i class="fas fa-print"></i> Print</a></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4">
                <h5 class="fw-bold mb-3"><i class="fas fa-gas-pump me-2 text-warning"></i>Stock Status</h5>
                <?php foreach($stocks as $stock): 
                    $pct = ($stock['stock_qty'] / 25000) * 100;
                ?>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span><?= $stock['name'] ?></span>
                        <span class="fw-bold"><?= number_format($stock['stock_qty']) ?> Ltr</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-info" style="width: <?= $pct ?>%"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>