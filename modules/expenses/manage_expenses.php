<?php include '../../includes/header.php'; ?>
<div class="container p-4">
    <div class="card card-custom p-4 shadow-sm">
        <h4 class="text-danger"><i class="fas fa-minus-circle"></i> Add Direct Expense</h4>
        <form action="save_expense.php" method="POST">
            <div class="mb-3">
                <label>Expense Detail (e.g. Electricity, Staff Salary)</label>
                <input type="text" name="detail" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Amount (RS)</label>
                <input type="number" name="amount" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-danger">Record Expense</button>
        </form>
    </div>
</div>
<?php include '../../includes/footer.php'; ?>