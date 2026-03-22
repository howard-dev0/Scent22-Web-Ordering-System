<?php
// api/cart.php
error_reporting(E_ALL);
ini_set('display_errors', 0);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once('../includes/db_connect.php');
header('Content-Type: application/json');

// --- 1. THE LOGIN GATEKEEPER ---
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    echo json_encode(['status' => 'unauthorized', 'message' => 'Please sign in to add items to your bag.']);
    exit();
}

$user_id = $_SESSION['user_id'];
$action = $_POST['action'] ?? '';
$product_id = intval($_POST['product_id'] ?? 0);
$response_message = 'Cart updated.';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // --- 2. ADD TO CART (DATABASE WRITE) ---
    if ($action === 'add') {
        $quantity = intval($_POST['quantity'] ?? 1);
        
        $stmt = $conn->prepare("SELECT name, stock FROM products WHERE id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $product = $result->fetch_assoc();
            
            // Check if user already has this item in their DB cart
            $check_cart = $conn->prepare("SELECT quantity FROM cart_items WHERE customer_id = ? AND product_id = ?");
            $check_cart->bind_param("ii", $user_id, $product_id);
            $check_cart->execute();
            $cart_res = $check_cart->get_result();
            
            $current_qty = 0;
            if ($row = $cart_res->fetch_assoc()) {
                $current_qty = $row['quantity'];
            }
            $check_cart->close();

            // Stock Validation
            if (($current_qty + $quantity) > $product['stock']) {
                $stock_left = $product['stock'] - $current_qty;
                echo json_encode(['status' => 'error', 'message' => "Only $stock_left more left in stock."]);
                exit();
            }

            // Update existing or Insert new row
            if ($current_qty > 0) {
                $new_qty = $current_qty + $quantity;
                $update = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE customer_id = ? AND product_id = ?");
                $update->bind_param("iii", $new_qty, $user_id, $product_id);
                $update->execute();
            } else {
                $insert = $conn->prepare("INSERT INTO cart_items (customer_id, product_id, quantity) VALUES (?, ?, ?)");
                $insert->bind_param("iii", $user_id, $product_id, $quantity);
                $insert->execute();
            }
            $response_message = $product['name'] . ' added to your bag.';
        }
        $stmt->close();
    }
    
    // --- 3. UPDATE QUANTITY (+ / -) ---
    elseif ($action === 'update') {
        $new_qty = intval($_POST['quantity']);
        if ($new_qty <= 0) {
            $del = $conn->prepare("DELETE FROM cart_items WHERE customer_id = ? AND product_id = ?");
            $del->bind_param("ii", $user_id, $product_id);
            $del->execute();
            $response_message = 'Item removed from bag.';
        } else {
            $upd = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE customer_id = ? AND product_id = ?");
            $upd->bind_param("iii", $new_qty, $user_id, $product_id);
            $upd->execute();
            $response_message = 'Quantity updated.';
        }
    }
    
    // --- 3.5 REMOVE ITEM ---
    elseif ($action === 'remove') {
        $del = $conn->prepare("DELETE FROM cart_items WHERE customer_id = ? AND product_id = ?");
        $del->bind_param("ii", $user_id, $product_id);
        $del->execute();
        $response_message = 'Item removed from bag.';
    }

    // --- 4. FETCH LATEST DATA TO REFRESH UI ---
    $cart_query = $conn->prepare("
        SELECT c.product_id, c.quantity, p.name, p.price, p.image_url 
        FROM cart_items c 
        JOIN products p ON c.product_id = p.id 
        WHERE c.customer_id = ?
    ");
    $cart_query->bind_param("i", $user_id);
    $cart_query->execute();
    $cart_res = $cart_query->get_result();

    $total_items = 0;
    $subtotal = 0;
    $items_array = [];
    while ($item = $cart_res->fetch_assoc()) {
        $total_items += $item['quantity'];
        $subtotal += ($item['price'] * $item['quantity']);
        $items_array[] = $item;
    }
    $cart_query->close();

    // Generate HTML for the sliding mini-cart
    ob_start();
    if ($total_items > 0) {
        ?>
        <div class="p-3 border-bottom bg-light d-flex justify-content-between align-items-center sticky-top">
            <span class="fw-bold small text-uppercase tracking-wide">Your Bag</span>
            <span class="badge bg-dark rounded-pill cart-total-badge"><?php echo $total_items; ?></span>
        </div>
        <div class="cart-items p-3">
            <?php foreach($items_array as $item): 
                $item_total = $item['price'] * $item['quantity'];
            ?>
                <div class="d-flex align-items-center mb-3 cart-item-row" data-id="<?php echo $item['product_id']; ?>">
                    <img src="assets/img/<?php echo htmlspecialchars($item['image_url']); ?>" style="width: 50px; height: 50px; object-fit: cover;" class="rounded border">
                    <div class="ms-3 flex-grow-1">
                        <h6 class="mb-0 small fw-bold text-truncate" style="max-width: 140px; font-family: 'Cinzel', serif;"><?php echo htmlspecialchars($item['name']); ?></h6>
                        <div class="d-flex align-items-center mt-2 border rounded" style="width: 85px; height: 28px;">
                            <button class="btn btn-sm btn-light px-2 py-0 update-qty-btn border-0" data-change="-1" style="font-size: 0.8rem; height: 100%;">-</button>
                            <input type="text" class="form-control form-control-sm text-center border-0 px-0 py-0 item-qty-input fw-bold" value="<?php echo $item['quantity']; ?>" readonly style="background: transparent; height: 100%; font-size: 0.8rem;">
                            <button class="btn btn-sm btn-light px-2 py-0 update-qty-btn border-0" data-change="1" style="font-size: 0.8rem; height: 100%;">+</button>
                        </div>
                    </div>
                    <div class="text-end ms-2">
                        <span class="d-block fw-bold small mb-2 item-price" data-price="<?php echo $item['price']; ?>">₱<?php echo number_format($item_total, 2); ?></span>
                        <button class="btn btn-link text-danger p-0 remove-item-btn text-decoration-none small"><i class="bi bi-trash"></i> Remove</button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="p-3 border-top bg-light sticky-bottom">
            <div class="d-flex justify-content-between mb-3">
                <span class="fw-bold text-uppercase small tracking-wide">Subtotal:</span>
                <span class="fw-bold fs-6 global-cart-subtotal" style="color: #d1b054;">₱<?php echo number_format($subtotal, 2); ?></span>
            </div>
            <a href="cart.php" class="btn btn-dark w-100 text-uppercase tracking-wide py-2 small fw-bold rounded-0">Checkout</a>
        </div>
        <?php
    } else {
        ?>
        <div class="p-4 text-center">
            <i class="bi bi-bag-x fs-1 text-muted opacity-50 mb-2 d-block"></i>
            <p class="mb-3 text-secondary small">Your bag is currently empty.</p>
            <a href="shop.php" class="btn btn-outline-dark btn-sm w-100 text-uppercase tracking-wide rounded-0">Discover Scents</a>
        </div>
        <?php
    }
    $dropdown_html = ob_get_clean();

    echo json_encode([
        'status' => 'success', 
        'total_items' => $total_items,
        'subtotal' => number_format($subtotal, 2),
        'message' => $response_message,
        'dropdown_html' => $dropdown_html
    ]);
    exit();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit();
}
?>