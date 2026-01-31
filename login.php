<?php
// Prevent direct access
if (!defined('ROOT_PATH')) {
    header("Location: /orb_network/");
    exit();
}

// Initialize SecurityService just for CSRF token
require_once ROOT_PATH . 'model/Services/SecurityService.php';
$securityService = new SecurityService();
$csrfToken = $securityService->generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - OrbStock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width: 400px;">
    <div class="card p-4 shadow">
        <h3 class="text-center mb-4">OrbStock Login</h3>

        <?php if (!empty($errorMessage)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></div>
        <?php endif; ?>

        <?php if (!empty($_GET['message'])): ?>
            <div class="alert alert-success"><?= htmlspecialchars(urldecode($_GET['message'])) ?></div>
        <?php endif; ?>

        <form method="POST">
            <!-- CSRF Protection -->
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>

        <div class="mt-3 text-center">
            <a href="index.php?controller=User&action=register">Create an account</a>
        </div>
    </div>
</div>
<?php include 'views/partials/footer.php'; ?>
</body>
</html>