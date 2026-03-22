<?php 
require_once('includes/header.php'); 
require_once('includes/db_connect.php'); 

// 1. Security Check: Only logged-in customers can see this page
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    echo "<script>window.location.href = 'login.php';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];

// 2. Fetch all items from the database for this specific user
$sql = "SELECT c.product_id, c.quantity, p.name, p.price, p.image_url, p.scent_profile, p.stock 
        FROM cart_items c 
        JOIN products p ON c.product_id = p.id 
        WHERE c.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$cart_items = [];
$subtotal = 0;
while ($row = $result->fetch_assoc()) {
    $cart_items[] = $row;
    $subtotal += ($row['price'] * $row['quantity']);
}
?>

<main class="flex-grow-1 bg-light py-5">
    <div class="container py-4">
        <h1 class="display-6 mb-5" style="font-family: 'Cinzel', serif;">Your Shopping Bag</h1>

        <?php if (empty($cart_items)): ?>
            <div class="text-center py-5 bg-white shadow-sm">
                <i class="bi bi-bag-x text-muted mb-4" style="font-size: 4rem; opacity: 0.3;"></i>
                <h4 class="fw-bold text-uppercase tracking-wide">Your bag is empty</h4>
                <p class="text-muted mb-4">It looks like you haven't added any artisanal fragrances yet.</p>
                <a href="shop.php" class="btn btn-dark rounded-0 px-5 py-3 text-uppercase tracking-wide fw-bold">Discover Collections</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-0">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-borderless align-middle mb-0">
                                    <thead class="bg-white border-bottom">
                                        <tr>
                                            <th class="ps-4 py-3 text-uppercase small tracking-wide text-muted">Product</th>
                                            <th class="py-3 text-uppercase small tracking-wide text-muted text-center">Quantity</th>
                                            <th class="py-3 text-uppercase small tracking-wide text-muted text-end pe-4">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($cart_items as $item): 
                                            $item_total = $item['price'] * $item['quantity'];
                                        ?>
                                        <tr class="border-bottom cart-page-row" data-id="<?php echo $item['product_id']; ?>">
                                            <td class="ps-4 py-4">
                                                <div class="d-flex align-items-center">
                                                    <img src="assets/img/<?php echo htmlspecialchars($item['image_url']); ?>" alt="" class="rounded border" style="width: 80px; height: 80px; object-fit: cover;">
                                                    <div class="ms-3">
                                                        <h6 class="mb-1 fw-bold text-uppercase small" style="font-family: 'Cinzel', serif;"><?php echo htmlspecialchars($item['name']); ?></h6>
                                                        <p class="mb-1 text-muted small fst-italic"><?php echo htmlspecialchars($item['scent_profile']); ?></p>
                                                        <span class="text-dark fw-bold small">₱<?php echo number_format($item['price'], 2); ?></span>
                                                        <button class="btn btn-link btn-sm text-danger p-0 d-block mt-2 remove-item-btn text-decoration-none small">
                                                            <i class="bi bi-trash me-1"></i> Remove
                                                        </button>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <div class="d-inline-flex align-items-center border rounded">
                                                    <button class="btn btn-sm btn-light px-3 py-2 update-qty-btn border-0 rounded-0" data-change="-1">-</button>
                                                    <input type="text" class="form-control form-control-sm text-center border-0 fw-bold item-qty-input" value="<?php echo $item['quantity']; ?>" readonly style="width: 40px; background: transparent;">
                                                    <button class="btn btn-sm btn-light px-3 py-2 update-qty-btn border-0 rounded-0" data-change="1">+</button>
                                                </div>
                                            </td>
                                            <td class="text-end pe-4">
                                                <span class="fw-bold page-item-total" data-price="<?php echo $item['price']; ?>">
                                                    ₱<?php echo number_format($item_total, 2); ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="shop.php" class="text-dark text-decoration-none small fw-bold text-uppercase tracking-wide">
                            <i class="bi bi-arrow-left me-2"></i> Continue Shopping
                        </a>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-0 sticky-top" style="top: 120px;">
                        <div class="card-body p-4">
                            <h6 class="text-uppercase fw-bold mb-4 tracking-wide border-bottom pb-3">Order Summary</h6>
                            
                            <div class="d-flex justify-content-between mb-3 small">
                                <span class="text-muted">Subtotal</span>
                                <span class="fw-bold page-subtotal">₱<?php echo number_format($subtotal, 2); ?></span>
                            </div>
                            
                            <div class="d-flex justify-content-between mb-3 small">
                                <span class="text-muted">Shipping</span>
                                <span class="text-success fw-bold">Calculated at checkout</span>
                            </div>

                            <hr class="my-4">

                            <div class="d-flex justify-content-between mb-4">
                                <span class="fw-bold text-uppercase">Total</span>
                                <span class="fw-bold fs-5 page-subtotal" style="color: #d1b054;">₱<?php echo number_format($subtotal, 2); ?></span>
                            </div>

                            <a href="checkout.php" class="btn btn-dark w-100 rounded-0 py-3 text-uppercase tracking-wide fw-bold">
                                Proceed to Checkout
                            </a>
                            
                            <div class="mt-4 text-center">
                                <p class="text-muted" style="font-size: 0.7rem;">
                                    <i class="bi bi-shield-lock me-1"></i> Secure Checkout Guaranteed
                                </p>
                                <div class="d-flex justify-content-center gap-2 opacity-50">
                                    <i class="bi bi-credit-card fs-4"></i>
                                    <i class="bi bi-wallet2 fs-4"></i>
                                    <i class="bi bi-cash-stack fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        <?php endif; ?>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // We reuse the global updateCartAJAX function but add code to update this page's specific UI
    const originalUpdateCartAJAX = window.updateCartAJAX;

    // We override the click listener specifically for this page's bigger buttons
    document.addEventListener('click', function(e) {
        const updateBtn = e.target.closest('.update-qty-btn');
        const removeBtn = e.target.closest('.remove-item-btn');

        if (updateBtn || removeBtn) {
            const row = e.target.closest('.cart-page-row');
            if(!row) return;

            const productId = row.getAttribute('data-id');
            let action = 'update';
            let newQty = null;

            if(updateBtn) {
                const currentQty = parseInt(row.querySelector('.item-qty-input').value);
                const change = parseInt(updateBtn.getAttribute('data-change'));
                newQty = currentQty + change;
            } else {
                action = 'remove';
            }

            // Sync with DB via the API we already built
            const formData = new FormData();
            formData.append('action', action);
            formData.append('product_id', productId);
            if (newQty !== null) formData.append('quantity', newQty);

            fetch('api/cart.php', { method: 'POST', body: formData })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    // Update this page's specific UI
                    if (action === 'remove' || newQty <= 0) {
                        row.remove();
                        if (data.total_items === 0) location.reload();
                    } else {
                        const input = row.querySelector('.item-qty-input');
                        const priceSpan = row.querySelector('.page-item-total');
                        const basePrice = parseFloat(priceSpan.getAttribute('data-price'));
                        
                        input.value = newQty;
                        priceSpan.innerText = '₱' + (basePrice * newQty).toLocaleString('en-US', {minimumFractionDigits: 2});
                    }

                    // Update Subtotal on page
                    document.querySelectorAll('.page-subtotal').forEach(el => {
                        el.innerText = '₱' + data.subtotal;
                    });

                    // Sync the Header Badge and Mini-Cart Dropdown
                    const badge = document.getElementById('cart-badge');
                    if (badge) {
                        badge.innerText = data.total_items;
                        badge.style.display = data.total_items > 0 ? 'inline-block' : 'none';
                    }
                    const dropdown = document.querySelector('.cart-dropdown-menu');
                    if (dropdown && data.dropdown_html) {
                        dropdown.innerHTML = data.dropdown_html;
                    }

                } else {
                    alert(data.message);
                }
            });
        }
    });
});
</script>

<?php require_once('includes/footer.php'); ?>