<?php
session_start();
require 'connection.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$connect = Connect();

// XSS prevention
function h($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

// Search functionality
$search = trim($_GET['search'] ?? '');
$sql = "SELECT * FROM tbl_employee_info";
$params = [];

if ($search !== '') {
    $sql .= " WHERE emp_id LIKE :search OR firstname LIKE :search OR lastname LIKE :search OR age LIKE :search";
    $params[':search'] = "%$search%";
}

$sql .= " ORDER BY id DESC";

$stmt = $connect->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

// Toast message
$toast = $_SESSION['toast'] ?? null;
unset($_SESSION['toast']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Employees</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js"></script>
<style>
.table { margin: 0 auto; width: 100%; }
.navbar { box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="employee.php">
            <i class="bi bi-people-fill"></i> Employee Management
        </a>
        <div class="d-flex align-items-center">
            <span class="navbar-text text-white me-3">
                <i class="bi bi-person-circle"></i> <?= h($_SESSION['fullname']) ?>
            </span>
            <a href="logout.php" class="btn btn-outline-light btn-sm">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </div>
</nav>

<h2 class="text-center text-primary mt-4">Employee's Information</h2>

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

<div class="container mt-4">
    <!-- SEARCH BAR AND ADD BUTTON -->
    <div class="row mb-3">
        <div class="col-md-8">
            <form method="GET" action="employee.php" class="d-flex">
                <input type="text" class="form-control me-2" name="search" placeholder="Search by employee no, name, or age..." value="<?= h($search) ?>">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="bi bi-search"></i> Search
                </button>
                <?php if ($search !== ''): ?>
                <a href="employee.php" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Clear
                </a>
                <?php endif; ?>
            </form>
        </div>
        <div class="col-md-4 text-end">
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="bi bi-plus-circle"></i> Add New Employee
            </button>
        </div>
    </div>

    <!-- RESULTS COUNT -->
    <?php if ($search !== ''): ?>
    <div class="alert alert-info">
        Found <strong><?= count($rows) ?></strong> result(s) for "<strong><?= h($search) ?></strong>"
    </div>
    <?php endif; ?>

    <!-- TABLE -->
    <div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Employee No.</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Age</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($rows): ?>
            <?php $i = 1; foreach ($rows as $row): ?>
            <tr>
                <td><?= $i++; ?></td>
                <td><?= h($row->emp_id); ?></td>
                <td><?= h($row->firstname); ?></td>
                <td><?= h($row->lastname); ?></td>
                <td><?= h($row->age); ?></td>
                <td class="d-flex gap-2">
                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#updateModal-<?= h($row->id) ?>">
                        <i class="bi bi-pencil-square"></i> Update
                    </button>
                    <form method="POST" action="delete_process.php" onsubmit="return confirm('Are you sure to delete this record?');">
                        <input type="hidden" name="id" value="<?= h($row->id) ?>">
                        <button type="submit" class="btn btn-danger btn-sm" name="delete">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" class="text-center">
                    <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                    <p class="text-muted">No Record Found</p>
                </td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>

<!-- UPDATE MODALS -->
<?php if ($rows): foreach ($rows as $row): ?>
<div class="modal fade" id="updateModal-<?= h($row->id) ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <form method="POST" action="update_process.php">
            <div class="modal-header bg-warning">
                <h1 class="modal-title fs-5">
                    <i class="bi bi-pencil-square"></i> Update Information
                </h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" value="<?= h($row->id) ?>">
                <div class="mb-2">
                    <label class="form-label">Employee Number</label>
                    <input type="text" class="form-control" name="emp_id" value="<?= h($row->emp_id) ?>" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">First Name</label>
                    <input type="text" class="form-control" name="fname" value="<?= h($row->firstname) ?>" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Last Name</label>
                    <input type="text" class="form-control" name="lname" value="<?= h($row->lastname) ?>" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Age</label>
                    <input type="number" class="form-control" name="age" value="<?= h($row->age) ?>" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary" name="update">
                    <i class="bi bi-save"></i> Save changes
                </button>
            </div>
        </form>
        </div>
    </div>
</div>
<?php endforeach; endif; ?>

<!-- ADD MODAL -->
<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <form method="POST" action="add_process.php">
            <div class="modal-header bg-success text-white">
                <h1 class="modal-title fs-5">
                    <i class="bi bi-plus-circle"></i> Add New Employee
                </h1>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label class="form-label">Employee Number</label>
                    <input type="text" class="form-control" name="emp_id" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">First Name</label>
                    <input type="text" class="form-control" name="fname" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Last Name</label>
                    <input type="text" class="form-control" name="lname" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Age</label>
                    <input type="number" class="form-control" name="age" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-success" name="add">
                    <i class="bi bi-save"></i> Save
                </button>
            </div>
        </form>
        </div>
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