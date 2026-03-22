<?php 
// 1. Secure the page: Only Admins and Super Admins
$allowed_roles = ['admin', 'superadmin']; 
require_once('../includes/auth_check.php'); 

// 2. Connect to the database
require_once('../includes/db_connect.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management | Scent 22</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; width: 260px; background-color: #ffffff; border-right: 1px solid #eaeaea; z-index: 1040;}
        .sidebar-link { color: #495057; text-decoration: none; padding: 12px 20px; display: block; transition: 0.3s; font-weight: 500; }
        .sidebar-link:hover, .sidebar-link.active { background-color: #fcfaf5; color: #d1b054; border-right: 3px solid #d1b054; }
        .sidebar-link i { width: 24px; text-align: center; margin-right: 10px; color: #6c757d; }
        .sidebar-link:hover i, .sidebar-link.active i { color: #d1b054; }
        .main-content { flex-grow: 1; margin-left: 260px; }
        .cinzel-font { font-family: 'Cinzel', serif; }
        .table-hover tbody tr:hover { background-color: #fcfaf5; }
        
        /* Mobile Sidebar adjustments */
        @media (max-width: 768px) {
            .sidebar { margin-left: -260px; position: fixed; box-shadow: 2px 0 5px rgba(0,0,0,0.1); }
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
            <a href="dashboard.php" class="sidebar-link"><i class="bi bi-grid"></i> Overview</a>
            <a href="manage_orders.php" class="sidebar-link"><i class="bi bi-bag-check"></i> Orders</a>
            <a href="inventory.php" class="sidebar-link active"><i class="bi bi-box-seam"></i> Inventory</a>
            <a href="reports.php" class="sidebar-link"><i class="bi bi-graph-up"></i> Sales Reports</a>
        </div>

        <div class="position-absolute bottom-0 w-100 p-3 border-top bg-light">
            <div class="d-flex align-items-center mb-3">
                <i class="bi bi-person-badge fs-3 text-secondary me-3"></i>
                <div>
                    <h6 class="m-0 text-uppercase tracking-wide small text-dark"><?php echo $_SESSION['full_name']; ?></h6>
                    <small class="text-muted text-capitalize"><?php echo $_SESSION['role']; ?></small>
                </div>
            </div>
            <a href="../api/auth.php?action=logout" class="btn btn-outline-dark btn-sm w-100 text-uppercase tracking-wide">Log Out</a>
        </div>
    </nav>

    <main class="main-content w-100">
        
        <header class="bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center sticky-top">
            <div class="d-flex align-items-center">
                <button class="btn btn-light d-md-none me-3" id="sidebarToggle"><i class="bi bi-list fs-4"></i></button>
                <h5 class="m-0 cinzel-font fw-bold">Inventory Management</h5>
            </div>
            <button class="btn btn-dark text-uppercase tracking-wide small" data-bs-toggle="modal" data-bs-target="#addProductModal">
                <i class="bi bi-plus-lg me-1"></i> Add New Product
            </button>
        </header>

        <div class="container-fluid p-4 p-md-5">
            
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle m-0">
                            <thead class="table-light text-muted small text-uppercase tracking-wide">
                                <tr>
                                    <th class="ps-4 py-3">SKU</th>
                                    <th class="py-3">Image</th>
                                    <th class="py-3">Product Name</th>
                                    <th class="py-3">Category</th>
                                    <th class="py-3">Price</th>
                                    <th class="py-3">Stock Level</th>
                                    <th class="pe-4 py-3 text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Fetch all products from the database, newest first
                                $sql = "SELECT * FROM products ORDER BY created_at DESC";
                                $result = $conn->query($sql);

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        
                                        // Determine stock badge color
                                        $stock = $row['stock'];
                                        if ($stock > 10) {
                                            $stock_badge = "<span class='badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3'>$stock in stock</span>";
                                        } elseif ($stock > 0) {
                                            $stock_badge = "<span class='badge bg-warning bg-opacity-10 text-warning border border-warning rounded-pill px-3'>Low: $stock left</span>";
                                        } else {
                                            $stock_badge = "<span class='badge bg-danger bg-opacity-10 text-danger border border-danger rounded-pill px-3'>Out of Stock</span>";
                                        }

                                        echo "<tr>";
                                        // Display formatted SKU instead of ID
                                        echo "<td class='ps-4 fw-bold text-muted'>" . strtoupper(htmlspecialchars($row['sku'])) . "</td>";
                                        echo "<td><img src='../assets/img/" . htmlspecialchars($row['image_url']) . "' alt='img' class='rounded' style='width: 40px; height: 40px; object-fit: cover;'></td>";
                                        
                                        // Display Name and Scent Profile underneath
                                        echo "<td>";
                                        echo "<span class='fw-bold d-block'>" . htmlspecialchars($row['name']) . "</span>";
                                        echo "<small class='text-muted'>" . htmlspecialchars($row['scent_profile']) . "</small>";
                                        echo "</td>";

                                        echo "<td class='text-capitalize'>" . htmlspecialchars($row['category']) . "</td>";
                                        echo "<td>₱ " . number_format($row['price'], 2) . "</td>";
                                        echo "<td>" . $stock_badge . "</td>";
                                        echo "<td class='pe-4 text-end'>
                                                <button class='btn btn-sm btn-outline-secondary me-1' title='Edit'><i class='bi bi-pencil'></i></button>
                                                <button class='btn btn-sm btn-outline-danger' title='Delete'><i class='bi bi-trash'></i></button>
                                              </td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='7' class='text-center py-5 text-muted'>No fragrances found in the database.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-0">
                <div class="modal-header bg-light border-bottom-0">
                    <h5 class="modal-title cinzel-font fw-bold" id="addProductModalLabel">Add New Fragrance</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 p-md-5">
                    <form action="../api/process_inventory.php" method="POST">
                        <input type="hidden" name="action" value="add_product">
                        
                        <div class="row mb-3">
                            <div class="col-md-4 mb-3 mb-md-0">
                                <label class="form-label small text-uppercase text-muted fw-bold tracking-wide">SKU</label>
                                <input type="text" name="sku" class="form-control rounded-0" placeholder="e.g., m005" required>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label small text-uppercase text-muted fw-bold tracking-wide">Product Name</label>
                                <input type="text" name="name" class="form-control rounded-0" required>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label class="form-label small text-uppercase text-muted fw-bold tracking-wide">Category</label>
                                <select name="category" class="form-select rounded-0" required>
                                    <option value="men">Men</option>
                                    <option value="women">Women</option>
                                    <option value="unisex">Unisex</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-uppercase text-muted fw-bold tracking-wide">Scent Profile</label>
                                <input type="text" name="scent_profile" class="form-control rounded-0" placeholder="e.g., Woody & Citrus" required>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-4 mb-3 mb-md-0">
                                <label class="form-label small text-uppercase text-muted fw-bold tracking-wide">Price (₱)</label>
                                <input type="number" name="price" step="0.01" class="form-control rounded-0" required>
                            </div>
                            <div class="col-md-4 mb-3 mb-md-0">
                                <label class="form-label small text-uppercase text-muted fw-bold tracking-wide">Initial Stock</label>
                                <input type="number" name="stock" class="form-control rounded-0" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small text-uppercase text-muted fw-bold tracking-wide">Image File Name</label>
                                <input type="text" name="image_url" class="form-control rounded-0" placeholder="scent.jpg" required>
                            </div>
                        </div>

                        <div class="row border-top pt-4 mb-4">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="isFeatured" name="is_featured" value="1">
                                    <label class="form-check-label small text-uppercase text-dark fw-bold tracking-wide mt-1 ms-2" for="isFeatured">
                                        Flag as "Featured"
                                    </label>
                                    <small class="d-block text-muted" style="font-size: 0.75rem; margin-left: 45px;">Displays a black badge.</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="isRecommended" name="is_recommended" value="1">
                                    <label class="form-check-label small text-uppercase text-dark fw-bold tracking-wide mt-1 ms-2" for="isRecommended">
                                        Flag as "Recommended"
                                    </label>
                                    <small class="d-block text-muted" style="font-size: 0.75rem; margin-left: 45px;">Displays a grey badge & sorts to top.</small>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-dark w-100 text-uppercase tracking-wide py-3 rounded-0 fw-bold">Save New Product</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('show');
        });
    </script>
</body>
</html>