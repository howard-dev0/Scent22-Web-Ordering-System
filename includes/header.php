<?php
// 1. Start the session at the very top
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ensure the header has DB access to check the cart
require_once(__DIR__ . '/db_connect.php');

$cart_count = 0;
$mini_cart_items = [];
$subtotal = 0;

// 2. Fetch the cart count AND items from the Database (ONLY if logged in)
if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'customer') {

    // We keep this as user_id because that's what your login script saves it as in the session
    $user_id = $_SESSION['user_id'];

    // Get total item count (FIXED: Changed WHERE user_id to WHERE customer_id)
    $stmt = $conn->prepare("SELECT SUM(quantity) as total FROM cart_items WHERE customer_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $cart_count = $row['total'] ?? 0;
    }
    $stmt->close();

    // Get the actual product details for the dropdown (FIXED: Changed WHERE c.user_id to c.customer_id)
    if ($cart_count > 0) {
        $cart_query = $conn->prepare("
            SELECT c.product_id, c.quantity, p.name, p.price, p.image_url 
            FROM cart_items c 
            JOIN products p ON c.product_id = p.id 
            WHERE c.customer_id = ?
        ");
        $cart_query->bind_param("i", $user_id);
        $cart_query->execute();
        $mc_res = $cart_query->get_result();
        while ($mc_row = $mc_res->fetch_assoc()) {
            $mini_cart_items[] = $mc_row;
            $subtotal += ($mc_row['price'] * $mc_row['quantity']);
        }
        $cart_query->close();
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scent 22 | Luxury & Artisanal Fragrances</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand fw-bold text-uppercase tracking-wide" href="index.php">Scent 22</a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto text-uppercase small fw-semibold">
                    <li class="nav-item px-2"><a class="nav-link" href="shop.php">Shop</a></li>
                    <li class="nav-item px-2"><a class="nav-link" href="shop.php?category=men">Men</a></li>
                    <li class="nav-item px-2"><a class="nav-link" href="shop.php?category=women">Women</a></li>
                    <li class="nav-item px-2"><a class="nav-link" href="shop.php?category=unisex">Unisex</a></li>
                    <li class="nav-item px-2"><a class="nav-link" href="about.php">About</a></li>
                    <li class="nav-item px-2"><a class="nav-link" href="contact.php">Contact</a></li>
                </ul>

                <ul class="navbar-nav align-items-center">

                    <li class="nav-item dropdown cart-hover position-relative mx-2">
                        <a class="nav-link text-dark position-relative d-inline-block"
                            href="<?php echo isset($_SESSION['user_id']) ? 'cart.php' : 'javascript:void(0)'; ?>"
                            id="cart-icon"
                            style="padding-right: 15px;"
                            <?php echo !isset($_SESSION['user_id']) ? 'data-guest="true"' : ''; ?>>
                            <i class="bi bi-bag fs-5"></i>
                            <span class="badge rounded-pill bg-dark position-absolute top-0 start-100 translate-middle" id="cart-badge" style="font-size: 0.65rem; margin-top: 5px; <?php echo ($cart_count > 0) ? '' : 'display:none;'; ?>">
                                <?php echo $cart_count; ?>
                            </span>
                        </a>

                        <div class="cart-dropdown-menu shadow-lg bg-white rounded border-0 p-0" style="width: 320px; max-height: 450px; overflow-y: auto;">
                            <?php if (!empty($mini_cart_items)): ?>
                                <div class="p-3 border-bottom bg-light d-flex justify-content-between align-items-center sticky-top">
                                    <span class="fw-bold small text-uppercase tracking-wide">Your Bag</span>
                                    <span class="badge bg-dark rounded-pill cart-total-badge"><?php echo $cart_count; ?></span>
                                </div>

                                <div class="cart-items p-3">
                                    <?php foreach ($mini_cart_items as $item):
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

                            <?php else: ?>
                                <div class="p-4 text-center">
                                    <i class="bi bi-bag-x fs-1 text-muted opacity-50 mb-2 d-block"></i>
                                    <p class="mb-3 text-secondary small">Your bag is currently empty.</p>
                                    <a href="shop.php" class="btn btn-outline-dark btn-sm w-100 text-uppercase tracking-wide rounded-0">Discover Scents</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </li>

                    <?php
                    if (isset($_SESSION['user_id']) && isset($_SESSION['role']) && $_SESSION['role'] === 'customer'):
                        $first_name = explode(' ', trim($_SESSION['full_name']))[0];
                    ?>
                        <li class="nav-item dropdown mx-2">
                            <a class="nav-link text-dark dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" title="Account">
                                <span class="small fw-bold text-uppercase tracking-wide me-2 d-none d-md-block"><?php echo htmlspecialchars($first_name); ?></span>
                                <i class="bi bi-person fs-5"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2 rounded-0" aria-labelledby="userDropdown">
                                <li><a class="dropdown-item small text-uppercase tracking-wide py-2" href="profile.php">My Account</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item small text-uppercase tracking-wide text-danger py-2" href="api/auth.php?action=logout">Sign Out</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item mx-2">
                            <a class="nav-link text-dark" href="login.php" title="Sign In">
                                <i class="bi bi-person fs-5"></i>
                            </a>
                        </li>
                    <?php endif; ?>

                </ul>
            </div>
        </div>
    </nav>