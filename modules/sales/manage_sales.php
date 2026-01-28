<?php 
require_once '../../config.php';
require_once '../../includes/db_connect.php';
require_once '../../includes/header.php'; 

// Products fetch karna taake dropdown mein nazar aayein
$products = $conn->query("SELECT * FROM products")->fetchAll();
?>

<div class="container-fluid p-4">
    <form action="process_sale.php" method="POST">
        <div class="row">
            <div class="col-md-8">
                <div class="card shadow-sm border-0 p-4 mb-4">
                    <h4 class="fw-bold text-primary mb-4 border-bottom pb-2">
                        <i class="fas fa-file-invoice me-2"></i>Daily Sales Entry
                    </h4>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Select Product / Nozzle</label>
                            <select name="product_id" id="product_select" class="form-select" required onchange="updateRate()">
                                <option value="">-- Select --</option>
                                <?php foreach($products as $p): ?>
                                    <option value="<?= $p['id'] ?>" data-rate="<?= $p['sale_rate'] ?>"><?= $p['name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Date</label>
                            <input type="date" name="sale_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>

                        <div class="col-md-6 mt-4">
                            <label class="small text-muted">Opening Reading</label>
                            <input type="number" step="0.001" name="opening" id="opening" class="form-control form-control-lg" oninput="calculateSales()" required>
                        </div>
                        <div class="col-md-6 mt-4">
                            <label class="small text-muted">Closing Reading</label>
                            <input type="number" step="0.001" name="closing" id="closing" class="form-control form-control-lg" oninput="calculateSales()" required>
                        </div>

                        <div class="col-md-4 mt-3">
                            <label class="small fw-bold">Total Litres Sold</label>
                            <input type="text" id="total_litres" name="litres" class="form-control bg-light fw-bold" readonly>
                        </div>
                        <div class="col-md-4 mt-3">
                            <label class="small fw-bold">Rate (RS)</label>
                            <input type="text" id="current_rate" name="rate" class="form-control bg-light fw-bold" readonly>
                        </div>
                        <div class="col-md-4 mt-3">
                            <label class="small fw-bold text-primary">Total Amount (RS)</label>
                            <input type="text" id="total_amount" name="amount" class="form-control bg-primary text-white fw-bold" readonly>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0 p-4">
                    <h5 class="fw-bold text-secondary mb-3"><i class="fas fa-university me-2"></i>Bank Deposits / Recovery</h5>
                    <div class="row g-2">
                        <div class="col-md-3">
                            <label class="small">ABL Amanat</label>
                            <input type="number" name="bank[ABL_A]" class="form-control" placeholder="0">
                        </div>
                        <div class="col-md-3">
                            <label class="small">ABL Sales</label>
                            <input type="number" name="bank[ABL_S]" class="form-control" placeholder="0">
                        </div>
                        <div class="col-md-3">
                            <label class="small">HBL</label>
                            <input type="number" name="bank[HBL]" class="form-control" placeholder="0">
                        </div>
                        <div class="col-md-3">
                            <label class="small">PSO</label>
                            <input type="number" name="bank[PSO]" class="form-control" placeholder="0">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0 p-4 bg-dark text-white">
                    <h5 class="fw-bold text-warning mb-4"><i class="fas fa-coins me-2"></i>Cash Counting</h5>
                    <?php 
                    $notes = [5000, 1000, 500, 100, 50, 20, 10, 5];
                    foreach($notes as $note): ?>
                        <div class="d-flex align-items-center mb-2">
                            <span class="w-25 small"><?= $note ?> x</span>
                            <input type="number" class="form-control form-control-sm note-input" data-note="<?= $note ?>" oninput="calculateCash()" placeholder="Qty">
                        </div>
                    <?php endforeach; ?>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span class="fw-bold">Total Cash:</span>
                        <span class="fw-bold text-warning fs-5" id="grand_cash">0</span>
                    </div>
                    <input type="hidden" name="cash_received" id="cash_received_input">
                </div>
                
                <button type="submit" class="btn btn-primary w-100 mt-4 py-3 fw-bold shadow">
                    <i class="fas fa-save me-2"></i>SAVE DAILY RECORD
                </button>
            </div>
        </div>
    </form>
</div>

<script>
function updateRate() {
    const select = document.getElementById('product_select');
    const rate = select.options[select.selectedIndex].getAttribute('data-rate');
    document.getElementById('current_rate').value = rate || 0;
    calculateSales();
}

function calculateSales() {
    const open = parseFloat(document.getElementById('opening').value) || 0;
    const close = parseFloat(document.getElementById('closing').value) || 0;
    const rate = parseFloat(document.getElementById('current_rate').value) || 0;
    
    const litres = close - open;
    const total = litres * rate;
    
    document.getElementById('total_litres').value = litres.toFixed(2);
    document.getElementById('total_amount').value = total.toFixed(2);
}

function calculateCash() {
    let grandTotal = 0;
    document.querySelectorAll('.note-input').forEach(input => {
        const qty = parseInt(input.value) || 0;
        const note = parseInt(input.dataset.note);
        grandTotal += qty * note;
    });
    document.getElementById('grand_cash').innerText = grandTotal.toLocaleString();
    document.getElementById('cash_received_input').value = grandTotal;
}
</script>

<?php include '../../includes/footer.php'; ?>