<?php 
include '../includes/db_connect.php'; 
include '../includes/header.php'; 

// Filter Logic (Daily, Monthly, Yearly)
$filter = isset($_GET['range']) ? $_GET['range'] : 'daily';
$date_query = "CURDATE()"; // Default today

if($filter == 'monthly') $date_query = "MONTH(sale_date) = MONTH(CURDATE()) AND YEAR(sale_date) = YEAR(CURDATE())";
if($filter == 'yearly') $date_query = "YEAR(sale_date) = YEAR(CURDATE())";

// Fetch Summary Data
$sql = "SELECT 
            SUM(total_amount) as revenue, 
            SUM(total_litres) as litres,
            SUM(credit_amount) as total_credit,
            (SELECT SUM(amount) FROM expenses WHERE $date_query) as total_expenses
        FROM daily_sales 
        WHERE $date_query";
$stmt = $conn->query($sql);
$data = $stmt->fetch();

$revenue = $data['revenue'] ?? 0;
$expenses = $data['total_expenses'] ?? 0;
$profit = $revenue - ($data['litres'] * 270) - $expenses; // Assuming 270 as average purchase cost
?>

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4><i class="fas fa-chart-pie text-primary"></i> Profit & Loss Analysis</h4>
        <div class="btn-group shadow-sm">
            <a href="?range=daily" class="btn btn-outline-primary <?= $filter=='daily'?'active':'' ?>">Daily</a>
            <a href="?range=monthly" class="btn btn-outline-primary <?= $filter=='monthly'?'active':'' ?>">Monthly</a>
            <a href="?range=yearly" class="btn btn-outline-primary <?= $filter=='yearly'?'active':'' ?>">Yearly</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-3">
            <div class="card card-custom p-3 border-bottom border-4 border-success">
                <small class="text-muted">Total Revenue (Sales)</small>
                <h3 class="fw-bold">Rs. <?= number_format($revenue) ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-custom p-3 border-bottom border-4 border-danger">
                <small class="text-muted">Direct Expenses</small>
                <h3 class="fw-bold">Rs. <?= number_format($expenses) ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-custom p-3 border-bottom border-4 border-warning">
                <small class="text-muted">Pending Credit (Udhaar)</small>
                <h3 class="fw-bold">Rs. <?= number_format($data['total_credit'] ?? 0) ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-custom p-3 bg-primary text-white">
                <small>Estimated Net Profit</small>
                <h3 class="fw-bold">Rs. <?= number_format($profit) ?></h3>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>