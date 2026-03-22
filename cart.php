<?php 
require_once('includes/header.php'); 
require_once('includes/db_connect.php'); 

// 1. Security Check: Only logged-in customers can see this page
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    echo "<script>window.location.href = 'login.php';</script>";
    exit();
}

$customer_id = $_SESSION['user_id'];

// 2. Fetch all items from the database for this specific customer
$sql = "SELECT c.product_id, c.quantity, p.name, p.price, p.image_url, p.scent_profile, p.stock 
        FROM cart_items c 
        JOIN products p ON c.product_id = p.id 
        WHERE c.customer_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();

$cart_items = [];
$subtotal = 0;
while ($row = $result->fetch_assoc()) {
    $cart_items[] = $row;
    $subtotal += ($row['price'] * $row['quantity']);
}
$stmt->close();
?>

<main class="flex-grow-1 bg-light py-5">
    <div class="container py-4">
        
        <div class="mb-5">
            <h1 class="display-6 fw-bold mb-2" style="font-family: 'Cinzel', serif;">Your Shopping Bag</h1>
            <a href="shop.php" class="text-muted text-decoration-none small text-uppercase tracking-wide hover-accent">
                <i class="bi bi-arrow-left me-1"></i> Continue Shopping
            </a>
        </div>

        <?php if (empty($cart_items)): ?>
            <div class="text-center py-5 bg-white shadow-sm border rounded-0">
                <i class="bi bi-bag-x text-muted mb-4 d-block" style="font-size: 4rem; opacity: 0.3;"></i>
                <h4 class="fw-bold text-uppercase tracking-wide" style="font-family: 'Cinzel', serif;">Your bag is empty</h4>
                <p class="text-muted mb-4">It looks like you haven't added any artisanal fragrances yet.</p>
                <a href="shop.php" class="btn btn-dark rounded-0 px-5 py-3 text-uppercase tracking-wide fw-bold">Discover Collections</a>
            </div>
        <?php else: ?>
            <div class="row g-5">
                
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-0 border-top border-dark border-3">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-borderless align-middle mb-0">
                                    <thead class="bg-light border-bottom">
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
                                                    <?php if ($item['image_url']): ?>
                                                        <img src="assets/img/<?php echo htmlspecialchars($item['image_url']); ?>" alt="" class="rounded border" style="width: 80px; height: 80px; object-fit: contain; background: #fff;">
                                                    <?php else: ?>
                                                        <div class="rounded border d-flex align-items-center justify-content-center bg-light" style="width: 80px; height: 80px;"><i class="bi bi-image text-muted"></i></div>
                                                    <?php endif; ?>
                                                    
                                                    <div class="ms-4">
                                                        <h6 class="mb-1 fw-bold text-uppercase" style="font-family: 'Cinzel', serif; font-size: 1rem;"><?php echo htmlspecialchars($item['name']); ?></h6>
                                                        <p class="mb-1 text-muted small fst-italic"><?php echo htmlspecialchars($item['scent_profile']); ?></p>
                                                        <span class="text-dark fw-bold small" style="color: #d1b054 !important;">₱<?php echo number_format($item['price'], 2); ?></span>
                                                        <button class="btn btn-link btn-sm text-danger p-0 d-block mt-2 cart-page-remove text-decoration-none small text-uppercase tracking-wide" style="font-size: 0.7rem;">
                                                            <i class="bi bi-trash me-1"></i> Remove
                                                        </button>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <div class="d-inline-flex align-items-center border rounded">
                                                    <button class="btn btn-sm btn-light px-3 py-2 cart-page-update border-0 rounded-0" data-change="-1">-</button>
                                                    <input type="text" class="form-control form-control-sm text-center border-0 fw-bold cart-page-qty" value="<?php echo $item['quantity']; ?>" readonly style="width: 45px; background: transparent;">
                                                    <button class="btn btn-sm btn-light px-3 py-2 cart-page-update border-0 rounded-0" data-change="1">+</button>
                                                </div>
                                            </td>
                                            <td class="text-end pe-4">
                                                <span class="fw-bold page-item-total fs-6" data-price="<?php echo $item['price']; ?>">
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
                </div>

                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-0 sticky-top" style="top: 120px;">
                        <div class="card-body p-4 bg-white">
                            <h6 class="text-uppercase fw-bold mb-4 tracking-wide border-bottom pb-3" style="font-family: 'Cinzel', serif;">Order Summary</h6>
                            
                            <div class="d-flex justify-content-between mb-3 small">
                                <span class="text-muted text-uppercase tracking-wide">Subtotal</span>
                                <span class="fw-bold page-subtotal">₱<?php echo number_format($subtotal, 2); ?></span>
                            </div>
                            
                            <div class="d-flex justify-content-between mb-3 small">
                                <span class="text-muted text-uppercase tracking-wide">Shipping</span>
                                <span class="text-success fw-bold">Calculated at checkout</span>
                            </div>

                            <hr class="my-4 text-muted">

                            <div class="d-flex justify-content-between mb-4">
                                <span class="fw-bold text-uppercase tracking-wide">Total</span>
                                <span class="fw-bold fs-4 page-subtotal" style="color: #d1b054; font-family: 'Cinzel', serif;">₱<?php echo number_format($subtotal, 2); ?></span>
                            </div>

                            <a href="checkout.php" class="btn btn-dark w-100 rounded-0 py-3 text-uppercase tracking-wide fw-bold mb-3 shadow-sm">
                                Proceed to Checkout
                            </a>
                            
                            <div class="text-center">
                                <p class="text-muted mb-2" style="font-size: 0.7rem; letter-spacing: 1px;">
                                    <i class="bi bi-shield-lock me-1"></i> SECURE ENCRYPTED CHECKOUT
                                </p>
                                <div class="d-flex justify-content-center gap-3 opacity-50">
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
    
    // We isolate the click events for this specific page to ensure live math calculation works perfectly
    const actionButtons = document.querySelectorAll('.cart-page-update, .cart-page-remove');
    
    actionButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation(); // Stops the global footer.php script from interfering

            const row = this.closest('.cart-page-row');
            if(!row) return;

            const productId = row.getAttribute('data-id');
            let action = this.classList.contains('cart-page-remove') ? 'remove' : 'update';
            let newQty = null;

            if (action === 'update') {
                const currentQty = parseInt(row.querySelector('.cart-page-qty').value);
                const change = parseInt(this.getAttribute('data-change'));
                newQty = currentQty + change;
                if (newQty < 1) return; // Optional: Prevent quantity from going below 1 via minus button
            }

            // Sync with DB API
            const formData = new FormData();
            formData.append('action', action);
            formData.append('product_id', productId);
            if (newQty !== null) formData.append('quantity', newQty);

            fetch('api/cart.php', { method: 'POST', body: formData })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    
                    // 1. Update this page's specific UI
                    if (action === 'remove' || newQty <= 0) {
                        row.remove();
                        // If cart is completely empty, refresh to show the "Empty Cart" UI screen
                        if (data.total_items === 0) location.reload();
                    } else {
                        // Update the Row's Quantity and Item Total live
                        const input = row.querySelector('.cart-page-qty');
                        const priceSpan = row.querySelector('.page-item-total');
                        const basePrice = parseFloat(priceSpan.getAttribute('data-price'));
                        
                        input.value = newQty;
                        priceSpan.innerText = '₱' + (basePrice * newQty).toLocaleString('en-US', {minimumFractionDigits: 2});
                    }

                    // 2. Update Global Subtotals on page
                    document.querySelectorAll('.page-subtotal').forEach(el => {
                        el.innerText = '₱' + data.subtotal;
                    });

                    // 3. Sync the Header Badge and Mini-Cart Dropdown silently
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
                    alert(data.message); // Show out-of-stock messages
                }
            })
            .catch(err => console.error("Error updating cart:", err));
        });
    });
});
</script>

<?php require_once('includes/footer.php'); ?>