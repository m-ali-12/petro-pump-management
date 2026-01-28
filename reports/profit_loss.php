<?php 
require_once '../config.php';
require_once '../includes/db_connect.php';
require_once '../includes/header.php'; 

// Mahine ka filter (Default: Current Month)
$month = isset($_GET['month']) ? $_GET['month'] : date('m');
$year = isset($_GET['year']) ? $_GET['year'] : date('Y');

// 1. Total Sales & Credit Calculation
$sales_query = $conn->prepare("SELECT SUM(total_amount) as total_revenue, SUM(total_litres) as total_litres FROM daily_sales WHERE MONTH(sale_date) = ? AND YEAR(sale_date) = ?");
$sales_query->execute([$month, $year]);
$sales_data = $sales_query->fetch();

// 2. Expenses Calculation (Kharchay)
$exp_query = $conn->prepare("SELECT SUM(amount) as total_expenses FROM expenses WHERE MONTH(expense_date) = ? AND YEAR(expense_date) = ?");
$exp_query->execute([$month, $year]);
$expenses = $exp_query->fetch();

// Net Profit Calculation (Simple Logic: Revenue - Expenses)
$net_profit = $sales_data['total_revenue'] - ($expenses['total_expenses'] ?? 0);
?>

<div class="container-fluid p-4">
    <div class="card shadow-sm border-0 p-4">
        <h4 class="fw-bold text-primary mb-4"><i class="fas fa-chart-line me-2"></i>Monthly Profit & Loss Report</h4>
        
        <form method="GET" class="row g-2 mb-4">
            <div class="col-md-3">
                <select name="month" class="form-select">
                    <?php for($m=1; $m<=12; $m++): ?>
                        <option value="<?= $m ?>" <?= $month == $m ? 'selected' : '' ?>><?= date('F', mktime(0,0,0,$m,1)) ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-dark w-100">Filter</button>
            </div>
        </form>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="card p-4 bg-primary text-white border-0 shadow-sm">
                    <h6>Total Revenue (Sales)</h6>
                    <h2 class="fw-bold">RS <?= number_format($sales_data['total_revenue'] ?? 0) ?></h2>
                    <small><?= number_format($sales_data['total_litres'] ?? 0) ?> Litres Sold</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 bg-danger text-white border-0 shadow-sm">
                    <h6>Total Expenses (Kharchay)</h6>
                    <h2 class="fw-bold">RS <?= number_format($expenses['total_expenses'] ?? 0) ?></h2>
                    <small>Including Bills & Salaries</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 bg-success text-white border-0 shadow-sm">
                    <h6>Estimated Net Profit</h6>
                    <h2 class="fw-bold">RS <?= number_format($net_profit) ?></h2>
                    <small>After deducting expenses</small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>