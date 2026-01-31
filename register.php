<?php
// Initialize SecurityService for CSRF token
$securityService = new SecurityService();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - OrbStock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .register-container { max-width: 500px; margin: 50px auto; }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="card p-4 shadow">
            <h3 class="text-center mb-4">Create Account</h3>

            <?php if (!empty($errorMessage)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></div>
            <?php endif; ?>

            <form method="POST" action="index.php?controller=User&action=register">
                <!-- ✅ CSRF Protection -->
                <input type="hidden" name="csrf_token" value="<?= $securityService->generateCSRFToken() ?>">
                
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" 
                           class="form-control" 
                           id="username" 
                           name="username" 
                           required 
                           minlength="3"
                           value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                           autocomplete="off">
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" 
                           class="form-control" 
                           id="password" 
                           name="password" 
                           required 
                           minlength="6"
                           placeholder="At least 6 characters">
                </div>

                <div class="mb-3">
                    <label for="full_name" class="form-label">Full Name</label>
                    <input type="text" 
                           class="form-control" 
                           id="full_name" 
                           name="full_name" 
                           required
                           value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>">
                </div>

                <div class="mb-3">
                    <label for="role" class="form-label">Role</label>
                    <select class="form-select" id="role" name="role" required>
                        <option value="">-- Select Role --</option>
                        <option value="Attendant" <?= ($_POST['role'] ?? '') === 'Attendant' ? 'selected' : '' ?>>Attendant</option>
                        <option value="Manager" <?= ($_POST['role'] ?? '') === 'Manager' ? 'selected' : '' ?>>Manager</option>
                        <!-- 🔒 Admin registration disabled for security (only existing Admins can create Admins) -->
                        <!-- <option value="Admin" <?= ($_POST['role'] ?? '') === 'Admin' ? 'selected' : '' ?>>Admin</option> -->
                    </select>
                </div>

                <button type="submit" class="btn btn-primary w-100">Create Account</button>
            </form>

            <div class="text-center mt-3">
                <a href="index.php?controller=User&action=login">← Back to Login</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <?php include 'views/partials/footer.php'; ?>
</body>
</html>