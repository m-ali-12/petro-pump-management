<?php 
require_once '../config.php';
require_once '../includes/db_connect.php';
require_once '../includes/header.php'; 

// Database se bank deposits fetch karna
$query = "SELECT bank_name, SUM(amount) as total_amt FROM bank_deposits GROUP BY bank_name";
$stmt = $conn->query($query);
$bank_summary = $stmt->fetchAll();

$history_query = "SELECT * FROM bank_deposits ORDER BY deposit_date DESC LIMIT 50";
$history_stmt = $conn->query($history_query);
$history = $history_stmt->fetchAll();
?>

<div class="container-fluid p-4">
    <h4 class="fw-bold text-primary mb-4"><i class="fas fa-university me-2"></i>Bank Deposit Reports</h4>

    <div class="row g-3 mb-4">
        <?php foreach($bank_summary as $bank): ?>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 p-3 bg-white border-start border-primary border-4">
                <small class="text-muted fw-bold"><?= $bank['bank_name'] ?></small>
                <h4 class="fw-bold mb-0">RS <?= number_format($bank['total_amt']) ?></h4>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="card shadow-sm border-0 p-4">
        <h5 class="fw-bold mb-3 text-secondary">Recent Deposits History</h5>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Bank Name</th>
                        <th>Amount Deposited</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($history)): foreach($history as $row): ?>
                    <tr>
                        <td><?= date('d-M-Y', strtotime($row['deposit_date'])) ?></td>
                        <td class="fw-bold"><?= $row['bank_name'] ?></td>
                        <td class="text-success fw-bold">RS <?= number_format($row['amount']) ?></td>
                        <td><span class="badge bg-success">Deposited</span></td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="4" class="text-center">No bank data found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>