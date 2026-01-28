<?php 
require_once '../../config.php';
require_once '../../includes/db_connect.php';
require_once '../../includes/header.php'; 

// Database se saari sales uthana
$sales = $conn->query("SELECT s.*, p.name as product_name FROM daily_sales s JOIN products p ON s.product_id = p.id ORDER BY s.sale_date DESC")->fetchAll();
?>

<div class="container-fluid p-4">
    <div class="card shadow-sm border-0 p-4">
        <h4 class="fw-bold text-primary mb-4"><i class="fas fa-history me-2"></i>Sales History</h4>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Date</th>
                        <th>Product</th>
                        <th>Litres</th>
                        <th>Amount</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($sales)): foreach($sales as $s): ?>
                    <tr>
                        <td><?= date('d-m-Y', strtotime($s['sale_date'])) ?></td>
                        <td><?= $s['product_name'] ?></td>
                        <td><?= number_format($s['total_litres'], 2) ?></td>
                        <td class="fw-bold">RS <?= number_format($s['total_amount']) ?></td>
                        <td>
                            <a href="print_invoice.php?id=<?= $s['id'] ?>" target="_blank" class="btn btn-sm btn-primary">
                                <i class="fas fa-print"></i> Print Invoice
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="5" class="text-center py-4">Koi record nahi mila. Pehle Daily Sale enter karein.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>