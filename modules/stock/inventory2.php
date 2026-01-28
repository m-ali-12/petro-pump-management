<?php 
require_once '../../config.php';
require_once '../../includes/db_connect.php';
require_once '../../includes/header.php'; 

// 1. Stock Update Logic (Add Purchase)
if (isset($_POST['update_stock'])) {
    $p_id = $_POST['product_id'];
    $new_qty = $_POST['quantity'];
    
    // Database mein stock barhana
    $update = $conn->prepare("UPDATE products SET stock_qty = stock_qty + ? WHERE id = ?");
    if($update->execute([$new_qty, $p_id])) {
        echo "<script>alert('Stock Updated Successfully!'); window.location='inventory.php';</script>";
    }
}

// 2. Database se stock uthayein
$stocks = $conn->query("SELECT * FROM products")->fetchAll();
?>

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-primary"><i class="fas fa-boxes me-2"></i>Tank & Inventory Management</h4>
        <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addStockModal">
            <i class="fas fa-plus-circle me-1"></i> Add Purchase (Tank Fill)
        </button>
    </div>

    <div class="row g-4">
        <?php foreach($stocks as $item): 
            $percentage = ($item['stock_qty'] / 25000) * 100;
            $color = ($percentage < 20) ? 'bg-danger' : 'bg-info';
        ?>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 text-center">
                <i class="fas fa-database fa-3x mb-3 text-secondary"></i>
                <h5 class="fw-bold text-uppercase"><?= $item['name'] ?></h5>
                <h2 class="text-dark fw-bold"><?= number_format($item['stock_qty']) ?> <small>Ltrs</small></h2>
                
                <div class="progress mt-3" style="height: 20px; border-radius: 10px;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated <?= $color ?>" 
                         role="progressbar" style="width: <?= $percentage ?>%">
                        <?= round($percentage) ?>%
                    </div>
                </div>
                <p class="mt-2 text-muted small">Current Sale Price: RS <?= number_format($item['sale_rate'], 2) ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="modal fade" id="addStockModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" method="POST">
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title">Add New Stock (Purchase)</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
            <label class="form-label">Select Product</label>
            <select name="product_id" class="form-select" required>
                <?php foreach($stocks as $item): ?>
                    <option value="<?= $item['id'] ?>"><?= $item['name'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Quantity to Add (Litres)</label>
            <input type="number" name="quantity" class="form-control" placeholder="e.g. 5000" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" name="update_stock" class="btn btn-success">Update Stock</button>
      </div>
    </form>
  </div>
</div>

<?php include '../../includes/footer.php'; ?>