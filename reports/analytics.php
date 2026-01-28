<?php 
include '../includes/db_connect.php'; 
include '../includes/header.php'; 

// Yearly Sales Data for Chart
$year = date('Y');
$chart_query = "SELECT MONTHNAME(sale_date) as month, SUM(total_amount) as total 
                FROM daily_sales 
                WHERE YEAR(sale_date) = :year 
                GROUP BY MONTH(sale_date) ORDER BY MONTH(sale_date)";
$stmt = $conn->prepare($chart_query);
$stmt->execute(['year' => $year]);
$chart_data = $stmt->fetchAll();

$months = []; $totals = [];
foreach($chart_data as $row) {
    $months[] = $row['month'];
    $totals[] = $row['total'];
}
?>

<div class="container-fluid p-4">
    <h4 class="mb-4">Advanced Sales Analytics (<?= $year ?>)</h4>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card card-custom p-4">
                <h5>Monthly Sales Trend</h5>
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-custom p-4">
                <h5>Generate Quick Reports</h5>
                <div class="list-group mt-3">
                    <a href="generate.php?type=half_year" class="list-group-item list-group-item-action"><i class="fas fa-calendar-alt me-2"></i> Half Year Report (6 Months)</a>
                    <a href="generate.php?type=full_year" class="list-group-item list-group-item-action"><i class="fas fa-calendar-check me-2"></i> Full Year Report (12 Months)</a>
                    <a href="generate.php?type=custom" class="list-group-item list-group-item-action"><i class="fas fa-history me-2"></i> Multiple Years Comparison</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('salesChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($months); ?>,
        datasets: [{
            label: 'Total Sales (RS)',
            data: <?php echo json_encode($totals); ?>,
            borderColor: '#003366',
            backgroundColor: 'rgba(0, 51, 102, 0.1)',
            fill: true,
            tension: 0.3
        }]
    }
});
</script>

<?php include '../includes/footer.php'; ?>