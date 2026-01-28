<?php 
require_once '../../config.php';
require_once '../../includes/db_connect.php';
require_once '../../includes/header.php'; 

// 1. Stock Update + Auto Expense Logic
if (isset($_POST['update_stock'])) {
    $p_id = $_POST['product_id'];
    $new_qty = $_POST['quantity'];
    $p_amount = $_POST['purchase_amount']; // Jitne paise pay kiye
    $date = date('Y-m-d');

    try {
        // Transaction shuru kar rahe hain taake dono kaam ek saath hon ya koi bhi na ho
        $conn->beginTransaction();

        // Step A: Database mein stock barhana
        $update = $conn->prepare("UPDATE products SET stock_qty = stock_qty + ? WHERE id = ?");
        $update->execute([$new_qty, $p_id]);

        // Step B: Product ka naam nikalna detail ke liye
        $p_name_stmt = $conn->prepare("SELECT name FROM products WHERE id = ?");
        $p_name_stmt->execute([$p_id]);
        $p_name = $p_name_stmt->fetchColumn();

        // Step C: Expenses table mein khud ba khud entry karna
        // Note: Column names 'expense_detail', 'amount', 'expense_date' aapke DB ke mutabiq hain
        $detail = "Fuel Purchase: " . $p_name . " (" . number_format($new_qty) . " Ltrs)";
        $exp_sql = "INSERT INTO expenses (expense_detail, amount, expense_date) VALUES (?, ?, ?)";
        $exp_stmt = $conn->prepare($exp_sql);
        $exp_stmt->execute([$detail, $p_amount, $date]);

        $conn->commit();
        echo "<script>alert('Stock Updated & Expense Added Successfully!'); window.location='inventory.php';</script>";
    } catch (Exception $e) {
        $conn->rollBack();
        die("System Error: " . $e->getMessage());
    }
}

// 2. Database se taza stock uthayein
$stocks = $conn->query("SELECT * FROM products")->fetchAll();
?>

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-primary"><i class="fas fa-boxes me-2"></i>Tank & Inventory Management</h4>
        <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addStockModal">
            <i class="fas fa-plus-circle me-1"></i> Add Purchase (Tanker Fill)
        </button>
    </div>

    <div class="row g-4">
        <?php foreach($stocks as $item): 
            $percentage = ($item['stock_qty'] / 25000) * 100; // 25,000L tank capacity assume ki hai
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
        <h5 class="modal-title">Add New Stock & Record Expense</h5>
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
            <input type="number" name="quantity" class="form-control" placeholder="e.g. 10000" required>
        </div>
        <div class="mb-3">
            <label class="form-label text-danger fw-bold">Total Bill Amount Paid (RS)</label>
            <input type="number" name="purchase_amount" class="form-control border-danger" placeholder="Total amount jo PSO/Company ko di" required>
            <small class="text-muted">Yeh raqam khud ba khud 'Expenses' mein add ho jayegi.</small>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" name="update_stock" class="btn btn-success">Update Stock & Save Expense</button>
      </div>
    </form>
  </div>
</div>

<?php include '../../includes/footer.php'; ?>