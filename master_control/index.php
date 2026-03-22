<?php 
// Only Super Admins are allowed here
$allowed_roles = ['superadmin']; 
require_once('../includes/auth_check.php'); 
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Control | Scent 22</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        /* Dashboard-Specific Overrides */
        body { font-family: 'Poppins', sans-serif; background-color: #f4f6f9; }
        .sidebar { min-height: 100vh; width: 260px; background-color: #1a1a1a; transition: all 0.3s; }
        .sidebar-link { color: rgba(255,255,255,0.7); text-decoration: none; padding: 12px 20px; display: block; transition: 0.3s; font-size: 0.95rem; }
        .sidebar-link:hover, .sidebar-link.active { background-color: #2a2a2a; color: #d1b054; border-left: 4px solid #d1b054; }
        .sidebar-link i { width: 24px; text-align: center; margin-right: 10px; }
        .main-content { flex-grow: 1; margin-left: 260px; }
        .stat-card { border: none; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-3px); }
        .cinzel-font { font-family: 'Cinzel', serif; }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .sidebar { margin-left: -260px; position: fixed; z-index: 1000; }
            .sidebar.show { margin-left: 0; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body class="d-flex">

    <nav class="sidebar position-fixed">
        <div class="py-4 px-3 text-center border-bottom border-secondary mb-3">
            <h4 class="text-white cinzel-font tracking-wide m-0">SCENT 22</h4>
            <span class="text-muted small text-uppercase" style="font-size: 0.7rem;">Master Control</span>
        </div>
        
        <div class="sidebar-menu mt-4">
            <a href="index.php" class="sidebar-link active"><i class="bi bi-speedometer2"></i> System Dashboard</a>
            <a href="manage_staff.php" class="sidebar-link"><i class="bi bi-people"></i> Manage Accounts</a>
            <a href="site_settings.php" class="sidebar-link"><i class="bi bi-sliders"></i> Global Settings</a>
            <a href="audit_logs.php" class="sidebar-link"><i class="bi bi-journal-text"></i> Audit Logs</a>
            <a href="database_backup.php" class="sidebar-link"><i class="bi bi-database-down"></i> Database Backup</a>
        </div>

        <div class="position-absolute bottom-0 w-100 p-3 border-top border-secondary">
            <div class="d-flex align-items-center text-white">
                <i class="bi bi-person-circle fs-3 text-gold me-3" style="color: #d1b054;"></i>
                <div>
                    <h6 class="m-0 text-uppercase tracking-wide small">Lead Dev</h6>
                    <small class="text-muted">Super Admin</small>
                </div>
            </div>
            <a href="../api/auth.php?action=logout" class="btn btn-outline-light btn-sm w-100 mt-3 text-uppercase tracking-wide" style="font-size: 0.8rem;">Secure Logout</a>
        </div>
    </nav>

    <main class="main-content w-100">
        
        <header class="bg-white shadow-sm py-3 px-4 d-flex justify-content-between align-items-center sticky-top">
            <button class="btn btn-light d-md-none" id="sidebarToggle"><i class="bi bi-list fs-4"></i></button>
            <h5 class="m-0 text-muted">System Overview</h5>
            <div class="text-end">
                <span class="badge bg-success bg-opacity-10 text-success border border-success px-3 py-2 rounded-pill">
                    <i class="bi bi-check-circle-fill me-1"></i> System Online
                </span>
            </div>
        </header>

        <div class="container-fluid p-4 p-md-5">
            <h2 class="cinzel-font fw-bold mb-4">Master Dashboard</h2>

            <div class="row g-4 mb-5">
                <div class="col-md-3 col-sm-6">
                    <div class="card stat-card h-100 p-4 border-start border-4 border-primary">
                        <div class="text-muted small text-uppercase fw-bold mb-2">Active Staff Accounts</div>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="m-0 fw-bold">7</h3>
                            <i class="bi bi-shield-lock fs-2 text-primary opacity-50"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card stat-card h-100 p-4 border-start border-4 border-success">
                        <div class="text-muted small text-uppercase fw-bold mb-2">Total System Users</div>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="m-0 fw-bold">142</h3>
                            <i class="bi bi-people fs-2 text-success opacity-50"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card stat-card h-100 p-4 border-start border-4 border-warning">
                        <div class="text-muted small text-uppercase fw-bold mb-2">Database Size</div>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="m-0 fw-bold">14.2 MB</h3>
                            <i class="bi bi-database fs-2 text-warning opacity-50"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card stat-card h-100 p-4 border-start border-4 border-danger">
                        <div class="text-muted small text-uppercase fw-bold mb-2">Security Alerts</div>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="m-0 fw-bold">0</h3>
                            <i class="bi bi-shield-exclamation fs-2 text-danger opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card stat-card h-100">
                        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 fw-bold text-uppercase tracking-wide">Recent System Activity</h6>
                            <a href="audit_logs.php" class="btn btn-sm btn-light">View All</a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover table-borderless align-middle m-0">
                                    <thead class="table-light text-muted small text-uppercase">
                                        <tr>
                                            <th class="ps-4">Timestamp</th>
                                            <th>User</th>
                                            <th>Action</th>
                                            <th>IP Address</th>
                                        </tr>
                                    </thead>
                                    <tbody class="small">
                                        <tr>
                                            <td class="ps-4 text-muted">Just now</td>
                                            <td class="fw-bold">Lead Dev</td>
                                            <td><span class="badge bg-success bg-opacity-10 text-success">Logged In</span></td>
                                            <td class="text-muted">192.168.1.45</td>
                                        </tr>
                                        <tr>
                                            <td class="ps-4 text-muted">2 hrs ago</td>
                                            <td class="fw-bold">Aber</td>
                                            <td><span class="badge bg-primary bg-opacity-10 text-primary">Updated Inventory (ID: 102)</span></td>
                                            <td class="text-muted">192.168.1.12</td>
                                        </tr>
                                        <tr>
                                            <td class="ps-4 text-muted">5 hrs ago</td>
                                            <td class="fw-bold">System</td>
                                            <td><span class="badge bg-secondary bg-opacity-10 text-secondary">Automated DB Backup</span></td>
                                            <td class="text-muted">localhost</td>
                                        </tr>
                                        <tr>
                                            <td class="ps-4 text-muted">Yesterday</td>
                                            <td class="fw-bold">Brina</td>
                                            <td><span class="badge bg-warning bg-opacity-10 text-warning">Modified Category Image</span></td>
                                            <td class="text-muted">192.168.1.18</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card stat-card h-100">
                        <div class="card-header bg-white border-bottom py-3">
                            <h6 class="m-0 fw-bold text-uppercase tracking-wide">Master Controls</h6>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-3">
                                <button class="btn btn-outline-dark text-start py-2 px-3 d-flex justify-content-between align-items-center">
                                    <span><i class="bi bi-cloud-download me-2"></i> Force DB Backup</span>
                                    <i class="bi bi-chevron-right text-muted small"></i>
                                </button>
                                <button class="btn btn-outline-dark text-start py-2 px-3 d-flex justify-content-between align-items-center">
                                    <span><i class="bi bi-person-plus me-2"></i> Add New Admin</span>
                                    <i class="bi bi-chevron-right text-muted small"></i>
                                </button>
                                <button class="btn btn-outline-danger text-start py-2 px-3 d-flex justify-content-between align-items-center">
                                    <span><i class="bi bi-power me-2"></i> Toggle Maintenance Mode</span>
                                    <div class="form-check form-switch m-0">
                                        <input class="form-check-input" type="checkbox" role="switch" id="maintenanceSwitch">
                                    </div>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('show');
        });
    </script>
</body>
</html>