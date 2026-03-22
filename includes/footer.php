<footer class="bg-dark text-light pt-5 pb-3 mt-auto">
    <div class="container py-4">
        <div class="row gy-4">
            
            <div class="col-lg-3 col-md-6">
                <h6 class="text-uppercase fw-bold mb-3 tracking-wide">Scent 22</h6>
                <p class="text-muted small pe-3">
                    Welcome to Scent 22, the ultimate destination for luxury and artisanal fragrances.
                </p>
                <div class="d-flex gap-3 mt-4">
                    <a href="https://x.com/x_scent22" class="text-light fs-5 social-hover"><i class="bi bi-twitter-x"></i></a>
                    <a href="https://www.tiktok.com/@justinesamaco8?_r=1&_t=ZS-94kg8JgGq29" class="text-light fs-5 social-hover"><i class="bi bi-tiktok"></i></a>
                    <a href="https://ph.pinterest.com/infoscent22/" class="text-light fs-5 social-hover"><i class="bi bi-pinterest"></i></a>
                    <a href="https://www.facebook.com/Scent22" class="text-light fs-5 social-hover"><i class="bi bi-facebook"></i></a>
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
                    <li class="mb-2"><a href="shop.php?category=bestsellers" class="text-muted text-decoration-none footer-link">Best Sellers</a></li>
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
document.addEventListener('DOMContentLoaded', function() {
    
    // Function to send AJAX to cart.php
    function updateCartAJAX(action, productId, newQty) {
        const formData = new FormData();
        formData.append('action', action);
        formData.append('product_id', productId);
        if (newQty !== null) formData.append('quantity', newQty);

        fetch('api/cart.php', { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                
                // 1. Update the Global Badge
                const badge = document.getElementById('cart-badge');
                if (badge) {
                    badge.innerText = data.total_items;
                    badge.style.display = data.total_items > 0 ? 'inline-block' : 'none';
                }
                
                // 2. Instantly refresh the Dropdown HTML
                const dropdown = document.querySelector('.cart-dropdown-menu');
                if (dropdown && data.dropdown_html) {
                    dropdown.innerHTML = data.dropdown_html;
                }

                // 3. If they are on the actual cart.php page and empty it, reload the page
                if (data.total_items === 0 && window.location.pathname.includes('cart.php')) {
                    location.reload(); 
                }

            } else {
                alert(data.message); // Show stock limit errors
            }
        })
        .catch(error => console.error("Cart Update Error:", error));
    }

    // Attach listener to the whole dropdown to catch dynamic clicks
    // Notice we use "document" instead of the dropdown directly, so it catches freshly injected HTML too
    document.addEventListener('click', function(e) {
        
        // Handle + / - Buttons
        const updateBtn = e.target.closest('.update-qty-btn');
        if (updateBtn) {
            e.preventDefault();
            e.stopPropagation(); // Keep dropdown open
            
            const row = updateBtn.closest('.cart-item-row');
            if(row) {
                const productId = row.getAttribute('data-id');
                const currentQty = parseInt(row.querySelector('.item-qty-input').value);
                const change = parseInt(updateBtn.getAttribute('data-change'));
                
                updateCartAJAX('update', productId, currentQty + change);
            }
        }

        // Handle Remove Trash Can
        const removeBtn = e.target.closest('.remove-item-btn');
        if (removeBtn) {
            e.preventDefault();
            e.stopPropagation(); // Keep dropdown open
            
            const row = removeBtn.closest('.cart-item-row');
            if(row) {
                const productId = row.getAttribute('data-id');
                updateCartAJAX('remove', productId, null);
            }
        }
    });
});
</script>
</body>
</html>