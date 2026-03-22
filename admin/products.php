<?php
session_start();
require_once('../includes/db_connect.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { header("Location: login.php"); exit(); }

// Handle Inventory Updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_stock'])) {
    $id = intval($_POST['product_id']);
    $stock = intval($_POST['stock']);
    $price = floatval($_POST['price']);
    $stmt = $conn->prepare("UPDATE products SET stock = ?, price = ? WHERE id = ?");
    $stmt->bind_param("idi", $stock, $price, $id);
    $stmt->execute();
}

$products = $conn->query("SELECT * FROM products ORDER BY stock ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin | Manage Scents</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="d-flex">
        <div class="bg-dark text-white p-4" style="width: 250px; min-height: 100vh;">
            <h5 class="text-uppercase fw-bold mb-5">Scent 22 Admin</h5>
            <ul class="nav flex-column gap-3">
                <li class="nav-item"><a href="index.php" class="nav-link text-white-50">Dashboard</a></li>
                <li class="nav-item"><a href="products.php" class="nav-link text-white fw-bold">Manage Scents</a></li>
                <li class="nav-item"><a href="orders.php" class="nav-link text-white-50">Manage Orders</a></li>
            </ul>
        </div>

        <div class="flex-grow-1 bg-light p-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold">Inventory Management</h2>
                <button class="btn btn-dark rounded-0">+ Add New Scent</button>
            </div>

            <div class="card border-0 shadow-sm">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th style="width: 150px;">Price (₱)</th>
                            <th style="width: 150px;">Stock</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($p = $products->fetch_assoc()): ?>
                        <tr>
                            <td class="fw-bold"><?php echo htmlspecialchars($p['name']); ?></td>
                            <td class="text-uppercase small"><?php echo $p['category']; ?></td>
                            <form method="POST">
                                <td>
                                    <input type="number" step="0.01" name="price" class="form-control form-control-sm" value="<?php echo $p['price']; ?>">
                                </td>
                                <td>
                                    <input type="number" name="stock" class="form-control form-control-sm <?php echo $p['stock'] < 10 ? 'border-danger' : ''; ?>" value="<?php echo $p['stock']; ?>">
                                </td>
                                <td>
                                    <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                                    <button type="submit" name="update_stock" class="btn btn-sm btn-outline-dark">Update</button>
                                </td>
                            </form>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>