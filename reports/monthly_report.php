<?php 
include '../includes/db_connect.php'; 
include '../includes/header.php'; 

// Mahina aur Saal select karne ka logic
$selected_month = $_GET['month'] ?? date('m');
$selected_year = $_GET['year'] ?? date('Y');

// Monthly Day-by-Day Query
$sql = "SELECT 
            sale_date, 
            SUM(total_litres) as daily_litres, 
            SUM(total_amount) as daily_revenue, 
            SUM(cash_collected) as daily_cash, 
            SUM(credit_amount) as daily_credit 
        FROM daily_sales 
        WHERE MONTH(sale_date) = :month AND YEAR(sale_date) = :year 
        GROUP BY sale_date 
        ORDER BY sale_date ASC";

$stmt = $conn->prepare($sql);
$stmt->execute(['month' => $selected_month, 'year' => $selected_year]);
$monthly_data = $stmt->fetchAll();

// Monthly Totals calculate karne ke liye variables
$total_m_litres = 0;
$total_m_revenue = 0;
$total_m_cash = 0;
$total_m_credit = 0;
?>

<div class="container-fluid p-4">
    <div class="card card-custom p-4 mb-4 border-0 shadow">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="text-primary fw-bold"><i class="fas fa-calendar-check me-2"></i>Detailed Monthly Report</h4>
            
            <form class="d-flex gap-2">
                <select name="month" class="form-select form-select-sm">
                    <?php for($m=1; $m<=12; $m++) {
                        $monthName = date('F', mktime(0, 0, 0, $m, 1));
                        echo "<option value='$m' ".($selected_month==$m?'selected':'').">$monthName</option>";
                    } ?>
                </select>
                <input type="number" name="year" class="form-control form-select-sm" value="<?= $selected_year ?>" style="width: 100px;">
                <button type="submit" class="btn btn-primary btn-sm">Show</button>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle text-center">
                <thead class="table-primary">
                    <tr>
                        <th>Date</th>
                        <th>Total Litres Sold</th>
                        <th>Revenue (RS)</th>
                        <th>Cash Received</th>
                        <th>Credit (Udhaar)</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($monthly_data as $row): 
                        $total_m_litres += $row['daily_litres'];
                        $total_m_revenue += $row['daily_revenue'];
                        $total_m_cash += $row['daily_cash'];
                        $total_m_credit += $row['daily_credit'];
                    ?>
                    <tr>
                        <td><?= date('d-M-Y', strtotime($row['sale_date'])) ?></td>
                        <td><?= number_format($row['daily_litres'], 2) ?></td>
                        <td><?= number_format($row['daily_revenue']) ?></td>
                        <td class="text-success fw-bold"><?= number_format($row['daily_cash']) ?></td>
                        <td class="text-danger"><?= number_format($row['daily_credit']) ?></td>
                        <td><span class="badge bg-success">Settled</span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot class="table-dark">
                    <tr>
                        <th>Monthly Total:</th>
                        <th><?= number_format($total_m_litres, 2) ?> Ltrs</th>
                        <th>Rs. <?= number_format($total_m_revenue) ?></th>
                        <th>Rs. <?= number_format($total_m_cash) ?></th>
                        <th class="text-warning">Rs. <?= number_format($total_m_credit) ?></th>
                        <th>-</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    
    <div class="text-end mb-5">
        <button onclick="window.print()" class="btn btn-secondary"><i class="fas fa-print me-2"></i>Print Monthly Statement</button>
    </div>
</div>

<?php include '../includes/footer.php'; ?>