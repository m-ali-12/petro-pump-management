<?php 
include '../../includes/db_connect.php'; 
include '../../includes/header.php'; 

// Fetch current stock from DB
$stmt = $conn->query("SELECT * FROM products");
$stocks = $stmt->fetchAll();
?>

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between mb-4">
        <h4><i class="fas fa-boxes text-primary"></i> Stock Management</h4>
        <button class="btn btn-success btn-sm"><i class="fas fa-plus"></i> Add Purchase/Tank Fill</button>
    </div>

    <div class="row">
        <?php foreach($stocks as $item): ?>
        <div class="col-md-4">
            <div class="card card-custom p-3 border-start border-4 border-primary">
                <h6><?php echo $item['name']; ?></h6>
                <h3 class="fw-bold"><?php echo number_format($item['stock_qty'], 2); ?> Ltrs</h3>
                <div class="progress mt-2" style="height: 10px;">
                    <div class="progress-bar bg-info" style="width: 75%"></div>
                </div>
                <small class="text-muted mt-2">Sale Price: Rs. <?php echo $item['sale_rate']; ?></small>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>