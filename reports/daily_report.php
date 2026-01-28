<?php 
include '../includes/db_connect.php'; 
include '../includes/header.php'; 

$start_date = $_GET['from'] ?? date('Y-m-01');
$end_date = $_GET['to'] ?? date('Y-m-d');

$sql = "SELECT s.*, p.name as prod_name 
        FROM daily_sales s 
        JOIN products p ON s.product_id = p.id 
        WHERE sale_date BETWEEN :start AND :end 
        ORDER BY sale_date DESC";
$stmt = $conn->prepare($sql);
$stmt->execute(['start' => $start_date, 'end' => $end_date]);
$reports = $stmt->fetchAll();
?>

<div class="container-fluid p-4">
    <div class="card card-custom p-4 mb-4">
        <form class="row g-3 align-items-end">
            <div class="col-md-4">
                <label>From Date</label>
                <input type="date" name="from" class="form-control" value="<?= $start_date ?>">
            </div>
            <div class="col-md-4">
                <label>To Date</label>
                <input type="date" name="to" class="form-control" value="<?= $end_date ?>">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary-custom w-100">Filter Multi-Year Data</button>
            </div>
        </form>
    </div>

    <div class="table-container shadow-sm">
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Date</th>
                    <th>Product</th>
                    <th>Open Reading</th>
                    <th>Close Reading</th>
                    <th>Litres</th>
                    <th>Rate</th>
                    <th>Total Amount</th>
                    <th>Cash</th>
                    <th>Credit</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($reports as $row): ?>
                <tr>
                    <td><?= $row['sale_date'] ?></td>
                    <td><?= $row['prod_name'] ?></td>
                    <td><?= $row['opening_reading'] ?></td>
                    <td><?= $row['closing_reading'] ?></td>
                    <td><?= number_format($row['total_litres'], 2) ?></td>
                    <td><?= $row['rate_per_litre'] ?></td>
                    <td class="fw-bold"><?= number_format($row['total_amount']) ?></td>
                    <td class="text-success"><?= number_format($row['cash_collected']) ?></td>
                    <td class="text-danger"><?= number_format($row['credit_amount']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>