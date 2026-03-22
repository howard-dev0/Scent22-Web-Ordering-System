<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once('../includes/db_connect.php');

// STRICT SECURITY: Only Super Admins allowed.
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'super_admin') {
    header("Location: ../admin/login.php");
    exit();
}

$current_user_id = $_SESSION['user_id'];
$success_msg = '';
$error_msg = '';

// --- Handle Add New Staff ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_staff'])) {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role = $_POST['role'];

    // Check if email already exists
    $check = $conn->prepare("SELECT id FROM staff WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        $error_msg = "A staff member with that email already exists.";
    } else {
        $stmt = $conn->prepare("INSERT INTO staff (full_name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $full_name, $email, $password, $role);
        if ($stmt->execute()) {
            $success_msg = "New staff member '$full_name' registered successfully.";
        } else {
            $error_msg = "Failed to register staff member.";
        }
        $stmt->close();
    }
    $check->close();
}

// --- Handle Delete Staff ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_staff'])) {
    $delete_id = intval($_POST['staff_id']);
    
    // Security: Prevent Super Admin from deleting themselves
    if ($delete_id === $current_user_id) {
        $error_msg = "Security Error: You cannot delete your own Super Admin account.";
    } else {
        $stmt = $conn->prepare("DELETE FROM staff WHERE id = ?");
        $stmt->bind_param("i", $delete_id);
        if ($stmt->execute()) {
            $success_msg = "Staff account deleted successfully.";
        } else {
            $error_msg = "Failed to delete account.";
        }
        $stmt->close();
    }
}

// Fetch Staff Roster
$staff_query = $conn->query("SELECT id, full_name, email, role, created_at FROM staff ORDER BY role DESC, created_at ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scent 22 | Manage Admins</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; }
        h1, h2, h3, h4, h5, .cinzel { font-family: 'Cinzel', serif; }
        .tracking-wide { letter-spacing: 2px; }
        .sidebar { width: 250px; min-height: 100vh; position: fixed; background-color: #111; }
        .nav-link.active { color: #d1b054 !important; border-left: 3px solid #d1b054; background: rgba(255,255,255,0.05); }
        .nav-link { color: #888; transition: all 0.3s ease; border-left: 3px solid transparent; }
        .nav-link:hover { color: #fff; background: rgba(255,255,255,0.02); }
    </style>
</head>
<body>
    <div class="d-flex">
        
        <div class="sidebar text-white p-4 shadow">
            <div class="text-center mb-5 border-bottom border-secondary pb-4">
                <h4 class="text-uppercase fw-bold tracking-wide cinzel mb-0 text-warning">System Master</h4>
                <small class="text-muted tracking-wide" style="font-size: 0.7rem;">Super Admin Portal</small>
            </div>
            <ul class="nav flex-column gap-2">
                <li class="nav-item">
                    <a href="index.php" class="nav-link py-3"><i class="bi bi-speedometer2 me-3 fs-5"></i> Master Dash</a>
                </li>
                <li class="nav-item">
                    <a href="manage_admins.php" class="nav-link active fw-bold py-3"><i class="bi bi-people me-3 fs-5"></i> Admin Accounts</a>
                </li>
                <li class="nav-item">
                    <a href="settings.php" class="nav-link py-3"><i class="bi bi-gear me-3 fs-5"></i> Site Settings</a>
                </li>
                <li class="nav-item">
                    <a href="backup.php" class="nav-link py-3"><i class="bi bi-database-down me-3 fs-5"></i> DB Backup</a>
                </li>
                
                <li class="nav-item mt-5 pt-3 border-top border-secondary">
                    <a href="../admin/index.php" class="nav-link py-3"><i class="bi bi-arrow-return-left me-3 fs-5"></i> Back to Shop Admin</a>
                </li>
                <li class="nav-item">
                    <a href="../api/auth.php?action=logout" class="nav-link text-danger py-3"><i class="bi bi-box-arrow-left me-3 fs-5"></i> Secure Sign Out</a>
                </li>
            </ul>
        </div>

        <div class="flex-grow-1 p-5" style="margin-left: 250px;">
            
            <?php if ($success_msg): ?>
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> <?php echo $success_msg; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if ($error_msg): ?>
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $error_msg; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h2 class="fw-bold mb-1 cinzel">Admin Accounts</h2>
                    <p class="text-muted mb-0 small">Manage your operational staff and root system administrators.</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-0 border-top border-dark border-3">
                <div class="card-header bg-white border-bottom p-4 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold cinzel">Staff Roster</h5>
                    <button class="btn btn-dark rounded-0 px-4 text-uppercase tracking-wide small" data-bs-toggle="modal" data-bs-target="#addStaffModal">
                        <i class="bi bi-person-plus-fill me-1"></i> Add New Staff
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4 py-3 small text-uppercase tracking-wide text-muted">ID</th>
                                    <th class="py-3 small text-uppercase tracking-wide text-muted">Full Name</th>
                                    <th class="py-3 small text-uppercase tracking-wide text-muted">Email / Login</th>
                                    <th class="py-3 small text-uppercase tracking-wide text-muted">Role</th>
                                    <th class="pe-4 py-3 small text-uppercase tracking-wide text-muted text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($staff_query && $staff_query->num_rows > 0): ?>
                                    <?php while($staff = $staff_query->fetch_assoc()): ?>
                                    <tr>
                                        <td class="ps-4 py-3 fw-bold text-muted">EMP-<?php echo str_pad($staff['id'], 4, '0', STR_PAD_LEFT); ?></td>
                                        <td class="fw-bold cinzel"><?php echo htmlspecialchars($staff['full_name']); ?>
                                            <?php if($staff['id'] === $current_user_id): ?>
                                                <span class="badge bg-success ms-2" style="font-size:0.6rem;">YOU</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($staff['email']); ?></td>
                                        <td>
                                            <?php if($staff['role'] === 'super_admin'): ?>
                                                <span class="badge bg-warning text-dark rounded-0 px-2 py-1 tracking-wide border border-warning"><i class="bi bi-star-fill me-1"></i> SUPER ADMIN</span>
                                            <?php else: ?>
                                                <span class="badge bg-light text-dark rounded-0 px-2 py-1 tracking-wide border"><i class="bi bi-person-gear me-1"></i> ADMIN</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end pe-4">
                                            <?php if($staff['id'] !== $current_user_id): ?>
                                                <form method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to permanently revoke this user\'s access?');">
                                                    <input type="hidden" name="staff_id" value="<?php echo $staff['id']; ?>">
                                                    <button type="submit" name="delete_staff" class="btn btn-sm btn-outline-danger" title="Revoke Access">
                                                        <i class="bi bi-trash"></i> Remove
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <button class="btn btn-sm btn-secondary disabled" title="Cannot remove yourself"><i class="bi bi-shield-lock"></i> Root</button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="modal fade" id="addStaffModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-0 border-0 shadow">
                <div class="modal-header border-bottom bg-light p-4">
                    <h5 class="modal-title cinzel fw-bold tracking-wide">Register Staff</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-uppercase">Full Name</label>
                            <input type="text" name="full_name" class="form-control rounded-0" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-uppercase">Email Address (Login ID)</label>
                            <input type="email" name="email" class="form-control rounded-0" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-uppercase">Temporary Password</label>
                            <input type="text" name="password" class="form-control rounded-0" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-uppercase">System Role</label>
                            <select name="role" class="form-select rounded-0" required>
                                <option value="admin">Operational Admin (Manage Orders & Scents)</option>
                                <option value="super_admin">Super Admin (Full Root Access)</option>
                            </select>
                        </div>
                        <div class="alert alert-warning small border-0 rounded-0 mb-0">
                            <i class="bi bi-info-circle-fill me-2"></i> Ensure you communicate the temporary password to the new staff member securely.
                        </div>
                    </div>
                    <div class="modal-footer border-top p-4">
                        <button type="button" class="btn btn-light rounded-0 text-uppercase tracking-wide small px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_staff" class="btn btn-dark rounded-0 text-uppercase tracking-wide small px-4">Create Account</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>