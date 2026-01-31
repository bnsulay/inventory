<?php include 'views/partials/header.php'; ?>
<div class="container mt-4">
    <h2>📋 Audit Log</h2>
    <p class="text-muted">Total logs: <?= $totalLogs ?></p>
    
    <?php if (!empty($_GET['message'])): ?>
        <div class="alert alert-info"><?= htmlspecialchars(urldecode($_GET['message'])) ?></div>
    <?php endif; ?>

    <table class="table table-striped table-sm">
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Action</th>
                <th>Description</th>
                <th>IP Address</th>
                <th>Time</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($logs)): ?>
                <?php foreach ($logs as $log): ?>
                <tr>
                    <td><?= $log['id'] ?></td>
                    <td><strong><?= htmlspecialchars($log['username']) ?></strong></td>
                    <td><?= htmlspecialchars($log['action']) ?></td>
                    <td>
                        <?php if (!empty($log['description'])): ?>
                            <small><?= htmlspecialchars($log['description']) ?></small>
                        <?php else: ?>
                            <em>No details</em>
                        <?php endif; ?>
                    </td>
                    <td><code><?= htmlspecialchars($log['ip_address']) ?></code></td>
                    <td><?= date('Y-m-d H:i:s', strtotime($log['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center text-muted">No audit logs found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <a href="index.php?controller=Admin&action=dashboard" class="btn btn-secondary">← Back to Dashboard</a>
</div>
<?php include 'views/partials/footer.php'; ?>