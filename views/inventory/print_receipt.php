<!DOCTYPE html>
<html>
<head>
    <title>Receipt #<?= $sale['sale_id'] ?></title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 400px; margin: 0 auto; }
        .receipt { border: 1px dashed #000; padding: 15px; }
        .header { text-align: center; margin-bottom: 15px; }
        .items { width: 100%; border-collapse: collapse; }
        .items th, .items td { padding: 5px; border-bottom: 1px solid #ddd; }
        .total { margin-top: 10px; font-weight: bold; }
        .footer { margin-top: 20px; text-align: center; font-size: 12px; }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="header">
            <h3>ORB STOCK</h3>
            <p>Sale Receipt #<?= $sale['sale_id'] ?></p>
            <p><?= date('Y-m-d H:i', strtotime($sale['sold_at'])) ?></p>
        </div>

        <p><strong>Customer:</strong> <?= htmlspecialchars($sale['customer_name']) ?></p>
        <p><strong>Cashier:</strong> <?= htmlspecialchars($sale['sold_by_name']) ?></p>

        <table class="items">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($sale['items'] as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['product_name']) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td>₦<?= number_format($item['unit_price'], 2) ?></td>
                    <td>₦<?= number_format($item['total_line'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="total">
            <p>Total: ₦<?= number_format($sale['total_amount'], 2) ?></p>
            <p>Paid: ₦<?= number_format($sale['amount_paid'], 2) ?></p>
            <p>Balance: ₦<?= number_format($sale['balance'], 2) ?></p>
            <p>Status: 
                <?php if ($sale['payment_status'] === 'paid'): ?>
                    <span style="color:green;">PAID</span>
                <?php elseif ($sale['payment_status'] === 'partial'): ?>
                    <span style="color:orange;">PARTIAL</span>
                <?php else: ?>
                    <span style="color:red;">UNPAID</span>
                <?php endif; ?>
            </p>
        </div>

        <div class="footer">
            <p>Thank you for your purchase!</p>
            <p>OrbStock Inventory System</p>
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>