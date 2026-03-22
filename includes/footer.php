<footer class="bg-dark text-light pt-5 pb-3 mt-auto">
    <div class="container py-4">
        <div class="row gy-4">
            
            <div class="col-lg-3 col-md-6">
                <h6 class="text-uppercase fw-bold mb-3 tracking-wide">Scent 22</h6>
                <p class="text-muted small pe-3">
                    Welcome to Scent 22, the ultimate destination for luxury and artisanal fragrances.
                </p>
                <div class="d-flex gap-3 mt-4">
                    <a href="https://x.com/x_scent22" target="_blank" class="text-light fs-5 social-hover"><i class="bi bi-twitter-x"></i></a>
                    <a href="https://www.tiktok.com/@scent22.ph" target="_blank" class="text-light fs-5 social-hover"><i class="bi bi-tiktok"></i></a>
                    <a href="https://ph.pinterest.com/infoscent22/" target="_blank" class="text-light fs-5 social-hover"><i class="bi bi-pinterest"></i></a>
                    <a href="https://www.facebook.com/Scent22" target="_blank" class="text-light fs-5 social-hover"><i class="bi bi-facebook"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="text-uppercase fw-bold mb-3 tracking-wide">Quick Links</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="index.php" class="text-muted text-decoration-none footer-link">Home</a></li>
                    <li class="mb-2"><a href="shop.php" class="text-muted text-decoration-none footer-link">Shop</a></li>
                    <li class="mb-2"><a href="about.php" class="text-muted text-decoration-none footer-link">About</a></li>
                    <li class="mb-2"><a href="cart.php" class="text-muted text-decoration-none footer-link">Cart</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="text-uppercase fw-bold mb-3 tracking-wide">Collections</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="shop.php?category=men" class="text-muted text-decoration-none footer-link">Men's</a></li>
                    <li class="mb-2"><a href="shop.php?category=women" class="text-muted text-decoration-none footer-link">Women's</a></li>
                    <li class="mb-2"><a href="shop.php?category=unisex" class="text-muted text-decoration-none footer-link">Unisex</a></li>
                    <li class="mb-2"><a href="shop.php?sort=recommended" class="text-muted text-decoration-none footer-link">Best Sellers</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="text-uppercase fw-bold mb-3 tracking-wide">Contact Us</h6>
                <p class="text-muted small mb-3">Need help? We're always here for you and ready to help.</p>
                <ul class="list-unstyled text-muted small">
                    <li class="mb-2 d-flex align-items-center"><i class="bi bi-envelope fs-6 me-2"></i> info.scent22@gmail.com</li>
                    <li class="mb-2 d-flex align-items-center"><i class="bi bi-telephone fs-6 me-2"></i> 09082430328</li>
                    <li class="d-flex align-items-start mt-2">
                        <i class="bi bi-geo-alt fs-6 me-2 mt-1"></i> 
                        <span>Novaliches, Quezon City,<br>Metro Manila</span>
                    </li>
                </ul>
            </div>
            
        </div>
        
        <div class="row mt-5 pt-4 border-top border-secondary">
            <div class="col-12 text-center">
                <small class="text-muted">&copy; <?php echo date("Y"); ?> Scent 22. All Rights Reserved.</small>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>

<script>
    // 1. Make the function globally available for cart.php
    window.updateCartAJAX = function(action, productId, newQty) {
        const formData = new FormData();
        formData.append('action', action);
        formData.append('product_id', productId);
        if (newQty !== null) formData.append('quantity', newQty);

        fetch('api/cart.php', { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                const badge = document.getElementById('cart-badge');
                if (badge) {
                    badge.innerText = data.total_items;
                    badge.style.display = data.total_items > 0 ? 'inline-block' : 'none';
                }
                
                const dropdown = document.querySelector('.cart-dropdown-menu');
                if (dropdown && data.dropdown_html) {
                    dropdown.innerHTML = data.dropdown_html;
                }

                if (data.total_items === 0 && window.location.pathname.includes('cart.php')) {
                    location.reload();
                }
            } else if (data.status === 'unauthorized') {
                if(window.authOffcanvas) window.authOffcanvas.show();
            } else {
                alert(data.message);
            }
        })
        .catch(error => console.error("Cart Update Error:", error));
    };

    document.addEventListener('DOMContentLoaded', function() {
        // --- GLOBAL AUTH PANEL SETUP ---
        const authPanelHTML = `
        <div class="offcanvas offcanvas-end shadow" tabindex="-1" id="authOffcanvas" aria-labelledby="authOffcanvasLabel" style="border-left: none;">
          <div class="offcanvas-header border-bottom bg-light">
            <h6 class="offcanvas-title fw-bold text-uppercase tracking-wide" id="authOffcanvasLabel" style="font-family: 'Cinzel', serif;">Authentication</h6>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
          </div>
          <div class="offcanvas-body d-flex flex-column justify-content-center align-items-center text-center p-5">
            <i class="bi bi-person-lock text-dark mb-4" style="font-size: 4rem; opacity: 0.8;"></i>
            <h5 class="fw-bold text-uppercase tracking-wide mb-3" style="font-family: 'Cinzel', serif;">Sign In Required</h5>
            <p class="text-muted small mb-5">You must be logged into a client account to access your bag and artisanal fragrances.</p>
            <div class="mt-auto w-100">
                <div class="d-flex align-items-center justify-content-center mb-3 text-muted small tracking-wide text-uppercase">
                    <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                    Redirecting to secure login...
                </div>
                <a href="login.php" class="btn btn-dark w-100 rounded-0 text-uppercase tracking-wide py-3 fw-bold">Sign In Now</a>
            </div>
          </div>
        </div>`;

        document.body.insertAdjacentHTML('beforeend', authPanelHTML);
        const authOffcanvasElement = document.getElementById('authOffcanvas');
        window.authOffcanvas = new bootstrap.Offcanvas(authOffcanvasElement);

        // --- INTERCEPT CART ICON CLICK ---
        const cartIcon = document.getElementById('cart-icon');
        if (cartIcon) {
            cartIcon.addEventListener('click', function(e) {
                if (this.hasAttribute('data-guest')) {
                    e.preventDefault();
                    window.authOffcanvas.show();
                    setTimeout(() => { window.location.href = 'login.php'; }, 2500);
                }
            });
        }

        // --- GLOBAL CLICK LISTENERS FOR DROPDOWN (+/- buttons) ---
        document.addEventListener('click', function(e) {
            const updateBtn = e.target.closest('.update-qty-btn');
            if (updateBtn) {
                e.preventDefault();
                e.stopPropagation(); 
                const row = updateBtn.closest('.cart-item-row');
                if(row) {
                    const productId = row.getAttribute('data-id');
                    const currentQty = parseInt(row.querySelector('.item-qty-input').value);
                    const change = parseInt(updateBtn.getAttribute('data-change'));
                    window.updateCartAJAX('update', productId, currentQty + change);
                }
            }

            const removeBtn = e.target.closest('.remove-item-btn');
            if (removeBtn) {
                e.preventDefault();
                e.stopPropagation(); 
                const row = removeBtn.closest('.cart-item-row');
                if(row) {
                    const productId = row.getAttribute('data-id');
                    window.updateCartAJAX('remove', productId, null);
                }
            }
        });
    });
</script>

</body>
</html>