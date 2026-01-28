<?php 
require_once '../../config.php';
require_once '../../includes/db_connect.php';
require_once '../../includes/header.php'; 

// 1. Database se data fetch karna
try {
    $query = "SELECT * FROM credit_ledger ORDER BY entry_date DESC";
    $stmt = $conn->query($query);
    $records = $stmt->fetchAll();
} catch (PDOException $e) {
    // Agar table nahi bana hoga to ye error dikhaye ga
    $error_msg = "Table missing! Please run the SQL code in phpMyAdmin.";
}
?>

<div class="container-fluid p-4">
    <div class="card shadow-sm border-0 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold text-primary mb-0">Customer & Bank Ledger</h4>
                <small class="text-muted">Manage your manual sheet credits here</small>
            </div>
            <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addEntry">
                <i class="fas fa-plus-circle me-2"></i>Add New Entry
            </button>
        </div>

        <?php if(isset($error_msg)): ?>
            <div class="alert alert-danger"><?= $error_msg ?></div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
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
                    <?php if(!empty($records)): foreach($records as $row): ?>
                    <tr>
                        <td><?= date('d-m-Y', strtotime($row['entry_date'])) ?></td>
                        <td class="fw-bold text-dark"><?= htmlspecialchars($row['customer_name']) ?></td>
                        <td><?= htmlspecialchars($row['vehicle_no']) ?></td>
                        <td class="text-danger fw-bold">RS <?= number_format($row['debit']) ?></td>
                        <td class="text-success fw-bold">RS <?= number_format($row['credit']) ?></td>
                        <td class="fw-bold bg-light">RS <?= number_format($row['balance']) ?></td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="6" class="text-center py-4 text-muted">No records found. Click 'Add New Entry' to start.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="addEntry" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form action="save_ledger.php" method="POST">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold">Add New Ledger Entry</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Date</label>
                        <input type="date" name="entry_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Customer / Bank Name</label>
                        <input type="text" name="customer_name" class="form-control" placeholder="e.g. ABL Amanat or Bilal Goods" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Vehicle No / Detail</label>
                        <input type="text" name="vehicle_no" class="form-control" placeholder="e.g. LES-1234 or Fuel Bill">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-danger fw-bold">Debit (Udhaar)</label>
                            <input type="number" step="0.01" name="debit" class="form-control border-danger" value="0">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-success fw-bold">Credit (Wapsi)</label>
                            <input type="number" step="0.01" name="credit" class="form-control border-success" value="0">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary px-4 fw-bold">Save Record</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>