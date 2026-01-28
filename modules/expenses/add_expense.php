<?php 
require_once '../../config.php';
require_once '../../includes/db_connect.php';
require_once '../../includes/header.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $detail = $_POST['expense_detail'];
    $amount = $_POST['amount'];
    $date = $_POST['expense_date'];

    $sql = "INSERT INTO expenses (expense_detail, amount, expense_date) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute([$detail, $amount, $date])) {
        echo "<div class='alert alert-success'>Kharcha save ho gaya!</div>";
    }
}
?>

<div class="container p-4">
    <div class="card shadow-sm border-0 p-4">
        <h4 class="fw-bold text-danger mb-4"><i class="fas fa-money-bill-wave me-2"></i>Add New Expense</h4>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Expense Detail (e.g. Electricity Bill, Staff Salary)</label>
                <input type="text" name="expense_detail" class="form-control" required placeholder="Detail likhein...">
            </div>
            <div class="mb-3">
                <label class="form-label">Amount (RS)</label>
                <input type="number" name="amount" class="form-control" required placeholder="0.00">
            </div>
            <div class="mb-3">
                <label class="form-label">Date</label>
                <input type="date" name="expense_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>
            <button type="submit" class="btn btn-danger w-100 py-2 fw-bold">SAVE EXPENSE</button>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>