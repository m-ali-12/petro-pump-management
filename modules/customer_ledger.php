<?php 
include '../../includes/db_connect.php'; 
include '../../includes/header.php'; 
?>

<div class="container-fluid p-4">
    <div class="card card-custom shadow-sm overflow-hidden">
        <div class="bg-primary p-3 text-white d-flex justify-content-between">
            <h5 class="mb-0">Customer Credit Ledger (Khata)</h5>
            <input type="text" placeholder="Search Customer..." class="form-control form-control-sm w-25">
        </div>
        <div class="table-responsive p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>Date</th>
                        <th>Customer Name</th>
                        <th>Vehicle No.</th>
                        <th>Description</th>
                        <th>Debit (Udhaar)</th>
                        <th>Credit (Wapsi)</th>
                        <th>Balance</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>2024-05-20</td>
                        <td>Al-Makkah Transport</td>
                        <td>LZ-450</td>
                        <td>Diesel 200L</td>
                        <td class="text-danger">58,000</td>
                        <td>0</td>
                        <td class="fw-bold">58,000</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>