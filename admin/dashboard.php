<?php 
// Both Admins and Super Admins can access retail operations
$allowed_roles = ['admin', 'superadmin']; 
require_once('../includes/auth_check.php'); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard | Scent 22</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        /* Staff Dashboard Overrides */
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; width: 260px; background-color: #ffffff; border-right: 1px solid #eaeaea; transition: all 0.3s; }
        .sidebar-link { color: #495057; text-decoration: none; padding: 12px 20px; display: block; transition: 0.3s; font-size: 0.95rem; font-weight: 500; }
        .sidebar-link:hover, .sidebar-link.active { background-color: #fcfaf5; color: #d1b054; border-right: 3px solid #d1b054; }
        .sidebar-link i { width: 24px; text-align: center; margin-right: 10px; color: #6c757d; }
        .sidebar-link:hover i, .sidebar-link.active i { color: #d1b054; }
        .main-content { flex-grow: 1; margin-left: 260px; }
        .stat-card { border: 1px solid #eaeaea; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 4px 8px rgba(0,0,0,0.05); }
        .cinzel-font { font-family: 'Cinzel', serif; }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .sidebar { margin-left: -260px; position: fixed; z-index: 1000; box-shadow: 2px 0 5px rgba(0,0,0,0.1); }
            .sidebar.show { margin-left: 0; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body class="d-flex">

    <nav class="sidebar position-fixed">
        <div class="py-4 px-3 text-center border-bottom mb-3">
            <h4 class="text-dark cinzel-font tracking-wide m-0">SCENT 22</h4>
            <span class="text-muted small text-uppercase" style="font-size: 0.7rem;">Retail Operations</span>
        </div>
        
        <div class="sidebar-menu mt-4">
            <a href="dashboard.php" class="sidebar-link active"><i class="bi bi-grid"></i> Overview</a>
            <a href="manage_orders.php" class="sidebar-link"><i class="bi bi-bag-check"></i> Orders <span class="badge bg-danger rounded-pill float-end mt-1">3</span></a>
            <a href="inventory.php" class="sidebar-link"><i class="bi bi-box-seam"></i> Inventory</a>
            <a href="reports.php" class="sidebar-link"><i class="bi bi-graph-up"></i> Sales Reports</a>
        </div>

        <div class="position-absolute bottom-0 w-100 p-3 border-top bg-light">
            <div class="d-flex align-items-center">
                <i class="bi bi-person-badge fs-3 text-secondary me-3"></i>
                <div>
                    <h6 class="m-0 text-uppercase tracking-wide small text-dark">Staff User</h6>
                    <small class="text-muted">Store Admin</small>
                </div>
            </div>
            <a href="../api/auth.php?action=logout" class="btn btn-outline-dark btn-sm w-100 mt-3 text-uppercase tracking-wide" style="font-size: 0.8rem;">Log Out</a>
        </div>
    </nav>

    <main class="main-content w-100">
        
        <header class="bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center sticky-top">
            <div class="d-flex align-items-center">
                <button class="btn btn-light d-md-none me-3" id="sidebarToggle"><i class="bi bi-list fs-4"></i></button>
                <h5 class="m-0 cinzel-font fw-bold">Dashboard</h5>
            </div>
            <div class="text-end">
                <a href="../index.php" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-box-arrow-up-right me-1"></i> View Storefront</a>
            </div>
        </header>

        <div class="container-fluid p-4 p-md-5">

            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="card stat-card h-100 p-4 bg-white">
                        <div class="text-muted small text-uppercase fw-bold mb-2">Pending Orders</div>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="m-0 fw-bold text-dark">12</h3>
                            <div class="bg-warning bg-opacity-10 p-3 rounded-circle">
                                <i class="bi bi-clock-history fs-4 text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stat-card h-100 p-4 bg-white">
                        <div class="text-muted small text-uppercase fw-bold mb-2">Today's Revenue</div>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="m-0 fw-bold text-dark">₱ 4,250.00</h3>
                            <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                                <i class="bi bi-cash-stack fs-4 text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stat-card h-100 p-4 bg-white border-danger border-opacity-50">
                        <div class="text-danger small text-uppercase fw-bold mb-2">Low Stock Alerts</div>
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="m-0 fw-bold text-dark">2</h3>
                            <div class="bg-danger bg-opacity-10 p-3 rounded-circle">
                                <i class="bi bi-exclamation-triangle fs-4 text-danger"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card stat-card h-100 bg-white">
                        <div class="card-header bg-transparent border-bottom py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 fw-bold text-uppercase tracking-wide">Orders Needing Attention</h6>
                            <a href="manage_orders.php" class="btn btn-sm btn-dark">Process Orders</a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle m-0">
                                    <thead class="table-light text-muted small text-uppercase">
                                        <tr>
                                            <th class="ps-4">Order ID</th>
                                            <th>Customer</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="small">
                                        <tr>
                                            <td class="ps-4 fw-bold">#ORD-1042</td>
                                            <td>Maria Clara</td>
                                            <td>₱ 500.00</td>
                                            <td><span class="badge bg-warning text-dark">Pending</span></td>
                                            <td><button class="btn btn-sm btn-outline-dark">View</button></td>
                                        </tr>
                                        <tr>
                                            <td class="ps-4 fw-bold">#ORD-1041</td>
                                            <td>Juan Dela Cruz</td>
                                            <td>₱ 250.00</td>
                                            <td><span class="badge bg-info text-dark">Processing</span></td>
                                            <td><button class="btn btn-sm btn-outline-dark">View</button></td>
                                        </tr>
                                        <tr>
                                            <td class="ps-4 fw-bold">#ORD-1040</td>
                                            <td>Jose Rizal</td>
                                            <td>₱ 750.00</td>
                                            <td><span class="badge bg-success">Shipped</span></td>
                                            <td><button class="btn btn-sm btn-outline-dark">View</button></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card stat-card h-100 bg-white">
                        <div class="card-header bg-transparent border-bottom py-3">
                            <h6 class="m-0 fw-bold text-uppercase tracking-wide text-danger">Inventory Warnings</h6>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                                    <div>
                                        <h6 class="m-0 fw-bold">Eclat Pour Homme</h6>
                                        <small class="text-muted">Men's Eau de Parfum</small>
                                    </div>
                                    <span class="badge bg-danger rounded-pill">Only 3 Left</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                                    <div>
                                        <h6 class="m-0 fw-bold">Choco-Mallows</h6>
                                        <small class="text-muted">Seasonal Treats</small>
                                    </div>
                                    <span class="badge bg-danger rounded-pill">Out of Stock</span>
                                </li>
                            </ul>
                            <a href="inventory.php" class="btn btn-outline-dark w-100 mt-3 text-uppercase tracking-wide small">Update Stock</a>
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