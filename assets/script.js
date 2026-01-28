// Function for Auto Calculation of Sales
function calculateFuelSale() {
    const openReading = parseFloat(document.getElementById('opening_reading').value) || 0;
    const closeReading = parseFloat(document.getElementById('closing_reading').value) || 0;
    const rate = parseFloat(document.getElementById('rate').value) || 0;
    const cashReceived = parseFloat(document.getElementById('cash_received').value) || 0;

    // 1. Calculate Litres
    const totalLitres = closeReading - openReading;
    if(totalLitres < 0) {
        document.getElementById('total_litres').classList.add('text-danger');
    } else {
        document.getElementById('total_litres').classList.remove('text-danger');
    }

    // 2. Calculate Total Amount
    const totalAmount = totalLitres * rate;

    // 3. Calculate Credit/Balance
    const creditAmount = totalAmount - cashReceived;

    // Update UI
    document.getElementById('total_litres').value = totalLitres.toFixed(3);
    document.getElementById('total_amount').value = totalAmount.toFixed(2);
    document.getElementById('credit_amount').value = creditAmount.toFixed(2);
}

// Function for Cash Denominations (As seen in your image)
function calculateCashTotal() {
    let total = 0;
    const notes = [5000, 1000, 500, 100, 50, 20, 10, 5];
    
    notes.forEach(note => {
        const qty = document.getElementById('note_' + note).value || 0;
        total += qty * note;
    });
    
    document.getElementById('grand_cash_total').innerText = total.toLocaleString();
}