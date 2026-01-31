<?php 
$pageTitle = "New Sale";
include 'views/partials/header.php'; 
?>

<div class="container">
    <h2>🛒 New Sale</h2>

    <?php if ($_SESSION['user_role'] === 'Admin'): ?>
        <a href="index.php?controller=Admin&action=dashboard" class="btn btn-secondary mb-3">&larr; Back to Dashboard</a>
        <a href="index.php?controller=Inventory&action=viewSalesHistory" class="btn btn-secondary mb-3">View Sales History</a>
    <?php endif; ?>

    
    <!-- Product selector -->
<div style="margin-bottom: 15px;">
    <select id="product-select">
        <option value="">-- Select Product --</option>
        <?php foreach ($products as $p): ?>
            <option value="<?= $p['id'] ?>" 
                    data-name="<?= htmlspecialchars($p['name']) ?>" 
                    data-price="<?= $p['retail_price'] ?>"
                    data-wholesale="<?= $p['wholesale_price'] ?? 0 ?>"
                    data-min="<?= $p['wholesale_min_qty'] ?? 0 ?>"
                    data-stock="<?= $p['stock_quantity'] ?>">
                <?= htmlspecialchars($p['name']) ?> (Stock: <?= $p['stock_quantity'] ?>)
            </option>
        <?php endforeach; ?>
    </select>
    <input type="number" id="qty-input" min="1" placeholder="Qty" style="width: 80px; margin-left: 10px;">
    <button type="button" onclick="addToCart()">Add to Sale</button>
</div>

    <!-- Messages -->
    <?php if (!empty($_GET['message'])): ?>
        <div class="alert alert-info"><?= htmlspecialchars(urldecode($_GET['message'])) ?></div>
    <?php endif; ?>

    <!-- Cart display -->
    <h3>🛒 Sale Items</h3>
    <table class="table table-striped">
        <thead>
            <tr><th>Product</th><th>Qty</th><th>Price</th><th>Total</th><th>Action</th></tr>
        </thead>
        <tbody id="cart-items"></tbody>
    </table>

    <!-- Customer info -->
    <div class="row mt-3">
        <div class="col-md-6">
            <label>Customer Name</label>
            <input type="text" id="customer-name" class="form-control" value="Walk-in Customer">
        </div>
        <div class="col-md-6">
            <label>Customer Type</label>
            <select id="customer-type" class="form-select">
                <option value="walk-in">Walk-in</option>
                <option value="regular">Regular</option>
            </select>
        </div>
    </div>

    <!-- Payment Section -->
    <div class="card mt-3">
        <div class="card-body">
            <h5>Payment</h5>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="payment_full" id="fullPay" value="1" checked onchange="updateUI()">
                <label class="form-check-label" for="fullPay">
                    Full Payment (₦<span id="cart-total-display">0.00</span>)
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="payment_full" id="partialPay" value="0" onchange="updateUI()">
                <label class="form-check-label" for="partialPay">
                    Partial Payment
                </label>
            </div>
            <div id="partial-section" class="mt-2" style="display:none;">
                <label>Amount Paid (₦)</label>
                <input type="number" step="0.01" id="amount-paid" class="form-control" min="0" value="0" oninput="updateUI()">
                <small id="balance-hint" class="text-danger"></small>
            </div>
        </div>
    </div>

    <!-- Submit -->
    <div class="d-flex justify-content-between align-items-center mt-3">
        <h4>Total: ₦<span id="cart-total">0.00</span></h4>
        <!-- ✅ FINALIZE SALE BUTTON RESTORED -->
        <form id="sale-form" method="POST" action="index.php?controller=Inventory&action=processSale">
            <input type="hidden" name="cart_items" id="cart-items-json">
            <input type="hidden" name="customer_name" id="customer-name-field">
            <input type="hidden" name="customer_type" id="customer-type-field">
            <input type="hidden" name="amount_paid" id="amount-paid-field">
            <input type="hidden" name="payment_full" id="payment-full-field" value="1">
            <button type="submit" class="btn btn-success btn-lg">✅ Finalize Sale</button>
        </form>
    </div>
</div>

<script>
let cart = [];

function getCartTotal() {
    return cart.reduce((sum, item) => sum + (item.quantity * item.unit_price), 0);
}

function updateUI() {
    const total = getCartTotal();
    const isFull = document.getElementById('fullPay').checked;
    
    document.getElementById('cart-total').textContent = total.toFixed(2);
    document.getElementById('cart-total-display').textContent = total.toFixed(2);
    document.getElementById('payment-full-field').value = isFull ? '1' : '0';
    
    const partialSection = document.getElementById('partial-section');
    const amountPaidInput = document.getElementById('amount-paid');
    const balanceHint = document.getElementById('balance-hint');
    
    if (isFull) {
        partialSection.style.display = 'none';
        document.getElementById('amount-paid-field').value = total.toFixed(2);
        balanceHint.textContent = '';
    } else {
        partialSection.style.display = 'block';
        amountPaidInput.max = total;
        const amountPaid = parseFloat(amountPaidInput.value) || 0;
        document.getElementById('amount-paid-field').value = amountPaid.toFixed(2);
        
        const balance = total - amountPaid;
        balanceHint.textContent = balance > 0 ? `Balance: ₦${balance.toFixed(2)}` : '✅ Fully paid';
    }
    
    document.getElementById('cart-items-json').value = JSON.stringify(cart);
    document.getElementById('customer-name-field').value = document.getElementById('customer-name').value;
    document.getElementById('customer-type-field').value = document.getElementById('customer-type').value;
}

function addToCart() {
    // Get DOM elements
    const productSelect = document.getElementById('product-select');
    const quantityInput = document.getElementById('qty-input');
    
    // Validate product selection
    if (!productSelect.value) {
        alert('Please select a product.');
        return;
    }
    
    // Validate quantity
    const quantity = parseInt(quantityInput.value);
    if (isNaN(quantity) || quantity <= 0) {
        alert('Please enter a valid quantity (must be a positive number).');
        return;
    }

    // Get selected option
    const selectedOption = productSelect.options[productSelect.selectedIndex];
    if (selectedOption.disabled) {
        alert('This product cannot be sold (expired or unavailable).');
        return;
    }

    // Extract product data from dataset
    const productId = parseInt(selectedOption.value);
    const productName = selectedOption.text
        .split(' (Stock:')[0]
        .replace(/⚠️.*$/, '')
        .trim();
    const retailPrice = parseFloat(selectedOption.dataset.price);
    const wholesalePrice = parseFloat(selectedOption.dataset.wholesale) || 0;
    const minWholesaleQty = parseInt(selectedOption.dataset.min) || 0;
    const availableStock = parseInt(selectedOption.dataset.stock);

    // Check stock availability
    if (quantity > availableStock) {
        alert(`Not enough stock! Only ${availableStock} unit(s) available.`);
        return;
    }

    // Determine final price (wholesale vs retail)
    let finalPrice = retailPrice;
    if (wholesalePrice > 0 && quantity >= minWholesaleQty) {
        finalPrice = wholesalePrice;
    }

    // Check if product is already in cart
    const existingItemIndex = cart.findIndex(item => item.product_id === productId);
    
    if (existingItemIndex >= 0) {
        // Update quantity if already in cart
        cart[existingItemIndex].quantity += quantity;
    } else {
        // Add new item to cart
        cart.push({
            product_id: productId,
            quantity: quantity,
            unit_price: finalPrice
        });
    }

    // Refresh UI
    renderCart();
    
    // Reset input
    quantityInput.value = '';
    quantityInput.focus();
}

function renderCart() {
    const tbody = document.getElementById('cart-items');
    tbody.innerHTML = '';

    cart.forEach((item, index) => {
        const productName = document.querySelector(`#product-select option[value="${item.product_id}"]`)?.textContent?.split(' (Stock:')[0].replace(/⚠️.*$/, '').trim() || 'Unknown';
        const lineTotal = item.quantity * item.unit_price;

        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${productName}</td>
            <td>${item.quantity}</td>
            <td>₦${item.unit_price.toFixed(2)}</td>
            <td>₦${lineTotal.toFixed(2)}</td>
            <td><button type="button" class="btn btn-sm btn-danger" onclick="removeFromCart(${index})">Remove</button></td>
        `;
        tbody.appendChild(row);
    });

    updateUI();
}

function removeFromCart(index) {
    cart.splice(index, 1);
    renderCart();
}

// Initialize event listeners
document.getElementById('customer-name').addEventListener('input', updateUI);
document.getElementById('customer-type').addEventListener('change', updateUI);

// Initialize UI
updateUI();
</script>

<?php include 'views/partials/footer.php'; ?>