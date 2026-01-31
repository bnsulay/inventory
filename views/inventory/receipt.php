<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt #<?= $sale['sale_id'] ?></title>
    <style>
        /* Print-friendly styles */
        body {
            font-family: 'Courier New', monospace;
            width: 300px;
            margin: 0 auto;
            padding: 10px;
            font-size: 12px;
            line-height: 1.4;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }
        .divider { border-top: 1px dashed #000; margin: 8px 0; }
        .receipt-header { margin-bottom: 10px; }
        .receipt-items { width: 100%; border-collapse: collapse; }
        .receipt-items td { padding: 2px 0; }
        .footer { margin-top: 15px; font-size: 11px; color: #666; }
        @media print {
            body { 
                width: auto; 
                margin: 0; 
                padding: 5mm;
            }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="receipt-header text-center">
        <div class="bold">ORB STOCK PHARMACY</div>
        <div>No. 15, Unity Road, Ilorin</div>
        <div>Tel: +234 XXX XXX XXXX</div>
        <div class="divider"></div>
        <div>RECEIPT #<?= $sale['sale_id'] ?></div>
        <div><?= date('d/m/Y H:i', strtotime($sale['sold_at'])) ?></div>
    </div>

    <div>
        <div><strong>Cashier:</strong> <?= htmlspecialchars($sale['sold_by_name']) ?></div>
        <div><strong>Customer:</strong> <?= htmlspecialchars($sale['customer_name']) ?></div>
        <div class="divider"></div>
    </div>

    <table class="receipt-items">
        <thead>
            <tr>
                <td class="bold">Item</td>
                <td class="bold text-right">Qty</td>
                <td class="bold text-right">Price</td>
                <td class="bold text-right">Total</td>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($sale['items'] as $item): ?>
            <tr>
                <td><?= htmlspecialchars(substr($item['product_name'], 0, 20)) ?></td>
                <td class="text-right"><?= $item['quantity'] ?></td>
                <td class="text-right"><?= number_format($item['unit_price'], 2) ?></td>
                <td class="text-right"><?= number_format($item['total_line'], 2) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="divider"></div>
    
    <table style="width:100%;">
        <tr>
            <td><strong>TOTAL:</strong></td>
            <td class="text-right bold">₦<?= number_format($sale['total_amount'], 2) ?></td>
        </tr>
        <tr>
            <td><strong>PAID:</strong></td>
            <td class="text-right">₦<?= number_format($sale['amount_paid'], 2) ?></td>
        </tr>
        <tr>
            <td><strong>BALANCE:</strong></td>
            <td class="text-right <?= $sale['balance'] > 0 ? 'bold' : '' ?>">
                ₦<?= number_format($sale['balance'], 2) ?>
            </td>
        </tr>
        <tr>
            <td><strong>STATUS:</strong></td>
            <td class="text-right">
                <?php if ($sale['payment_status'] === 'paid'): ?>
                    <span style="color:green;">PAID</span>
                <?php elseif ($sale['payment_status'] === 'partial'): ?>
                    <span style="color:orange;">PARTIAL</span>
                <?php else: ?>
                    <span style="color:red;">UNPAID</span>
                <?php endif; ?>
            </td>
        </tr>
    </table>

    <div class="divider"></div>
    
    <!-- Expiry info for pharmacy compliance -->
    <?php 
    $hasExpiry = false;
    foreach ($sale['items'] as $item) {
        if (!empty($item['expiry_date'])) {
            $hasExpiry = true;
            break;
        }
    }
    if ($hasExpiry): ?>
    <div class="footer">
        <div class="bold">EXPIRY DATES:</div>
        <?php foreach ($sale['items'] as $item): ?>
            <?php if (!empty($item['expiry_date'])): ?>
                <div><?= htmlspecialchars(substr($item['product_name'], 0, 15)) ?>: <?= $item['expiry_date'] ?></div>
            <?php endif; ?>
        <?php endforeach; ?>
        <div class="divider" style="margin: 5px 0;"></div>
    </div>
    <?php endif; ?>

    <div class="footer text-center">
        <div>Thank you for your purchase!</div>
        <div>Return policy: 7 days with receipt</div>
        <div class="no-print" style="margin-top: 10px;">
            <button onclick="window.print()" class="bold">🖨️ PRINT RECEIPT</button>
        </div>
    </div>

    <script>
        // Auto-print in production (remove .no-print button)
        window.onload = function() {
            // Uncomment the line below for auto-print
            // window.print();
        };
    </script>
</body>
</html>