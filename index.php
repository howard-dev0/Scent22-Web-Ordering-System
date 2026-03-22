<?php require_once('includes/header.php'); ?>

<main class="flex-grow-1">

    <section class="py-5 mt-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-5 pe-md-5 mb-4 mb-md-0">
                    <span class="badge rounded-pill badge-outline-gold text-dark px-3 py-2 mb-4 fw-semibold tracking-wide">Featured Perfume of the Week</span>
                    <h2 class="mb-3">BVLGARI AQVA</h2>
                    <p class="text-muted mb-4 pe-lg-4" style="line-height: 1.8;">
                        A journey into the deep blue. It is designed for the man who is grounded yet mysterious, offering a fragrance that is both refreshing and profound. Unlike typical "bright" summer scents, this offers a sophisticated "salty-fresh" experience that feels more like a cool ocean breeze than a citrus garden.
                    </p>
                    <a href="shop.php?id=m006" class="btn btn-gold text-uppercase fw-semibold px-4 py-2 tracking-wide">Buy Now</a>
                </div>
                <div class="col-md-7">
                    <div class="bg-light w-100 d-flex align-items-center justify-content-center" style="height: 800px; overflow: hidden;">
                        <img src="assets/img/featured-placeholder.svg" alt="Featured Perfume" class="img-fluid w-100 h-100" style="object-fit: cover;">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 mt-5">
        <div class="container">
            <div class="text-center mb-5">
                <span class="text-uppercase tracking-wide small fw-semibold text-muted d-block mb-2">New Perfumes</span>
                <h2 class="display-6 mb-0">SHOP BY CATEGORY</h2>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="category-block text-start">
                        <div class="bg-light mb-3 img-wrapper" style="height: 350px;">
                             <img src="assets/img/men-category.svg" alt="Men's Perfume" class="w-100 h-100" style="object-fit: cover;">
                        </div>
                        <h6 class="text-uppercase tracking-wide mb-3">Men</h6>
                        <a href="shop.php?category=men" class="btn btn-gold text-uppercase fw-semibold px-4 py-2 tracking-wide w-100">Shop All Men</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="category-block text-start">
                        <div class="bg-light mb-3 img-wrapper" style="height: 350px;">
                             <img src="assets/img/women-category.svg" alt="Women's Perfume" class="w-100 h-100" style="object-fit: cover;">
                        </div>
                        <h6 class="text-uppercase tracking-wide mb-3">Women</h6>
                        <a href="shop.php?category=women" class="btn btn-gold text-uppercase fw-semibold px-4 py-2 tracking-wide w-100">Shop All Women</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="category-block text-start">
                        <div class="bg-light mb-3 img-wrapper" style="height: 350px;">
                             <img src="assets/img/unisex-category.svg" alt="Unisex Perfume" class="w-100 h-100" style="object-fit: cover;">
                        </div>
                        <h6 class="text-uppercase tracking-wide mb-3">Unisex</h6>
                        <a href="shop.php?category=unisex" class="btn btn-gold text-uppercase fw-semibold px-4 py-2 tracking-wide w-100">Shop All Unisex</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 mt-5 bg-white">
        <div class="container mb-5">
            <div class="text-center mb-5">
                <span class="text-uppercase tracking-wide small fw-semibold text-muted d-block mb-2">Check Out Our</span>
                <h2 class="display-6 mb-0">BEST SELLERS</h2>
            </div>

            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="card product-card h-100 p-3">
                        <span class="badge bg-white text-dark border sale-badge position-absolute">Sale!</span>
                        <div class="text-center mb-3 p-4" style="height: 250px;">
                            <img src="assets/img/m002.png" alt="Dior Sauvage" class="img-fluid h-100" style="object-fit: contain;">
                        </div>
                        <div class="card-body p-0">
                            <span class="text-muted small text-uppercase tracking-wide">Men</span>
                            <h6 class="mt-1 mb-2 text-uppercase fw-bold">Dior Sauvage</h6>
                            <div class="text-muted small mb-2">
                                <i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i>
                            </div>
                            <div class="price-block">
                                <span class="text-muted text-decoration-line-through me-2">₱250.00</span>
                                <span class="fw-bold fs-5">₱180.00</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card product-card h-100 p-3">
                        <span class="badge bg-white text-dark border sale-badge position-absolute">Sale!</span>
                        <div class="text-center mb-3 p-4" style="height: 250px;">
                            <img src="assets/img/w001.png" alt="Ariana Grande Cloud" class="img-fluid h-100" style="object-fit: contain;">
                        </div>
                        <div class="card-body p-0">
                            <span class="text-muted small text-uppercase tracking-wide">Women</span>
                            <h6 class="mt-1 mb-2 text-uppercase fw-bold">Ariana Grande Cloud</h6>
                            <div class="text-muted small mb-2">
                                <i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i>
                            </div>
                            <div class="price-block">
                                <span class="text-muted text-decoration-line-through me-2">₱250.00</span>
                                <span class="fw-bold fs-5">₱180.00</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card product-card h-100 p-3">
                        <span class="badge bg-white text-dark border sale-badge position-absolute">Sale!</span>
                        <div class="text-center mb-3 p-4" style="height: 250px;">
                            <img src="assets/img/m001.png" alt="Eclat Pour Homme" class="img-fluid h-100" style="object-fit: contain;">
                        </div>
                        <div class="card-body p-0">
                            <span class="text-muted small text-uppercase tracking-wide">Men</span>
                            <h6 class="mt-1 mb-2 text-uppercase fw-bold">Eclat Pour Homme</h6>
                            <div class="text-muted small mb-2">
                                <i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i>
                            </div>
                            <div class="price-block">
                                <span class="text-muted text-decoration-line-through me-2">₱250.00</span>
                                <span class="fw-bold fs-5">₱180.00</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card product-card h-100 p-3">
                        <div class="text-center mb-3 p-4" style="height: 250px;">
                            <img src="assets/img/m003.png" alt="Creed Aventus" class="img-fluid h-100" style="object-fit: contain;">
                        </div>
                        <div class="card-body p-0">
                            <span class="text-muted small text-uppercase tracking-wide">Men</span>
                            <h6 class="mt-1 mb-2 text-uppercase fw-bold">Creed Aventus</h6>
                            <div class="text-muted small mb-2">
                                <i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i>
                            </div>
                            <div class="price-block">
                                <span class="fw-bold fs-5">₱250.00</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

<?php require_once('includes/footer.php'); ?>