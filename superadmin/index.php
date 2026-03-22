<?php
// 1. Logic & Authentication First (Prevents Header Errors)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once('../includes/db_connect.php');

// STRICT SECURITY: Only Super Admins allowed. Others are kicked to the staff login.
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'super_admin') {
    header("Location: ../admin/login.php");
    exit();
}

$super_admin_name = $_SESSION['full_name'];

// 2. Fetch Master System Stats
$stats = [
    // Count from the regular customers table
    'total_customers' => $conn->query("SELECT COUNT(*) as count FROM customers")->fetch_assoc()['count'] ?? 0,
    
    // Count from the new staff table
    'total_staff' => $conn->query("SELECT COUNT(*) as count FROM staff")->fetch_assoc()['count'] ?? 0,
    
    // Total lifetime revenue
    'lifetime_sales' => $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE status = 'delivered'")->fetch_assoc()['total'] ?? 0,
    
    // Total orders placed
    'total_orders' => $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'] ?? 0
];

// 3. Fetch Staff Roster for the Master View
$staff_query = $conn->query("SELECT id, full_name, email, role, created_at FROM staff ORDER BY role DESC, created_at ASC");

// =========================================================================
// UI RENDERING STARTS HERE
// =========================================================================
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scent 22 | Master Control</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; }
        h1, h2, h3, h4, h5, .cinzel { font-family: 'Cinzel', serif; }
        .tracking-wide { letter-spacing: 2px; }
        
        /* Premium Super Admin Sidebar Styling */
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
                    <a href="index.php" class="nav-link active fw-bold py-3"><i class="bi bi-speedometer2 me-3 fs-5"></i> Master Dash</a>
                </li>
                <li class="nav-item">
                    <a href="manage_admins.php" class="nav-link py-3"><i class="bi bi-people me-3 fs-5"></i> Admin Accounts</a>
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
            
            <div class="d-flex justify-content-between align-items-end mb-5 bg-white p-4 rounded shadow-sm border-top border-warning border-3">
                <div>
                    <p class="text-warning text-uppercase tracking-wide small fw-bold mb-1"><i class="bi bi-shield-lock-fill me-1"></i> Root Access Granted</p>
                    <h2 class="fw-bold mb-0 cinzel">Welcome, <?php echo htmlspecialchars($super_admin_name); ?></h2>
                </div>
                <div class="text-end">
                    <span class="badge bg-dark px-3 py-2 text-uppercase tracking-wide">System Online</span>
                </div>
            </div>
            
            <div class="row g-4 mb-5">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm p-4 text-center h-100 rounded-0">
                        <div class="display-6 text-primary mb-2"><i class="bi bi-people"></i></div>
                        <h6 class="text-muted text-uppercase small fw-bold tracking-wide">Active Customers</h6>
                        <h3 class="fw-bold cinzel"><?php echo number_format($stats['total_customers']); ?></h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm p-4 text-center h-100 rounded-0">
                        <div class="display-6 text-info mb-2"><i class="bi bi-person-badge"></i></div>
                        <h6 class="text-muted text-uppercase small fw-bold tracking-wide">Operational Staff</h6>
                        <h3 class="fw-bold cinzel"><?php echo number_format($stats['total_staff']); ?></h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm p-4 text-center h-100 rounded-0">
                        <div class="display-6 text-success mb-2"><i class="bi bi-bank"></i></div>
                        <h6 class="text-muted text-uppercase small fw-bold tracking-wide">Lifetime Revenue</h6>
                        <h3 class="fw-bold cinzel">₱<?php echo number_format($stats['lifetime_sales'], 2); ?></h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm p-4 text-center h-100 rounded-0">
                        <div class="display-6 text-warning mb-2"><i class="bi bi-box-seam"></i></div>
                        <h6 class="text-muted text-uppercase small fw-bold tracking-wide">Total Orders</h6>
                        <h3 class="fw-bold cinzel"><?php echo number_format($stats['total_orders']); ?></h3>
                    </div>
                </div>
            </div>
            
            <div class="card border-0 shadow-sm rounded-0 border-top border-dark border-3">
                <div class="card-header bg-white border-bottom p-4 d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 fw-bold cinzel">Staff & Administrator Roster</h4>
                    
                    <a href="manage_admins.php" class="btn btn-dark rounded-0 px-4 text-uppercase tracking-wide small">
                        <i class="bi bi-person-plus-fill me-1"></i> Register New Staff
                    </a>
                    
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4 py-3 small text-uppercase tracking-wide text-muted">Employee ID</th>
                                    <th class="py-3 small text-uppercase tracking-wide text-muted">Full Name</th>
                                    <th class="py-3 small text-uppercase tracking-wide text-muted">Email Address</th>
                                    <th class="py-3 small text-uppercase tracking-wide text-muted">System Role</th>
                                    <th class="pe-4 py-3 small text-uppercase tracking-wide text-muted text-end">Date Hired</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($staff_query && $staff_query->num_rows > 0): ?>
                                    <?php while($staff = $staff_query->fetch_assoc()): ?>
                                    <tr>
                                        <td class="ps-4 py-3 fw-bold text-muted">EMP-<?php echo str_pad($staff['id'], 4, '0', STR_PAD_LEFT); ?></td>
                                        <td class="fw-bold cinzel"><?php echo htmlspecialchars($staff['full_name']); ?></td>
                                        <td><a href="mailto:<?php echo htmlspecialchars($staff['email']); ?>" class="text-decoration-none text-dark"><?php echo htmlspecialchars($staff['email']); ?></a></td>
                                        <td>
                                            <?php if($staff['role'] === 'super_admin'): ?>
                                                <span class="badge bg-warning text-dark rounded-0 px-2 py-1 tracking-wide border border-warning"><i class="bi bi-star-fill me-1"></i> SUPER ADMIN</span>
                                            <?php else: ?>
                                                <span class="badge bg-light text-dark rounded-0 px-2 py-1 tracking-wide border"><i class="bi bi-person-gear me-1"></i> ADMIN</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end pe-4 small text-muted">
                                            <?php echo date('M d, Y', strtotime($staff['created_at'])); ?>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" class="text-center py-4">No staff records found.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>