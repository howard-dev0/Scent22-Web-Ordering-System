<?php
session_start();
require_once('../includes/db_connect.php');

// Allow both Admins and Super Admins to manage orders
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'super_admin'])) { 
    header("Location: login.php"); 
    exit(); 
}

$success_msg = '';

// Handle Status Updates & Inventory Restoration
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $new_status = $_POST['status'];
    
    // 1. Get the current status before changing it
    $curr_stmt = $conn->prepare("SELECT status FROM orders WHERE id = ?");
    $curr_stmt->bind_param("i", $order_id);
    $curr_stmt->execute();
    $curr_res = $curr_stmt->get_result();
    
    if ($row = $curr_res->fetch_assoc()) {
        $old_status = $row['status'];
        
        // 2. Update the status in the database
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $order_id);
        
        if ($stmt->execute()) {
            $success_msg = "Order #" . str_pad($order_id, 5, '0', STR_PAD_LEFT) . " updated to " . strtoupper($new_status) . ".";
            
            // 3. RESTORE INVENTORY LOGIC
            // If changing to refunded/cancelled (and it wasn't already), put the items back in stock
            if (in_array($new_status, ['cancelled', 'refunded']) && !in_array($old_status, ['cancelled', 'refunded'])) {
                
                $items_query = $conn->prepare("SELECT product_id, quantity FROM order_items WHERE order_id = ?");
                $items_query->bind_param("i", $order_id);
                $items_query->execute();
                $items_result = $items_query->get_result();
                
                while ($item = $items_result->fetch_assoc()) {
                    $restore_stmt = $conn->prepare("UPDATE products SET stock = stock + ? WHERE id = ?");
                    $restore_stmt->bind_param("ii", $item['quantity'], $item['product_id']);
                    $restore_stmt->execute();
                }
                $success_msg .= " Inventory has been restocked.";
            }
        }
    }
}

// Fetch all orders with customer names
$orders = $conn->query("
    SELECT o.*, c.full_name 
    FROM orders o 
    JOIN customers c ON o.customer_id = c.id 
    ORDER BY o.created_at DESC
");

// Helper function for status badges
function getStatusBadge($status) {
    switch ($status) {
        case 'pending': return '<span class="badge bg-warning text-dark rounded-0 px-2 py-1 tracking-wide">PENDING</span>';
        case 'processing': return '<span class="badge bg-info text-dark rounded-0 px-2 py-1 tracking-wide">PROCESSING</span>';
        case 'shipped': return '<span class="badge bg-primary rounded-0 px-2 py-1 tracking-wide">SHIPPED</span>';
        case 'delivered': return '<span class="badge bg-success rounded-0 px-2 py-1 tracking-wide">DELIVERED</span>';
        case 'cancelled': 
        case 'refunded': return '<span class="badge bg-danger rounded-0 px-2 py-1 tracking-wide">' . strtoupper($status) . '</span>';
        default: return '<span class="badge bg-secondary rounded-0 px-2 py-1 tracking-wide">' . strtoupper($status) . '</span>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scent 22 | Manage Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; }
        h1, h2, h3, h4, h5, .cinzel { font-family: 'Cinzel', serif; }
        .tracking-wide { letter-spacing: 2px; }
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
                <li class="nav-item"><a href="index.php" class="nav-link text-white-50"><i class="bi bi-grid-1x2 me-2"></i> Dashboard</a></li>
                <li class="nav-item"><a href="orders.php" class="nav-link text-white fw-bold"><i class="bi bi-cart me-2"></i> Orders</a></li>
                <?php if($_SESSION['role'] === 'super_admin'): ?>
                    <li class="nav-item"><a href="../superadmin/index.php" class="nav-link text-warning"><i class="bi bi-shield-lock me-2"></i> Super Admin</a></li>
                <?php endif; ?>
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

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold cinzel mb-1">Order Processing</h2>
                    <p class="text-muted small">Manage customer orders, update shipping statuses, and process returns.</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4 py-3 small text-uppercase tracking-wide text-muted">Order ID</th>
                                    <th class="py-3 small text-uppercase tracking-wide text-muted">Customer</th>
                                    <th class="py-3 small text-uppercase tracking-wide text-muted">Date</th>
                                    <th class="py-3 small text-uppercase tracking-wide text-muted">Amount</th>
                                    <th class="py-3 small text-uppercase tracking-wide text-muted text-center">Status</th>
                                    <th class="pe-4 py-3 small text-uppercase tracking-wide text-muted text-end">Control</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($orders->num_rows > 0): ?>
                                    <?php while($o = $orders->fetch_assoc()): ?>
                                    <tr>
                                        <td class="ps-4 py-4 fw-bold cinzel">#<?php echo str_pad($o['id'], 5, '0', STR_PAD_LEFT); ?></td>
                                        <td class="fw-semibold">
                                            <?php echo htmlspecialchars($o['full_name']); ?><br>
                                            <small class="text-muted fw-normal"><i class="bi bi-truck me-1"></i><?php echo htmlspecialchars($o['payment_method']); ?></small>
                                        </td>
                                        <td class="small text-muted"><?php echo date('M d, Y h:i A', strtotime($o['created_at'])); ?></td>
                                        <td class="fw-bold" style="color: #d1b054;">₱<?php echo number_format($o['total_amount'], 2); ?></td>
                                        <td class="text-center">
                                            <?php echo getStatusBadge($o['status']); ?>
                                        </td>
                                        <td class="text-end pe-4">
                                            <form method="POST" class="d-inline-flex align-items-center gap-2">
                                                <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
                                                <select name="status" class="form-select form-select-sm rounded-0 shadow-none" style="width: 140px; font-size: 0.8rem;">
                                                    <option value="pending" <?php if($o['status'] == 'pending') echo 'selected'; ?>>Pending</option>
                                                    <option value="processing" <?php if($o['status'] == 'processing') echo 'selected'; ?>>Processing</option>
                                                    <option value="shipped" <?php if($o['status'] == 'shipped') echo 'selected'; ?>>Shipped</option>
                                                    <option value="delivered" <?php if($o['status'] == 'delivered') echo 'selected'; ?>>Delivered</option>
                                                    <option value="cancelled" <?php if($o['status'] == 'cancelled') echo 'selected'; ?>>Cancelled</option>
                                                    <option value="refunded" <?php if($o['status'] == 'refunded') echo 'selected'; ?>>Refunded</option>
                                                </select>
                                                <button type="submit" name="update_status" class="btn btn-sm btn-dark rounded-0 px-3 text-uppercase tracking-wide" style="font-size: 0.75rem;">Update</button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <i class="bi bi-inbox fs-1 d-block mb-3 opacity-50"></i>
                                            <p class="mb-0 cinzel">No orders found in the system.</p>
                                        </td>
                                    </tr>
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