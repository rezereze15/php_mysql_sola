<?php
session_start();

// If already logged in, redirect to employee page
if (isset($_SESSION['user_id'])) {
    header("Location: employee.php");
    exit;
}

// Toast message
$toast = $_SESSION['toast'] ?? null;
unset($_SESSION['toast']);

function h($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Employee Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js"></script>
<style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .login-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        padding: 40px;
        width: 100%;
        max-width: 400px;
    }
</style>
</head>
<body>

<!-- TOAST -->
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index:1080;">
<?php if ($toast): ?>
    <?php $bgClass = "text-bg-" . ($toast['type'] ?? 'info'); ?>
    <div id="liveToast" class="toast <?= h($bgClass) ?>" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                <strong><?= h($toast['title'] ?? 'Notice') ?>:</strong>
                <?= h($toast['body'] ?? '') ?>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
<?php endif; ?>
</div>

<div class="login-card">
    <h2 class="text-center text-primary mb-4">Employee Management</h2>
    <h5 class="text-center text-muted mb-4">Login to Continue</h5>
    
    <form method="POST" action="login_process.php">
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" id="username" name="username" required autofocus>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary w-100" name="login">Login</button>
    </form>
    
    <div class="text-center mt-3">
        <small class="text-muted">Don't have an account? <a href="register.php">Register here</a></small>
    </div>
</div>

<script>
(function () {
    var toastEl = document.getElementById('liveToast');
    if (toastEl) new bootstrap.Toast(toastEl, { delay: 3000 }).show();
})();
</script>

</body>
</html>