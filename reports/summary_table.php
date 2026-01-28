<?php 
require_once '../../config.php';
require_once '../../includes/db_connect.php';
require_once '../../includes/header.php'; 

$type = $_GET['type'] ?? 'half_year';
$date_limit = ($type == 'half_year') ? '6 MONTH' : '1 YEAR';

// Query: Sales aur Expenses ko mahine ke hisaab se join karna
$query = "SELECT 
            T1.period, 
            T1.ltr, 
            T1.rs, 
            T1.cr,
            IFNULL(T2.total_exp, 0) as expenses
          FROM 
            (SELECT MONTHNAME(sale_date) as period, MONTH(sale_date) as m_num, YEAR(sale_date) as y_num, SUM(total_litres) as ltr, SUM(total_amount) as rs, SUM(credit_amount) as cr 
             FROM daily_sales 
             WHERE sale_date >= DATE_SUB(NOW(), INTERVAL $date_limit) 
             GROUP BY YEAR(sale_date), MONTH(sale_date)) AS T1
          LEFT JOIN 
            (SELECT MONTHNAME(expense_date) as exp_period, YEAR(expense_date) as exp_year, SUM(amount) as total_exp 
             FROM expenses 
             GROUP BY YEAR(expense_date), MONTH(expense_date)) AS T2 
          ON T1.period = T2.exp_period AND T1.y_num = T2.exp_year
          ORDER BY T1.y_num DESC, T1.m_num DESC";

$stmt = $conn->query($query);
$results = $stmt->fetchAll();
?>

<div class="container-fluid p-4">
    <div class="card border-0 shadow-sm p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-primary"><i class="fas fa-chart-bar me-2"></i>Financial Summary Report</h4>
            <div class="btn-group">
                <a href="?type=half_year" class="btn btn-<?= $type == 'half_year' ? 'primary' : 'outline-primary' ?>">6 Months</a>
                <a href="?type=full_year" class="btn btn-<?= $type == 'full_year' ? 'primary' : 'outline-primary' ?>">Full Year</a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Month / Period</th>
                        <th>Litres Sold</th>
                        <th>Gross Revenue (RS)</th>
                        <th>Expenses (Kharche)</th>
                        <th>Credit (Udhaar)</th>
                        <th class="text-end">Net Profit</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($results as $row): 
                        $net_profit = $row['rs'] - $row['expenses'];
                    ?>
                    <tr>
                        <td class="fw-bold"><?= $row['period'] ?></td>
                        <td><?= number_format($row['ltr'], 2) ?> Ltrs</td>
                        <td>RS <?= number_format($row['rs']) ?></td>
                        <td class="text-danger">- RS <?= number_format($row['expenses']) ?></td>
                        <td class="text-warning">RS <?= number_format($row['cr']) ?></td>
                        <td class="text-end fw-bold text-success">RS <?= number_format($net_profit) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../includes/header.php'; ?>