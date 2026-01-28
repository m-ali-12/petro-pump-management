<?php 
require_once '../../config.php';
require_once '../../includes/db_connect.php';
require_once '../../includes/header.php'; 

// Database se customers ka record uthana
$query = "SELECT * FROM credit_ledger ORDER BY entry_date DESC";
$stmt = $conn->query($query);
$records = $stmt->fetchAll();
?>

<div class="container-fluid p-4">
    <div class="card shadow-sm border-0 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-primary">Customer & Bank Ledger</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addEntry">
                <i class="fas fa-plus-circle"></i> New Entry
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Date</th>
                        <th>Name (Customer/Bank)</th>
                        <th>Vehicle/Detail</th>
                        <th>Debit (Udhaar)</th>
                        <th>Credit (Wapsi)</th>
                        <th>Balance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($records) > 0): foreach($records as $row): ?>
                    <tr>
                        <td><?= date('d-m-Y', strtotime($row['entry_date'])) ?></td>
                        <td><?= $row['customer_name'] ?></td>
                        <td><?= $row['vehicle_no'] ?></td>
                        <td class="text-danger fw-bold"><?= number_format($row['debit']) ?></td>
                        <td class="text-success fw-bold"><?= number_format($row['credit']) ?></td>
                        <td class="fw-bold"><?= number_format($row['balance']) ?></td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="6" class="text-center text-muted">No records found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>