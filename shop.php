<?php
require_once('includes/header.php');
require_once('includes/db_connect.php');

// --- NEW: URL Builder Helper Function ---
// This allows customers to combine filters (e.g., Men + Under 150) without losing variables
function buildUrl($new_param, $value)
{
    $params = $_GET; // Grab existing URL parameters
    if ($value === 'all') {
        unset($params[$new_param]); // Remove parameter if 'all' is selected to keep URLs clean
    } else {
        $params[$new_param] = $value; // Add or update the new parameter
    }
    return 'shop.php?' . http_build_query($params); // Stitch it back into a valid URL string
}

// 1. Handle URL Parameters for Filtering and Sorting
$current_category = $_GET['category'] ?? 'all';
$current_sort = $_GET['sort'] ?? 'newest';
$current_price = $_GET['price'] ?? 'all'; // NEW: Capture the price filter

// Build the SQL Query dynamically based on user selections
$sql = "SELECT * FROM products WHERE 1=1";

// Apply Category Filter 
$valid_categories = ['men', 'women', 'unisex'];
if (in_array($current_category, $valid_categories)) {
    $sql .= " AND category = '" . $conn->real_escape_string($current_category) . "'";
}

// NEW: Apply Price Filter 
if ($current_price === 'under_150') {
    $sql .= " AND price < 150.00";
} elseif ($current_price === '150_250') {
    $sql .= " AND price BETWEEN 150.00 AND 250.00";
} elseif ($current_price === 'over_250') {
    $sql .= " AND price > 250.00";
}

// Apply Sorting Logic
if ($current_sort === 'recommended') {
    $sql .= " ORDER BY (is_featured = 1 OR is_recommended = 1) DESC, created_at DESC";
} elseif ($current_sort === 'price_low') {
    $sql .= " ORDER BY price ASC";
} elseif ($current_sort === 'price_high') {
    $sql .= " ORDER BY price DESC";
} else {
    $sql .= " ORDER BY created_at DESC"; // Default
}
?>

<main class="flex-grow-1 bg-white py-5">
    <div class="container py-4">

        <div class="row mb-5 align-items-end">
            <div class="col-md-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-2 small text-uppercase tracking-wide">
                        <li class="breadcrumb-item"><a href="index.php" class="text-muted text-decoration-none hover-accent">Home</a></li>
                        <li class="breadcrumb-item active text-dark fw-bold" aria-current="page">Shop</li>
                    </ol>
                </nav>
                <h1 class="display-5 mb-0" style="font-family: 'Cinzel', serif;">OUR COLLECTION</h1>
            </div>

            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <div class="d-inline-flex align-items-center">
                    <span class="text-muted small text-uppercase tracking-wide me-3">Sort By:</span>
                    <select id="sortSelect" class="form-select border-0 border-bottom rounded-0 shadow-none bg-transparent fw-semibold" style="width: 200px; cursor: pointer;" onchange="updateSort(this.value)">
                        <option value="newest" <?php echo ($current_sort == 'newest') ? 'selected' : ''; ?>>Newest Arrivals</option>
                        <option value="recommended" <?php echo ($current_sort == 'recommended') ? 'selected' : ''; ?>>Recommended</option>
                        <option value="price_low" <?php echo ($current_sort == 'price_low') ? 'selected' : ''; ?>>Price: Low to High</option>
                        <option value="price_high" <?php echo ($current_sort == 'price_high') ? 'selected' : ''; ?>>Price: High to Low</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="row">
            <aside class="col-lg-3 d-none d-lg-block pe-5">
                <div class="sticky-top" style="top: 120px; z-index: 1;">

                    <h6 class="text-uppercase fw-bold mb-4 tracking-wide">Categories</h6>
                    <ul class="list-unstyled filter-list mb-5">
                        <li class="mb-3">
                            <a href="<?php echo buildUrl('category', 'all'); ?>" class="<?php echo ($current_category == 'all') ? 'active-filter' : ''; ?>">All Fragrances</a>
                        </li>
                        <li class="mb-3">
                            <a href="<?php echo buildUrl('category', 'men'); ?>" class="<?php echo ($current_category == 'men') ? 'active-filter' : ''; ?>">Men's Collection</a>
                        </li>
                        <li class="mb-3">
                            <a href="<?php echo buildUrl('category', 'women'); ?>" class="<?php echo ($current_category == 'women') ? 'active-filter' : ''; ?>">Women's Collection</a>
                        </li>
                        <li class="mb-3">
                            <a href="<?php echo buildUrl('category', 'unisex'); ?>" class="<?php echo ($current_category == 'unisex') ? 'active-filter' : ''; ?>">Unisex Collection</a>
                        </li>
                    </ul>

                    <h6 class="text-uppercase fw-bold mb-4 tracking-wide border-top pt-4">Price Range</h6>
                    <ul class="list-unstyled filter-list">
                        <li class="mb-3">
                            <a href="<?php echo buildUrl('price', 'all'); ?>" class="<?php echo ($current_price == 'all') ? 'active-filter' : ''; ?>">All Prices</a>
                        </li>
                        <li class="mb-3">
                            <a href="<?php echo buildUrl('price', 'under_150'); ?>" class="<?php echo ($current_price == 'under_150') ? 'active-filter' : ''; ?>">Under ₱150.00</a>
                        </li>
                        <li class="mb-3">
                            <a href="<?php echo buildUrl('price', '150_250'); ?>" class="<?php echo ($current_price == '150_250') ? 'active-filter' : ''; ?>">₱150.00 - ₱250.00</a>
                        </li>
                        <li class="mb-3">
                            <a href="<?php echo buildUrl('price', 'over_250'); ?>" class="<?php echo ($current_price == 'over_250') ? 'active-filter' : ''; ?>">Over ₱250.00</a>
                        </li>
                    </ul>

                    <?php if ($current_category !== 'all' || $current_price !== 'all'): ?>
                        <div class="mt-4">
                            <a href="shop.php" class="text-danger small text-uppercase tracking-wide text-decoration-none"><i class="bi bi-x-circle me-1"></i> Clear Filters</a>
                        </div>
                    <?php endif; ?>

                </div>
            </aside>

            <div class="col-lg-9">
                <div class="row g-4">

                    <?php
                    // Execute the dynamic query
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            // Sanitize output
                            $id = $row['id'];
                            $name = htmlspecialchars($row['name']);
                            $category = htmlspecialchars($row['category']);
                            $scent_profile = htmlspecialchars($row['scent_profile']);
                            $price = number_format($row['price'], 2);
                            $image = htmlspecialchars($row['image_url']);
                            $stock = intval($row['stock']);

                            $is_featured = $row['is_featured'];
                            $is_recommended = $row['is_recommended'];
                    ?>

                            <div class="col-md-4 col-sm-6">
                                <div class="card product-card h-100 p-3">

                                    <?php if ($is_featured): ?>
                                        <span class="badge bg-dark text-white border sale-badge position-absolute rounded-0 tracking-wide">FEATURED</span>
                                    <?php elseif ($is_recommended): ?>
                                        <span class="badge bg-secondary text-white border sale-badge position-absolute rounded-0 tracking-wide">RECOMMENDED</span>
                                    <?php endif; ?>

                                    <div class="text-center mb-3 p-4 bg-light" style="height: 250px; border-radius: 4px;">
                                        <img src="assets/img/<?php echo $image; ?>" alt="<?php echo $name; ?>" class="img-fluid h-100" style="object-fit: contain;">
                                    </div>

                                    <div class="card-body p-0 position-relative d-flex flex-column">
                                        <span class="text-muted small text-uppercase tracking-wide"><?php echo $category; ?></span>
                                        <h6 class="mt-1 mb-1 text-uppercase fw-bold" style="font-family: 'Cinzel', serif; font-size: 0.95rem;"><?php echo $name; ?></h6>
                                        <span class="small text-muted mb-2 d-block fst-italic"><?php echo $scent_profile; ?></span>

                                        <div class="price-block mb-3 mt-auto">
                                            <span class="fw-bold fs-6" style="color: #d1b054;">₱ <?php echo $price; ?></span>
                                        </div>

                                        <form action="api/cart.php" method="POST" class="mt-auto add-to-cart-form">
                                            <input type="hidden" name="action" value="add">
                                            <input type="hidden" name="product_id" value="<?php echo $id; ?>">
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" class="btn btn-outline-dark w-100 rounded-0 text-uppercase tracking-wide small py-2">Add to Cart</button>
                                        </form>
                                    </div>

                                </div>
                            </div>

                    <?php
                        }
                    } else {
                        // Empty State Fallback
                        echo "<div class='col-12 text-center py-5'>";
                        echo "<i class='bi bi-droplet text-muted fs-1 mb-3 d-block opacity-50'></i>";
                        echo "<h5 class='text-muted' style='font-family: \"Cinzel\", serif;'>No fragrances match your filters.</h5>";
                        echo "<a href='shop.php' class='btn btn-outline-dark mt-3 rounded-0 text-uppercase tracking-wide small'>Clear Filters</a>";
                        echo "</div>";
                    }
                    ?>

                </div>
            </div>
        </div>
    </div>
</main>

<script>
    function updateSort(sortValue) {
        const urlParams = new URLSearchParams(window.location.search);
        urlParams.set('sort', sortValue);
        window.location.href = window.location.pathname + '?' + urlParams.toString();
    }
</script>



<style>
    /* Animation classes for the flying image and cart bump */
    .flying-img {
        position: fixed;
        z-index: 9999;
        transition: all 0.8s cubic-bezier(0.25, 1, 0.5, 1);
        border-radius: 50%;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        pointer-events: none;
    }

    .cart-bump {
        transform: scale(1.3);
        transition: transform 0.2s ease-out;
        color: #d1b054 !important;
        /* flashes gold */
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {

                const cartForms = document.querySelectorAll('.add-to-cart-form');
                const cartIcon = document.getElementById('cart-icon');
                const cartBadge = document.getElementById('cart-badge');

                cartForms.forEach(form => {
                    form.addEventListener('submit', function(e) {
                        e.preventDefault(); // Stop the page from reloading!

                        const submitBtn = this.querySelector('button');
                        const originalText = submitBtn.innerText;
                        submitBtn.innerText = 'Adding...';
                        submitBtn.disabled = true;

                        // 1. Send data to background (AJAX)
                        const formData = new FormData(this);
                        formData.append('ajax', '1');

                        fetch('api/cart.php', {
                                method: 'POST',
                                body: formData
                            })
                            .then(response => response.json())
                            .then(data => {

                                // 1. FORCED REDIRECT LOGIC
                                if (data.status === 'unauthorized') {
                                    console.log("Unauthorized detected. Showing panel...");

                                    // Show the Bootstrap Offcanvas
                                    authOffcanvas.show();

                                    // Force the redirect after 2.5 seconds
                                    setTimeout(function() {
                                        console.log("Redirecting now...");
                                        window.location.assign('login.php'); // .assign is often more reliable than .href
                                    }, 2500);

                                    return; // Exit the script
                                }

                                // 2. SUCCESS LOGIC
                                if (data.status === 'success') {
                                    const productCard = this.closest('.product-card');
                                    const productImg = productCard.querySelector('img');
                                    flyToCart(productImg, cartIcon);

                                    setTimeout(() => {
                                        if (cartBadge) {
                                            cartBadge.innerText = data.total_items;
                                            cartBadge.style.display = 'inline-block';
                                        }

                                        const dropdowns = document.querySelectorAll('.cart-dropdown-menu');
                                        if (data.dropdown_html) {
                                            dropdowns.forEach(menu => {
                                                menu.innerHTML = data.dropdown_html;
                                            });
                                        }
                                        showToast(data.message, 'success');
                                    }, 800);
                                } else {
                                    showToast(data.message, 'error');
                                }
                            })
                    });

                    // The Magic Animation Function
                    function flyToCart(imgElement, targetElement) {
                        if (!imgElement || !targetElement) return;

                        // Get starting and ending coordinates
                        const startRect = imgElement.getBoundingClientRect();
                        const endRect = targetElement.getBoundingClientRect();

                        // Create a clone of the image
                        const clone = imgElement.cloneNode(true);
                        clone.classList.add('flying-img');

                        // Set initial starting position
                        clone.style.top = startRect.top + 'px';
                        clone.style.left = startRect.left + 'px';
                        clone.style.width = startRect.width + 'px';
                        clone.style.height = startRect.height + 'px';
                        document.body.appendChild(clone);

                        // Force browser to register the starting position before moving it
                        clone.getBoundingClientRect();

                        // Move it to the cart and shrink it
                        clone.style.top = (endRect.top + (endRect.height / 2) - 10) + 'px';
                        clone.style.left = (endRect.left + (endRect.width / 2) - 10) + 'px';
                        clone.style.width = '20px';
                        clone.style.height = '20px';
                        clone.style.opacity = '0.2';

                        // Clean up and bump the cart icon after animation finishes
                        setTimeout(() => {
                            clone.remove();
                            targetElement.classList.add('cart-bump');
                            setTimeout(() => targetElement.classList.remove('cart-bump'), 200);
                        }, 800);
                    }
                });
</script>


<div id="toast-container" class="position-fixed bottom-0 end-0 p-4" style="z-index: 1055; display: flex; flex-direction: column; gap: 10px;"></div>

<div id="toast-container" class="position-fixed bottom-0 end-0 p-4" style="z-index: 1055; display: flex; flex-direction: column; gap: 10px;"></div>

<style>
    /* CSS for Flying Animation */
    .flying-img {
        position: fixed;
        z-index: 9999;
        transition: all 0.8s cubic-bezier(0.25, 1, 0.5, 1);
        border-radius: 50%;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
        pointer-events: none !important;
        /* Forces mouse to ignore the stuck image just in case */
        object-fit: cover;
    }

    .cart-bump {
        transform: scale(1.2);
        transition: transform 0.2s ease-out;
        color: #d1b054 !important;
    }

    /* CSS for Custom Toast Notifications */
    .custom-toast {
        min-width: 250px;
        background: #fff;
        border-left: 4px solid #333;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        padding: 15px 20px;
        transform: translateX(120%);
        transition: transform 0.3s ease-out;
        display: flex;
        align-items: center;
        font-family: 'Poppins', sans-serif;
        font-size: 0.9rem;
    }

    .custom-toast.show {
        transform: translateX(0);
    }

    .custom-toast.error {
        border-left-color: #dc3545;
    }

    .custom-toast.success {
        border-left-color: #198754;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        if (window.scent22ShopCartInitialized) return;
        window.scent22ShopCartInitialized = true;

        const cartForms = document.querySelectorAll('.add-to-cart-form');
        const cartIcon = document.getElementById('cart-icon');
        const cartBadge = document.getElementById('cart-badge');
        const toastContainer = document.getElementById('toast-container');

        // --- NEW: INJECT THE SLIDING AUTH PANEL (OFFCANVAS) ---
        // This creates the HTML for the panel that slides from the right
        const authPanelHTML = `
    <div class="offcanvas offcanvas-end shadow" tabindex="-1" id="authOffcanvas" aria-labelledby="authOffcanvasLabel" style="border-left: none;">
      <div class="offcanvas-header border-bottom bg-light">
        <h6 class="offcanvas-title fw-bold text-uppercase tracking-wide" id="authOffcanvasLabel" style="font-family: 'Cinzel', serif;">Authentication</h6>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body d-flex flex-column justify-content-center align-items-center text-center p-5">
        <i class="bi bi-person-lock text-dark mb-4" style="font-size: 4rem; opacity: 0.8;"></i>
        <h5 class="fw-bold text-uppercase tracking-wide mb-3" style="font-family: 'Cinzel', serif;">Sign In Required</h5>
        <p class="text-muted small mb-5">You must be logged into a client account to add artisanal fragrances to your bag.</p>
        
        <div class="mt-auto w-100">
            <div class="d-flex align-items-center justify-content-center mb-3 text-muted small tracking-wide text-uppercase">
                <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                Redirecting to secure login...
            </div>
            <a href="login.php" class="btn btn-dark w-100 rounded-0 text-uppercase tracking-wide py-3 fw-bold">Sign In Now</a>
        </div>
      </div>
    </div>`;

        // Append it to the body
        document.body.insertAdjacentHTML('beforeend', authPanelHTML);
        const authOffcanvasElement = document.getElementById('authOffcanvas');
        const authOffcanvas = new bootstrap.Offcanvas(authOffcanvasElement);

        // 1. Handle Form Submission
        cartForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                const submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn.disabled) return;

                const originalText = submitBtn.innerText;
                submitBtn.innerText = 'Adding...';
                submitBtn.disabled = true;

                const formData = new FormData(this);

                fetch('api/cart.php', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'Cache-Control': 'no-cache'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {

                        // THE FIX: TRIGGER THE SLIDING PANEL
                        if (data.status === 'unauthorized') {
                            // Slide the panel in from the right
                            authOffcanvas.show();

                            // Wait 2.5 seconds, then direct them to the login page
                            setTimeout(() => {
                                window.location.href = 'login.php';
                            }, 2500);

                            return; // Stop the script here
                        }

                        if (data.status === 'success') {

                            const productCard = this.closest('.product-card');
                            const productImg = productCard.querySelector('img');
                            flyToCart(productImg, cartIcon);

                            setTimeout(() => {
                                if (cartBadge) {
                                    cartBadge.innerText = data.total_items;
                                    cartBadge.style.display = 'inline-block';
                                }

                                const dropdowns = document.querySelectorAll('.cart-dropdown-menu');
                                if (data.dropdown_html && dropdowns.length > 0) {
                                    dropdowns.forEach(menu => {
                                        menu.innerHTML = data.dropdown_html;
                                    });
                                }

                                showToast(data.message, 'success');
                            }, 800);

                        } else {
                            showToast(data.message, 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Cart Error:', error);
                        showToast('A network error occurred.', 'error');
                    })
                    .finally(() => {
                        submitBtn.innerText = originalText;
                        submitBtn.disabled = false;
                    });
            });
        });

        // 2. The Flying Image Animation
        function flyToCart(imgElement, targetElement) {
            if (!imgElement || !targetElement) return;

            const startRect = imgElement.getBoundingClientRect();
            const endRect = targetElement.getBoundingClientRect();

            const clone = imgElement.cloneNode(true);
            clone.classList.add('flying-img');

            clone.style.top = startRect.top + 'px';
            clone.style.left = startRect.left + 'px';
            clone.style.width = startRect.width + 'px';
            clone.style.height = startRect.height + 'px';
            document.body.appendChild(clone);

            clone.getBoundingClientRect();

            clone.style.top = (endRect.top + (endRect.height / 2) - 15) + 'px';
            clone.style.left = (endRect.left + (endRect.width / 2) - 15) + 'px';
            clone.style.width = '30px';
            clone.style.height = '30px';
            clone.style.opacity = '0.5';

            setTimeout(() => {
                if (document.body.contains(clone)) clone.remove();
                targetElement.classList.add('cart-bump');
                setTimeout(() => targetElement.classList.remove('cart-bump'), 200);
            }, 800);
        }

        // 3. Custom Toast Notification System
        function showToast(message, type) {
            const toast = document.createElement('div');
            toast.className = `custom-toast ${type}`;

            const icon = type === 'success' ? '<i class="bi bi-check-circle-fill text-success me-2 fs-5"></i>' : '<i class="bi bi-exclamation-circle-fill text-danger me-2 fs-5"></i>';

            toast.innerHTML = `${icon} <div>${message}</div>`;
            toastContainer.appendChild(toast);

            setTimeout(() => toast.classList.add('show'), 10);

            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }
    });

    function updateSort(sortValue) {
        const urlParams = new URLSearchParams(window.location.search);
        urlParams.set('sort', sortValue);
        window.location.href = window.location.pathname + '?' + urlParams.toString();
    }
</script>


<?php require_once('includes/footer.php'); ?>