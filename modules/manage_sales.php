<?php 
include '../../includes/db_connect.php'; 
include '../../includes/header.php'; 
?>

<div class="container-fluid p-4">
    <div class="row">
        <div class="col-md-8">
            <div class="card card-custom p-4">
                <h4 class="mb-4 text-primary"><i class="fas fa-gas-pump"></i> Daily Sales Entry</h4>
                <form action="process_sale.php" method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Select Nozzle/Product</label>
                            <select name="product_id" id="rate" class="form-select" onchange="calculateFuelSale()">
                                <option value="285.50">Petrol (Super) - Rs. 285.50</option>
                                <option value="295.20">High Speed Diesel - Rs. 295.20</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Date</label>
                            <input type="date" name="sale_date" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Opening Reading</label>
                            <input type="number" step="0.001" id="opening_reading" name="opening" class="form-control" oninput="calculateFuelSale()">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Closing Reading</label>
                            <input type="number" step="0.001" id="closing_reading" name="closing" class="form-control" oninput="calculateFuelSale()">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-success fw-bold">Total Litres</label>
                            <input type="text" id="total_litres" name="litres" class="form-control bg-light" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-primary fw-bold">Total Amount (RS)</label>
                            <input type="text" id="total_amount" name="amount" class="form-control bg-light" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-danger fw-bold">Credit Amount</label>
                            <input type="text" id="credit_amount" name="credit" class="form-control bg-light" readonly>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Cash Received</label>
                            <input type="number" id="cash_received" name="cash" class="form-control border-success" oninput="calculateFuelSale()">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary-custom w-100 mt-4">Save Daily Sale Record</button>
                </form>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-custom p-3 bg-dark text-white">
                <h5><i class="fas fa-money-bill-wave"></i> Cash Counting</h5>
                <hr>
                <?php 
                $notes = [5000, 1000, 500, 100, 50, 20, 10, 5];
                foreach($notes as $note) {
                    echo "<div class='d-flex mb-2 align-items-center'>
                            <span class='w-25'>$note x</span>
                            <input type='number' id='note_$note' class='form-control form-control-sm' oninput='calculateCashTotal()'>
                          </div>";
                }
                ?>
                <div class="mt-3 text-center border-top pt-2">
                    <h6>Grand Total: <span id="grand_cash_total" class="text-warning">0</span> RS</h6>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>