<?php 
require_once '../../config.php';
require_once '../../includes/db_connect.php';
require_once '../../includes/header.php'; 

// Database se stock uthayein
$stmt = $conn->query("SELECT * FROM products");
$stocks = $stmt->fetchAll();
?>

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-primary"><i class="fas fa-boxes me-2"></i>Tank & Inventory Management</h4>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStockModal">
            <i class="fas fa-plus"></i> Add Purchase (Tank Fill)
        </button>
    </div>

    <div class="row g-4">
        <?php foreach($stocks as $item): 
            // Tank capacity calculation (Assuming 25,000L max for design)
            $percentage = ($item['stock_qty'] / 25000) * 100;
            $color = ($percentage < 20) ? 'bg-danger' : 'bg-info';
        ?>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 text-center">
                <i class="fas fa-database fa-3x mb-3 text-secondary"></i>
                <h5 class="fw-bold"><?= $p['name'] ?></h5>
                <h2 class="text-dark"><?= number_format($item['stock_qty']) ?> <small>Ltrs</small></h2>
                
                <div class="progress mt-3" style="height: 20px; border-radius: 10px;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated <?= $color ?>" 
                         role="progressbar" style="width: <?= $percentage ?>%">
                        <?= round($percentage) ?>%
                    </div>
                </div>
                <p class="mt-2 text-muted small">Current Sale Price: RS <?= $item['sale_rate'] ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>