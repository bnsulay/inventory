<?php include 'views/partials/header.php'; ?>
<div class="container mt-4">
    <h2>➕ Add New User</h2>
    
    <?php if (!empty($errorMessage)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php?controller=Admin&action=createUser">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password (min 6 chars)</label>
            <input type="password" name="password" class="form-control" minlength="6" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="full_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Role</label>
            <select name="role" class="form-select" required>
                <option value="Attendant">Attendant</option>
                <option value="Manager">Manager</option>
                <!-- <option value="Admin">Admin</option> -->
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Create User</button>
        <a href="index.php?controller=Admin&action=manageUsers" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php include 'views/partials/footer.php'; ?>