<?php
// 1. Start session and connect to DB first, BEFORE any HTML is output
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once('includes/db_connect.php');

// 2. Security Check (Now uses a proper PHP header redirect)
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit();
}

$customer_id = $_SESSION['user_id'];
$error_msg = '';

// --- PART A: HANDLE THE ORDER SUBMISSION (POST) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $shipping_address = trim($_POST['shipping_address']);
    $payment_method = trim($_POST['payment_method']);
    $shipping_fee = 150.00; // Flat rate premium shipping

    try {
        // Start Database Transaction
        $conn->begin_transaction();

        // 1. Get Cart Items & Calculate Total securely from DB
        $cart_query = $conn->prepare("SELECT c.product_id, c.quantity, p.price, p.stock, p.name FROM cart_items c JOIN products p ON c.product_id = p.id WHERE c.customer_id = ?");
        $cart_query->bind_param("i", $customer_id);
        $cart_query->execute();
        $cart_res = $cart_query->get_result();

        if ($cart_res->num_rows === 0) {
            throw new Exception("Your bag is empty.");
        }

        $subtotal = 0;
        $items_to_order = [];

        while ($item = $cart_res->fetch_assoc()) {
            // Stock Validation Check
            if ($item['quantity'] > $item['stock']) {
                throw new Exception("Sorry, '" . $item['name'] . "' only has " . $item['stock'] . " left in stock.");
            }
            $subtotal += ($item['price'] * $item['quantity']);
            $items_to_order[] = $item;
        }
        $cart_query->close();

        $grand_total = $subtotal + $shipping_fee;

        // 2. Create the Order Record
        $order_stmt = $conn->prepare("INSERT INTO orders (customer_id, total_amount, shipping_address, payment_method, status) VALUES (?, ?, ?, ?, 'pending')");
        $order_stmt->bind_param("idss", $customer_id, $grand_total, $shipping_address, $payment_method);
        $order_stmt->execute();
        $order_id = $conn->insert_id; // Get the newly generated Order ID
        $order_stmt->close();

        // 3. Move items to order_items AND deduct from product stock
        $item_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price_at_purchase) VALUES (?, ?, ?, ?)");
        $stock_stmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");

        foreach ($items_to_order as $item) {
            // Lock in the price
            $item_stmt->bind_param("iiid", $order_id, $item['product_id'], $item['quantity'], $item['price']);
            $item_stmt->execute();

            // Deduct inventory
            $stock_stmt->bind_param("ii", $item['quantity'], $item['product_id']);
            $stock_stmt->execute();
        }
        $item_stmt->close();
        $stock_stmt->close();

        // 4. Empty the Customer's Cart
        $clear_stmt = $conn->prepare("DELETE FROM cart_items WHERE customer_id = ?");
        $clear_stmt->bind_param("i", $customer_id);
        $clear_stmt->execute();
        $clear_stmt->close();

        // Commit all changes to the database
        $conn->commit();

        // REDIRECT TO SUCCESS STATE (This now works perfectly because no HTML has been printed yet!)
        header("Location: checkout.php?success=1&order_id=" . $order_id);
        exit();

    } catch (Exception $e) {
        $conn->rollback(); // Cancel everything if an error occurs
        $error_msg = $e->getMessage();
    }
}

// =========================================================================
// UI RENDERING STARTS HERE (Now it is safe to output HTML)
// =========================================================================
require_once('includes/header.php');

// --- PART B: SUCCESS SCREEN (GET) ---
if (isset($_GET['success']) && isset($_GET['order_id'])) {
    $order_id = str_pad(intval($_GET['order_id']), 5, '0', STR_PAD_LEFT);
    ?>
    <main class="flex-grow-1 bg-light py-5 d-flex align-items-center">
        <div class="container py-5 text-center">
            <div class="card border-0 shadow-sm mx-auto p-5" style="max-width: 600px;">
                <div class="mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center bg-dark text-white rounded-circle" style="width: 80px; height: 80px;">
                        <i class="bi bi-check-lg" style="font-size: 2.5rem;"></i>
                    </div>
                </div>
                <h2 class="fw-bold text-uppercase tracking-wide mb-3" style="font-family: 'Cinzel', serif;">Order Confirmed</h2>
                <p class="text-muted mb-4">Thank you for your purchase. Your artisanal fragrances are being prepared with care.</p>
                <div class="bg-light p-4 rounded mb-4 border">
                    <p class="mb-1 text-uppercase small tracking-wide text-muted">Your Order Number</p>
                    <h3 class="fw-bold m-0 cinzel" style="color: #d1b054;">#<?php echo $order_id; ?></h3>
                </div>
                <p class="small text-muted mb-5">You will receive an email confirmation shortly. You can track the status of your order in your account dashboard.</p>
                <div class="d-flex gap-3 justify-content-center">
                    <a href="shop.php" class="btn btn-outline-dark rounded-0 px-4 py-2 text-uppercase tracking-wide small fw-bold">Continue Shopping</a>
                    <a href="profile.php" class="btn btn-dark rounded-0 px-4 py-2 text-uppercase tracking-wide small fw-bold">View My Orders</a>
                </div>
            </div>
        </div>
    </main>
    <?php
    require_once('includes/footer.php');
    exit();
}

// --- PART C: NORMAL CHECKOUT SCREEN ---

// Fetch customer data for pre-filling the form
$cust_stmt = $conn->prepare("SELECT full_name, email, phone, address FROM customers WHERE id = ?");
$cust_stmt->bind_param("i", $customer_id);
$cust_stmt->execute();
$customer = $cust_stmt->get_result()->fetch_assoc();
$cust_stmt->close();

// Fetch Cart Data for Summary
$cart_query = $conn->prepare("
    SELECT c.quantity, p.name, p.price, p.image_url, p.scent_profile 
    FROM cart_items c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.customer_id = ?
");
$cart_query->bind_param("i", $customer_id);
$cart_query->execute();
$cart_res = $cart_query->get_result();

$cart_items = [];
$subtotal = 0;
while ($row = $cart_res->fetch_assoc()) {
    $cart_items[] = $row;
    $subtotal += ($row['price'] * $row['quantity']);
}
$cart_query->close();

// If cart is empty, send them back
if (empty($cart_items)) {
    echo "<script>window.location.href = 'cart.php';</script>";
    exit();
}

$shipping_fee = 150.00;
$grand_total = $subtotal + $shipping_fee;
?>

<main class="flex-grow-1 bg-light py-5">
    <div class="container py-4">
        
        <div class="mb-5 text-center">
            <h1 class="display-6 fw-bold mb-2" style="font-family: 'Cinzel', serif;">Secure Checkout</h1>
            <p class="text-muted text-uppercase tracking-wide small">Complete your Scent 22 order</p>
        </div>

        <?php if ($error_msg): ?>
            <div class="alert alert-danger rounded-0 border-0 shadow-sm mb-4">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $error_msg; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="checkout.php">
            <div class="row g-5">
                
                <div class="col-lg-7">
                    
                    <div class="card border-0 shadow-sm rounded-0 mb-4 border-top border-dark border-3">
                        <div class="card-body p-4 p-md-5">
                            <h5 class="fw-bold text-uppercase tracking-wide mb-4" style="font-family: 'Cinzel', serif;">Contact Details</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted text-uppercase">Full Name</label>
                                    <input type="text" class="form-control rounded-0 bg-light" value="<?php echo htmlspecialchars($customer['full_name']); ?>" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted text-uppercase">Email Address</label>
                                    <input type="email" class="form-control rounded-0 bg-light" value="<?php echo htmlspecialchars($customer['email']); ?>" readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm rounded-0 mb-4">
                        <div class="card-body p-4 p-md-5">
                            <h5 class="fw-bold text-uppercase tracking-wide mb-4" style="font-family: 'Cinzel', serif;">Shipping Address</h5>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted text-uppercase">Delivery Address</label>
                                <textarea name="shipping_address" class="form-control rounded-0" rows="3" required placeholder="Street Name, Building, House No., City, Province, Zip Code"><?php echo htmlspecialchars($customer['address'] ?? ''); ?></textarea>
                            </div>
                            <div class="mb-0">
                                <label class="form-label small fw-bold text-muted text-uppercase">Contact Phone Number</label>
                                <input type="text" class="form-control rounded-0" value="<?php echo htmlspecialchars($customer['phone'] ?? ''); ?>" placeholder="e.g. +63 900 000 0000" required>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm rounded-0">
                        <div class="card-body p-4 p-md-5">
                            <h5 class="fw-bold text-uppercase tracking-wide mb-4" style="font-family: 'Cinzel', serif;">Payment Method</h5>
                            
                            <div class="form-check border p-3 mb-2 rounded bg-white">
                                <input class="form-check-input ms-1 mt-2" type="radio" name="payment_method" value="Cash on Delivery" id="payCOD" checked>
                                <label class="form-check-label ms-2 d-block" for="payCOD">
                                    <span class="fw-bold d-block">Cash on Delivery (COD)</span>
                                    <span class="small text-muted">Pay securely in cash upon receiving your package.</span>
                                </label>
                            </div>

                            <div class="form-check border p-3 mb-2 rounded bg-light">
                                <input class="form-check-input ms-1 mt-2" type="radio" name="payment_method" value="GCash" id="payGCash">
                                <label class="form-check-label ms-2 d-block" for="payGCash">
                                    <span class="fw-bold d-block">GCash E-Wallet</span>
                                    <span class="small text-muted">We will contact you with payment instructions after order confirmation.</span>
                                </label>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm rounded-0 sticky-top" style="top: 120px;">
                        <div class="card-body p-4 p-md-5 bg-white">
                            <h5 class="text-uppercase fw-bold mb-4 tracking-wide border-bottom pb-3" style="font-family: 'Cinzel', serif;">Order Summary</h5>
                            
                            <div class="cart-items-preview mb-4" style="max-height: 300px; overflow-y: auto;">
                                <?php foreach($cart_items as $item): ?>
                                    <div class="d-flex align-items-center mb-3 pe-2">
                                        <div class="position-relative">
                                            <img src="assets/img/<?php echo htmlspecialchars($item['image_url']); ?>" class="border rounded bg-light" style="width: 60px; height: 60px; object-fit: contain;">
                                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-dark border border-light">
                                                <?php echo $item['quantity']; ?>
                                            </span>
                                        </div>
                                        <div class="ms-3 flex-grow-1">
                                            <h6 class="mb-0 fw-bold cinzel" style="font-size: 0.9rem;"><?php echo htmlspecialchars($item['name']); ?></h6>
                                            <small class="text-muted fst-italic" style="font-size: 0.75rem;"><?php echo htmlspecialchars($item['scent_profile']); ?></small>
                                        </div>
                                        <div class="text-end fw-bold small">
                                            ₱<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div class="border-top pt-3">
                                <div class="d-flex justify-content-between mb-2 small">
                                    <span class="text-muted text-uppercase tracking-wide">Subtotal</span>
                                    <span class="fw-bold">₱<?php echo number_format($subtotal, 2); ?></span>
                                </div>
                                <div class="d-flex justify-content-between mb-3 small">
                                    <span class="text-muted text-uppercase tracking-wide">Premium Shipping</span>
                                    <span class="fw-bold">₱<?php echo number_format($shipping_fee, 2); ?></span>
                                </div>
                            </div>

                            <hr class="my-3 text-muted">

                            <div class="d-flex justify-content-between mb-4 align-items-center">
                                <span class="fw-bold text-uppercase tracking-wide">Grand Total</span>
                                <span class="fw-bold fs-4" style="color: #d1b054; font-family: 'Cinzel', serif;">₱<?php echo number_format($grand_total, 2); ?></span>
                            </div>

                            <button type="submit" name="place_order" class="btn btn-dark w-100 rounded-0 py-3 text-uppercase tracking-wide fw-bold mb-3 shadow-sm">
                                Place Order Now
                            </button>
                            
                            <p class="text-center text-muted m-0" style="font-size: 0.7rem;">
                                By placing your order, you agree to our Terms of Service and Privacy Policy.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </form>

    </div>
</main>

<style>
    /* Custom scrollbar for order summary preview */
    .cart-items-preview::-webkit-scrollbar { width: 5px; }
    .cart-items-preview::-webkit-scrollbar-track { background: #f1f1f1; }
    .cart-items-preview::-webkit-scrollbar-thumb { background: #ccc; border-radius: 5px; }
    .cart-items-preview::-webkit-scrollbar-thumb:hover { background: #999; }
</style>

<?php require_once('includes/footer.php'); ?>