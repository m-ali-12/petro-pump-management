<?php 
require_once '../../config.php';
require_once '../../includes/db_connect.php';
require_once '../../includes/header.php'; 

// Customers ka data fetch karna
$customers = $conn->query("SELECT * FROM credit_ledger ORDER BY entry_date DESC")->fetchAll();
?>

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-primary"><i class="fas fa-users-cog me-2"></i>Credit Customers / Bank Ledger</h4>
        <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#addCredit">
            <i class="fas fa-plus"></i> Add New Credit Entry
        </button>
    </div>

    <div class="card border-0 shadow-sm p-4">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Customer / Bank Name</th>
                    <th>Description</th>
                    <th>Debit (Amount)</th>
                    <th>Credit (Received)</th>
                    <th>Balance</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($customers)): ?>
                    <tr><td colspan="6" class="text-center text-muted">No credit records found.</td></tr>
                <?php else: foreach($customers as $c): ?>
                <tr>
                    <td><?= date('d-M-y', strtotime($c['entry_date'])) ?></td>
                    <td class="fw-bold"><?= $c['customer_name'] ?></td>
                    <td class="small"><?= $c['vehicle_no'] ?></td>
                    <td class="text-danger">RS <?= number_format($c['debit']) ?></td>
                    <td class="text-success">RS <?= number_format($c['credit']) ?></td>
                    <td class="fw-bold">RS <?= number_format($c['balance']) ?></td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>