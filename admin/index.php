<?php
session_start();
require_once('../includes/db_connect.php');

// 1. Authentication Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$admin_id = $_SESSION['user_id'];
$success_msg = '';
$error_msg = '';

// 2. Handle CRUD Operations for Products
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // ADD PRODUCT
    if (isset($_POST['add_product'])) {
        $name = trim($_POST['name']);
        $category = $_POST['category'];
        $scent = trim($_POST['scent_profile']);
        $price = floatval($_POST['price']);
        $stock = intval($_POST['stock']);
        $featured = isset($_POST['is_featured']) ? 1 : 0;
        $recommended = isset($_POST['is_recommended']) ? 1 : 0;
        $image_url = trim($_POST['image_url']) ?: 'default.jpg';

        $stmt = $conn->prepare("INSERT INTO products (name, category, scent_profile, price, stock, is_featured, is_recommended, image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssdiiis", $name, $category, $scent, $price, $stock, $featured, $recommended, $image_url);
        
        if($stmt->execute()) $success_msg = "Product added successfully.";
        else $error_msg = "Error adding product.";
        $stmt->close();
    }

    // EDIT PRODUCT
    if (isset($_POST['edit_product'])) {
        $id = intval($_POST['product_id']);
        $name = trim($_POST['name']);
        $category = $_POST['category'];
        $scent = trim($_POST['scent_profile']);
        $price = floatval($_POST['price']);
        $stock = intval($_POST['stock']);
        $featured = isset($_POST['is_featured']) ? 1 : 0;
        $recommended = isset($_POST['is_recommended']) ? 1 : 0;
        $image_url = trim($_POST['image_url']);

        $stmt = $conn->prepare("UPDATE products SET name=?, category=?, scent_profile=?, price=?, stock=?, is_featured=?, is_recommended=?, image_url=? WHERE id=?");
        $stmt->bind_param("sssdiiisi", $name, $category, $scent, $price, $stock, $featured, $recommended, $image_url, $id);
        
        if($stmt->execute()) $success_msg = "Product updated successfully.";
        else $error_msg = "Error updating product.";
        $stmt->close();
    }

    // DELETE PRODUCT
    if (isset($_POST['delete_product'])) {
        $id = intval($_POST['product_id']);
        $stmt = $conn->prepare("DELETE FROM products WHERE id=?");
        $stmt->bind_param("i", $id);
        if($stmt->execute()) $success_msg = "Product deleted successfully.";
        else $error_msg = "Error deleting product.";
        $stmt->close();
    }
}

// 3. Fetch Admin Profile
$admin_query = $conn->prepare("SELECT full_name, email, role, created_at FROM staff WHERE id = ?");
$admin_query->bind_param("i", $admin_id);
$admin_query->execute();
$admin_profile = $admin_query->get_result()->fetch_assoc();
$admin_query->close();

// 4. Fetch Quick Stats
$stats = [
    'sales' => $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE status = 'delivered'")->fetch_assoc()['total'] ?? 0,
    'pending' => $conn->query("SELECT COUNT(*) as count FROM orders WHERE status = 'pending'")->fetch_assoc()['count'] ?? 0,
    'low_stock' => $conn->query("SELECT COUNT(*) as count FROM products WHERE stock < 10")->fetch_assoc()['count'] ?? 0
];

// 5. Fetch All Products
$products_result = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scent 22 | Admin Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; }
        h1, h2, h3, h4, h5, .cinzel { font-family: 'Cinzel', serif; }
        .tracking-wide { letter-spacing: 2px; }
        .product-img-thumbnail { width: 50px; height: 50px; object-fit: cover; border-radius: 4px; }
        .btn-gold { background-color: #d1b054; color: white; border: none; }
        .btn-gold:hover { background-color: #b89b4a; color: white; }
    </style>
</head>
<body>
    <div class="d-flex">
        
        <div class="bg-dark text-white p-4 shadow" style="width: 250px; min-height: 100vh; position: fixed;">
            <div class="text-center mb-5 border-bottom border-secondary pb-4">
                <h4 class="text-uppercase fw-bold tracking-wide cinzel mb-0">Scent 22</h4>
                <small class="text-muted tracking-wide" style="font-size: 0.7rem;">Admin Portal</small>
            </div>
            <ul class="nav flex-column gap-3">
                <li class="nav-item"><a href="index.php" class="nav-link text-white fw-bold"><i class="bi bi-grid-1x2 me-2"></i> Dashboard</a></li>
                <li class="nav-item"><a href="orders.php" class="nav-link text-white-50"><i class="bi bi-cart me-2"></i> Orders</a></li>
                <li class="nav-item mt-5"><a href="../api/auth.php?action=logout" class="nav-link text-danger"><i class="bi bi-box-arrow-left me-2"></i> Sign Out</a></li>
            </ul>
        </div>

        <div class="flex-grow-1 p-5" style="margin-left: 250px;">
            
            <?php if ($success_msg): ?>
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> <?php echo $success_msg; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if ($error_msg): ?>
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $error_msg; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="d-flex justify-content-between align-items-end mb-5 bg-white p-4 rounded shadow-sm border-top border-dark border-3">
                <div>
                    <h2 class="fw-bold mb-1 cinzel">Welcome, <?php echo htmlspecialchars($admin_profile['full_name']); ?></h2>
                    <p class="text-muted mb-0 small"><i class="bi bi-envelope me-1"></i> <?php echo htmlspecialchars($admin_profile['email']); ?> &nbsp;|&nbsp; <i class="bi bi-shield-lock me-1"></i> Role: <?php echo strtoupper($admin_profile['role']); ?></p>
                </div>
                <div class="text-end">
                    <span class="badge bg-dark px-3 py-2 text-uppercase tracking-wide">Active Session</span>
                </div>
            </div>
            
            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm p-4 text-center h-100">
                        <div class="display-6 text-success mb-2"><i class="bi bi-cash-stack"></i></div>
                        <h6 class="text-muted text-uppercase small fw-bold tracking-wide">Total Revenue</h6>
                        <h3 class="fw-bold cinzel">₱<?php echo number_format($stats['sales'], 2); ?></h3>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm p-4 text-center h-100">
                        <div class="display-6 text-warning mb-2"><i class="bi bi-box-seam"></i></div>
                        <h6 class="text-muted text-uppercase small fw-bold tracking-wide">Pending Orders</h6>
                        <h3 class="fw-bold cinzel"><?php echo $stats['pending']; ?></h3>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm p-4 text-center h-100">
                        <div class="display-6 text-danger mb-2"><i class="bi bi-exclamation-circle"></i></div>
                        <h6 class="text-muted text-uppercase small fw-bold tracking-wide">Low Stock Alerts</h6>
                        <h3 class="fw-bold cinzel"><?php echo $stats['low_stock']; ?></h3>
                    </div>
                </div>
            </div>
            
            <div class="card border-0 shadow-sm rounded-0">
                <div class="card-header bg-white border-bottom p-4 d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 fw-bold cinzel">Product Inventory</h4>
                    <button class="btn btn-dark rounded-0 px-4 text-uppercase tracking-wide small" data-bs-toggle="modal" data-bs-target="#addProductModal">
                        <i class="bi bi-plus-lg me-1"></i> Add Scent
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4 py-3 small text-uppercase tracking-wide text-muted">Product</th>
                                    <th class="py-3 small text-uppercase tracking-wide text-muted">Category</th>
                                    <th class="py-3 small text-uppercase tracking-wide text-muted">Price</th>
                                    <th class="py-3 small text-uppercase tracking-wide text-muted">Stock</th>
                                    <th class="py-3 small text-uppercase tracking-wide text-muted">Tags</th>
                                    <th class="pe-4 py-3 small text-uppercase tracking-wide text-muted text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = $products_result->fetch_assoc()): ?>
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="d-flex align-items-center">
                                            <img src="../assets/img/<?php echo htmlspecialchars($row['image_url']); ?>" class="product-img-thumbnail border">
                                            <div class="ms-3">
                                                <h6 class="mb-0 fw-bold cinzel"><?php echo htmlspecialchars($row['name']); ?></h6>
                                                <small class="text-muted fst-italic"><?php echo htmlspecialchars($row['scent_profile']); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-uppercase small fw-semibold"><?php echo $row['category']; ?></td>
                                    <td class="fw-bold" style="color: #d1b054;">₱<?php echo number_format($row['price'], 2); ?></td>
                                    <td>
                                        <span class="badge <?php echo $row['stock'] < 10 ? 'bg-danger' : 'bg-success'; ?> rounded-pill px-3">
                                            <?php echo $row['stock']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if($row['is_featured']): ?><span class="badge bg-warning text-black rounded-0 border mb-1 d-inline-block">Featured</span><?php endif; ?>
                                        <?php if($row['is_recommended']): ?><span class="badge bg-dark text-white rounded-0 border d-inline-block">Recommended</span><?php endif; ?>
                                    </td>
                                    <td class="text-end pe-4">
                                        <button class="btn btn-sm btn-outline-dark me-1" title="Edit" 
                                            onclick='openEditModal(<?php echo json_encode($row); ?>)'>
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                            <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                                            <button type="submit" name="delete_product" class="btn btn-sm btn-outline-danger" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="modal fade" id="addProductModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content rounded-0 border-0 shadow">
                <div class="modal-header border-bottom bg-light p-4">
                    <h5 class="modal-title cinzel fw-bold tracking-wide">Add New Scent</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-uppercase">Product Name</label>
                                <input type="text" name="name" class="form-control rounded-0" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-uppercase">Category</label>
                                <select name="category" class="form-select rounded-0" required>
                                    <option value="men">Men</option>
                                    <option value="women">Women</option>
                                    <option value="unisex">Unisex</option>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label small fw-bold text-uppercase">Scent Profile</label>
                                <input type="text" name="scent_profile" class="form-control rounded-0" placeholder="e.g. Woody Amber & Floral" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-uppercase">Price (₱)</label>
                                <input type="number" step="0.01" name="price" class="form-control rounded-0" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-uppercase">Initial Stock</label>
                                <input type="number" name="stock" class="form-control rounded-0" value="0" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-uppercase">Image Filename</label>
                                <input type="text" name="image_url" class="form-control rounded-0" placeholder="e.g. bottle.jpg" required>
                            </div>
                            <div class="col-md-12 mt-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="addFeatured">
                                    <label class="form-check-label small text-uppercase tracking-wide" for="addFeatured">Mark as Featured</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="is_recommended" value="1" id="addRecommended">
                                    <label class="form-check-label small text-uppercase tracking-wide" for="addRecommended">Mark as Recommended</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top p-4">
                        <button type="button" class="btn btn-light rounded-0 text-uppercase tracking-wide small px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_product" class="btn btn-dark rounded-0 text-uppercase tracking-wide small px-4">Save Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editProductModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content rounded-0 border-0 shadow">
                <div class="modal-header border-bottom bg-light p-4">
                    <h5 class="modal-title cinzel fw-bold tracking-wide">Edit Scent</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <input type="hidden" name="product_id" id="edit_id">
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-uppercase">Product Name</label>
                                <input type="text" name="name" id="edit_name" class="form-control rounded-0" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-uppercase">Category</label>
                                <select name="category" id="edit_category" class="form-select rounded-0" required>
                                    <option value="men">Men</option>
                                    <option value="women">Women</option>
                                    <option value="unisex">Unisex</option>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label small fw-bold text-uppercase">Scent Profile</label>
                                <input type="text" name="scent_profile" id="edit_scent" class="form-control rounded-0" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-uppercase">Price (₱)</label>
                                <input type="number" step="0.01" name="price" id="edit_price" class="form-control rounded-0" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-uppercase">Stock</label>
                                <input type="number" name="stock" id="edit_stock" class="form-control rounded-0" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-uppercase">Image Filename</label>
                                <input type="text" name="image_url" id="edit_image" class="form-control rounded-0" required>
                            </div>
                            <div class="col-md-12 mt-4">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="edit_featured">
                                    <label class="form-check-label small text-uppercase tracking-wide" for="edit_featured">Mark as Featured</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="is_recommended" value="1" id="edit_recommended">
                                    <label class="form-check-label small text-uppercase tracking-wide" for="edit_recommended">Mark as Recommended</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top p-4">
                        <button type="button" class="btn btn-light rounded-0 text-uppercase tracking-wide small px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="edit_product" class="btn btn-gold rounded-0 text-uppercase tracking-wide small px-4 fw-bold">Update Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // JS Function to populate and open the Edit Modal dynamically
        function openEditModal(product) {
            document.getElementById('edit_id').value = product.id;
            document.getElementById('edit_name').value = product.name;
            document.getElementById('edit_category').value = product.category;
            document.getElementById('edit_scent').value = product.scent_profile;
            document.getElementById('edit_price').value = product.price;
            document.getElementById('edit_stock').value = product.stock;
            document.getElementById('edit_image').value = product.image_url;
            
            document.getElementById('edit_featured').checked = product.is_featured == 1;
            document.getElementById('edit_recommended').checked = product.is_recommended == 1;

            var editModal = new bootstrap.Modal(document.getElementById('editProductModal'));
            editModal.show();
        }
    </script>
</body>
</html>