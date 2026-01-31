<?php include 'views/partials/header.php'; ?>
<div class="container mt-4">
    <h2>✏️ Edit User</h2>
    
    <form method="POST" action="index.php?controller=Admin&action=updateUser">
        <input type="hidden" name="id" value="<?= htmlspecialchars($user['user_id']) ?>">
        
        <div class="mb-3">
            <label>Username</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" disabled>
            <small class="text-muted">Username cannot be changed.</small>
        </div>
        
        <div class="mb-3">
            <label>Full Name</label>
            <input type="text" name="full_name" class="form-control" 
                   value="<?= htmlspecialchars($user['full_name']) ?>" required>
        </div>
        
        <div class="mb-3">
            <label>Role</label>
            <select name="role" class="form-select" required>
                <option value="Attendant" <?= $user['user_role'] === 'Attendant' ? 'selected' : '' ?>>Attendant</option>
                <option value="Manager" <?= $user['user_role'] === 'Manager' ? 'selected' : '' ?>>Manager</option>
            </select>
        </div>
        
       
        
        <button type="submit" class="btn btn-primary">Update User</button>
        <a href="index.php?controller=Admin&action=manageUsers" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php include 'views/partials/footer.php'; ?>