<?php
require_once('includes/header.php');
require_once('includes/db_connect.php');

// 1. Security Gatekeeper: Only logged-in customers can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    echo "<script>window.location.href = 'login.php';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];
$toast_msg = '';
$toast_type = '';

// 2. Handle Profile Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    $stmt = $conn->prepare("UPDATE customers SET full_name = ?, phone = ?, address = ? WHERE id = ?");
    $stmt->bind_param("sssi", $full_name, $phone, $address, $user_id);
    
    if ($stmt->execute()) {
        $_SESSION['full_name'] = $full_name; // Update header display
        $toast_msg = "Account details updated successfully.";
        $toast_type = "success";
    } else {
        $toast_msg = "An error occurred while updating your profile.";
        $toast_type = "error";
    }
    $stmt->close();
}

// 3. Fetch Latest Customer Data
$stmt = $conn->prepare("SELECT email, full_name, phone, address, created_at FROM customers WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_data = $stmt->get_result()->fetch_assoc();
$stmt->close();

// 4. Fetch Customer's Order History
$orders_query = $conn->prepare("SELECT * FROM orders WHERE customer_id = ? ORDER BY created_at DESC");
$orders_query->bind_param("i", $user_id);
$orders_query->execute();
$orders = $orders_query->get_result();

// Helper Function for Badges
function getCustomerStatusBadge($status) {
    switch ($status) {
        case 'pending': return '<span class="badge bg-warning text-dark rounded-0 tracking-wide">PENDING</span>';
        case 'processing': return '<span class="badge bg-info text-dark rounded-0 tracking-wide">PROCESSING</span>';
        case 'shipped': return '<span class="badge bg-primary rounded-0 tracking-wide">SHIPPED</span>';
        case 'delivered': return '<span class="badge bg-success rounded-0 tracking-wide">DELIVERED</span>';
        case 'cancelled': 
        case 'refunded': return '<span class="badge bg-danger rounded-0 tracking-wide">' . strtoupper($status) . '</span>';
        default: return '<span class="badge bg-secondary rounded-0 tracking-wide">' . strtoupper($status) . '</span>';
    }
}
?>

<main class="flex-grow-1 bg-light py-5">
    <div class="container py-4">
        
        <div class="text-center mb-5">
            <h1 class="display-6 fw-bold mb-2" style="font-family: 'Cinzel', serif;">My Account</h1>
            <p class="text-muted text-uppercase tracking-wide small">Manage your details and track your artisanal scents</p>
        </div>

        <div class="row g-5">
            <div class="col-lg-3">
                <div class="card border-0 shadow-sm rounded-0 sticky-top" style="top: 120px;">
                    <div class="card-body p-4 text-center border-bottom bg-dark text-white">
                        <div class="d-inline-flex align-items-center justify-content-center bg-white text-dark rounded-circle mb-3" style="width: 60px; height: 60px;">
                            <i class="bi bi-person fs-3"></i>
                        </div>
                        <h6 class="fw-bold text-uppercase tracking-wide mb-1" style="font-family: 'Cinzel', serif;"><?php echo htmlspecialchars($user_data['full_name']); ?></h6>
                        <small class="text-white-50 d-block">Client since <?php echo date('Y', strtotime($user_data['created_at'])); ?></small>
                    </div>
                    <div class="list-group list-group-flush rounded-0">
                        <button class="list-group-item list-group-item-action p-3 fw-bold small text-uppercase tracking-wide active-tab border-0" data-bs-toggle="tab" data-bs-target="#profile">
                            <i class="bi bi-sliders me-2"></i> Account Details
                        </button>
                        <button class="list-group-item list-group-item-action p-3 fw-bold small text-uppercase tracking-wide border-0" data-bs-toggle="tab" data-bs-target="#orders">
                            <i class="bi bi-box-seam me-2"></i> Order History
                        </button>
                        <a href="api/auth.php?action=logout" class="list-group-item list-group-item-action p-3 fw-bold small text-uppercase tracking-wide text-danger border-0">
                            <i class="bi bi-box-arrow-left me-2"></i> Sign Out
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-9">
                <div class="tab-content shadow-sm bg-white p-5 rounded-0 border-top border-dark border-3">
                    
                    <div class="tab-pane fade show active" id="profile">
                        <h4 class="mb-4 fw-bold" style="font-family: 'Cinzel', serif;">Personal Details</h4>
                        
                        <form method="POST">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-uppercase tracking-wide text-muted">Full Name</label>
                                    <input type="text" name="full_name" class="form-control rounded-0 py-2" value="<?php echo htmlspecialchars($user_data['full_name']); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-uppercase tracking-wide text-muted">Email Address (Read Only)</label>
                                    <input type="email" class="form-control rounded-0 py-2 bg-light text-muted" value="<?php echo htmlspecialchars($user_data['email']); ?>" readonly>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-uppercase tracking-wide text-muted">Phone Number</label>
                                    <input type="text" name="phone" class="form-control rounded-0 py-2" value="<?php echo htmlspecialchars($user_data['phone'] ?? ''); ?>" placeholder="+63 900 000 0000">
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-uppercase tracking-wide text-muted">Default Shipping Address</label>
                                    <textarea name="address" class="form-control rounded-0" rows="3" placeholder="Enter your full delivery address..."><?php echo htmlspecialchars($user_data['address'] ?? ''); ?></textarea>
                                </div>
                                <div class="col-12 mt-4">
                                    <button type="submit" name="update_profile" class="btn btn-dark rounded-0 px-5 py-3 text-uppercase tracking-wide fw-bold">
                                        Save Changes
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="tab-pane fade" id="orders">
                        <h4 class="mb-4 fw-bold" style="font-family: 'Cinzel', serif;">Order History</h4>
                        
                        <?php if($orders->num_rows > 0): ?>
                            <div class="accordion accordion-flush" id="ordersAccordion">
                                <?php 
                                $count = 0;
                                while($order = $orders->fetch_assoc()): 
                                    $count++;
                                    $order_id = $order['id'];
                                ?>
                                    <div class="accordion-item border mb-3">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed bg-light p-4" type="button" data-bs-toggle="collapse" data-bs-target="#order-<?php echo $order_id; ?>">
                                                <div class="d-flex w-100 justify-content-between align-items-center pe-3">
                                                    <div>
                                                        <span class="fw-bold d-block" style="font-family: 'Cinzel', serif;">ORDER #<?php echo str_pad($order_id, 5, '0', STR_PAD_LEFT); ?></span>
                                                        <small class="text-muted"><?php echo date('F d, Y', strtotime($order['created_at'])); ?></small>
                                                    </div>
                                                    <div class="text-end">
                                                        <span class="d-block fw-bold" style="color: #d1b054;">₱<?php echo number_format($order['total_amount'], 2); ?></span>
                                                        <?php echo getCustomerStatusBadge($order['status']); ?>
                                                    </div>
                                                </div>
                                            </button>
                                        </h2>
                                        <div id="order-<?php echo $order_id; ?>" class="accordion-collapse collapse" data-bs-parent="#ordersAccordion">
                                            <div class="accordion-body p-4 bg-white">
                                                <h6 class="text-uppercase small fw-bold tracking-wide border-bottom pb-2 mb-3">Order Items</h6>
                                                
                                                <?php
                                                // Fetch items for this specific order
                                                $items_stmt = $conn->prepare("SELECT oi.*, p.name, p.image_url, p.scent_profile FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
                                                $items_stmt->bind_param("i", $order_id);
                                                $items_stmt->execute();
                                                $items = $items_stmt->get_result();
                                                
                                                while($item = $items->fetch_assoc()):
                                                ?>
                                                    <div class="d-flex align-items-center mb-3">
                                                        <?php if ($item['image_url']): ?>
                                                            <img src="assets/img/<?php echo htmlspecialchars($item['image_url']); ?>" class="border rounded" style="width: 50px; height: 50px; object-fit: contain;">
                                                        <?php else: ?>
                                                            <div class="border rounded d-flex align-items-center justify-content-center bg-light text-muted" style="width: 50px; height: 50px;">
                                                                <i class="bi bi-image"></i>
                                                            </div>
                                                        <?php endif; ?>
                                                        
                                                        <div class="ms-3 flex-grow-1">
                                                            <h6 class="mb-0 fw-bold cinzel" style="font-size: 0.9rem;"><?php echo htmlspecialchars($item['name'] ?? 'Discontinued Item'); ?></h6>
                                                            <small class="text-muted fst-italic">Qty: <?php echo $item['quantity']; ?></small>
                                                        </div>
                                                        <div class="text-end fw-bold small">
                                                            ₱<?php echo number_format($item['price_at_purchase'] * $item['quantity'], 2); ?>
                                                        </div>
                                                    </div>
                                                <?php endwhile; $items_stmt->close(); ?>

                                                <div class="mt-4 pt-3 border-top bg-light p-3 rounded small text-muted">
                                                    <strong>Delivery Address:</strong><br>
                                                    <?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?><br><br>
                                                    <strong>Payment Method:</strong> <?php echo htmlspecialchars($order['payment_method']); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5 border rounded bg-light">
                                <i class="bi bi-box2 text-muted mb-3 d-block" style="font-size: 3rem; opacity: 0.5;"></i>
                                <h5 class="fw-bold text-uppercase tracking-wide" style="font-family: 'Cinzel', serif;">No Orders Yet</h5>
                                <p class="text-muted">You haven't placed any orders with us yet.</p>
                                <a href="shop.php" class="btn btn-dark rounded-0 px-4 mt-2 text-uppercase tracking-wide small fw-bold">Start Shopping</a>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>
    </div>
</main>

<style>
    .list-group-item.active-tab {
        background-color: #f8f9fa;
        color: #000;
        border-left: 4px solid #d1b054 !important;
    }
    .accordion-button:not(.collapsed) {
        background-color: #f8f9fa;
        color: #000;
        box-shadow: none;
    }
    .accordion-button:focus {
        box-shadow: none;
        border-color: rgba(0,0,0,0.1);
    }
    .custom-toast {
        min-width: 250px; background: #fff; border-left: 4px solid #333; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        padding: 15px 20px; transform: translateX(120%); transition: transform 0.3s ease-out;
        display: flex; align-items: center; font-family: 'Poppins', sans-serif; font-size: 0.9rem;
    }
    .custom-toast.show { transform: translateX(0); }
    .custom-toast.error { border-left-color: #dc3545; }
    .custom-toast.success { border-left-color: #198754; }
</style>

<div id="toast-container" class="position-fixed bottom-0 end-0 p-4" style="z-index: 1055; display: flex; flex-direction: column; gap: 10px;"></div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle Sidebar Tab Switching
        const triggers = document.querySelectorAll('[data-bs-toggle="tab"]');
        triggers.forEach(trigger => {
            trigger.addEventListener('click', function(e) {
                e.preventDefault();
                triggers.forEach(t => t.classList.remove('active-tab', 'bg-light'));
                this.classList.add('active-tab', 'bg-light');
                
                const targetId = this.getAttribute('data-bs-target');
                document.querySelectorAll('.tab-pane').forEach(pane => {
                    pane.classList.remove('show', 'active');
                });
                document.querySelector(targetId).classList.add('show', 'active');
            });
        });

        // Trigger Toast Notification from PHP
        const toastMsg = "<?php echo $toast_msg; ?>";
        const toastType = "<?php echo $toast_type; ?>";
        
        if (toastMsg !== '') {
            const toastContainer = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = `custom-toast ${toastType}`;
            const icon = toastType === 'success' ? '<i class="bi bi-check-circle-fill text-success me-2 fs-5"></i>' : '<i class="bi bi-exclamation-circle-fill text-danger me-2 fs-5"></i>';
            toast.innerHTML = `${icon} <div>${toastMsg}</div>`;
            toastContainer.appendChild(toast);
            
            setTimeout(() => toast.classList.add('show'), 10);
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }
    });
</script>

<?php require_once('includes/footer.php'); ?>