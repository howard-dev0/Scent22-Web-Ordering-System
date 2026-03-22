<?php require_once('includes/header.php'); ?>

<main class="flex-grow-1">

    <section class="about-hero d-flex align-items-center justify-content-center text-center text-white position-relative">
        <div class="container position-relative z-1 py-5">
            <span class="text-uppercase tracking-wide small mb-3 d-block text-gold">Our Heritage</span>
            <h1 class="display-3 fw-bold mb-3" style="font-family: 'Cinzel', serif;">The Scent 22 Story</h1>
            <p class="lead mx-auto" style="max-width: 600px; font-weight: 300;">
                Redefining luxury by making premium, artisanal fragrances accessible to everyone.
            </p>
        </div>
    </section>

    <section class="py-5 my-md-5">
        <div class="container">
            <div class="row align-items-center gx-lg-5">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="position-relative">
                        <img src="assets/img/about-story.svg" alt="Crafting Scent 22" class="img-fluid rounded shadow-sm w-100 object-fit-cover" style="height: 500px;">
                        <div class="position-absolute bottom-0 end-0 bg-white p-4 shadow translate-middle-x mb-4 d-none d-md-block">
                            <h4 style="font-family: 'Cinzel', serif;" class="mb-0 text-center">Est. 2026</h4>
                            <span class="text-muted small text-uppercase tracking-wide">Quezon City, PH</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 ps-lg-5">
                    <span class="text-uppercase tracking-wide small fw-semibold text-muted d-block mb-2">Our Philosophy</span>
                    <h2 class="display-6 mb-4" style="font-family: 'Cinzel', serif;">A Symphony of Scents & Sweets</h2>
                    <p class="text-muted mb-4" style="line-height: 1.8;">
                        Founded in Novaliches, Scent 22 began with a simple vision: to bring the sophistication of high-end perfumery into the everyday lives of our community. We carefully curate and rebrand fragrances that evoke confidence, elegance, and individuality.
                    </p>
                    <p class="text-muted mb-5" style="line-height: 1.8;">
                        But we are more than just fragrances. Recognizing the joy in life's simple pleasures, we introduced our signature seasonal Choco-Mallows—a sweet, handcrafted treat that perfectly complements the luxurious experience of unboxing a Scent 22 perfume.
                    </p>
                    <div class="d-flex align-items-center gap-4">
                        <div class="text-center">
                            <i class="bi bi-droplet text-gold fs-1 mb-2 d-block"></i>
                            <span class="small text-uppercase tracking-wide fw-bold">Premium Oils</span>
                        </div>
                        <div class="text-center">
                            <i class="bi bi-arrow-repeat text-gold fs-1 mb-2 d-block"></i>
                            <span class="small text-uppercase tracking-wide fw-bold">Long Lasting</span>
                        </div>
                        <div class="text-center">
                            <i class="bi bi-box2-heart text-gold fs-1 mb-2 d-block"></i>
                            <span class="small text-uppercase tracking-wide fw-bold">Handcrafted</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container py-5 position-relative">
            <div class="text-center mb-5">
                <span class="text-uppercase tracking-wide small fw-semibold text-muted d-block mb-2">The Visionaries</span>
                <h2 class="display-6 mb-0" style="font-family: 'Cinzel', serif;">MEET THE TEAM</h2>
                <p class="text-muted mt-3 mx-auto" style="max-width: 500px;">The dedicated 10-member development and operations team behind the Scent 22 platform.</p>
            </div>

            <div id="teamCarousel" class="carousel slide carousel-dark pb-5" data-bs-ride="carousel">
                
                <div class="carousel-indicators" style="bottom: -20px;">
                    <button type="button" data-bs-target="#teamCarousel" data-bs-slide-to="0" class="active" aria-current="true"></button>
                    <button type="button" data-bs-target="#teamCarousel" data-bs-slide-to="1"></button>
                    <button type="button" data-bs-target="#teamCarousel" data-bs-slide-to="2"></button>
                    <button type="button" data-bs-target="#teamCarousel" data-bs-slide-to="3"></button>
                </div>

                <div class="carousel-inner px-5">
                    
                    <div class="carousel-item active" data-bs-interval="4000">
                        <div class="row g-4 justify-content-center">
                            <div class="col-md-4 col-sm-6">
                                <div class="card border-0 bg-transparent team-card text-center">
                                    <div class="img-wrapper mb-3 rounded-circle mx-auto overflow-hidden shadow-sm" style="width: 200px; height: 200px;">
                                        <img src="assets/img/brinio.jpg" alt="Brinio" class="w-100 h-100 object-fit-cover">
                                    </div>
                                    <h5 class="text-uppercase fw-bold mb-1" style="font-family: 'Cinzel', serif;">Howard B. Brinio</h5>
                                    <p class="text-muted small text-uppercase tracking-wide text-gold">Project Team Leader</p>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="card border-0 bg-transparent team-card text-center">
                                    <div class="img-wrapper mb-3 rounded-circle mx-auto overflow-hidden shadow-sm" style="width: 200px; height: 200px;">
                                        <img src="assets/img/otake.jpg" alt="Otake" class="w-100 h-100 object-fit-cover">
                                    </div>
                                    <h5 class="text-uppercase fw-bold mb-1" style="font-family: 'Cinzel', serif;">Khrystam R. Otake</h5>
                                    <p class="text-muted small text-uppercase tracking-wide text-gold">Project Assistant Leader</p>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="card border-0 bg-transparent team-card text-center">
                                    <div class="img-wrapper mb-3 rounded-circle mx-auto overflow-hidden shadow-sm" style="width: 200px; height: 200px;">
                                        <img src="assets/img/donato.jpg" alt="Donato" class="w-100 h-100 object-fit-cover">
                                    </div>
                                    <h5 class="text-uppercase fw-bold mb-1" style="font-family: 'Cinzel', serif;">Almark E. Donato</h5>
                                    <p class="text-muted small text-uppercase tracking-wide text-gold">Associate Developer</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="carousel-item" data-bs-interval="4000">
                        <div class="row g-4 justify-content-center">
                            <div class="col-md-4 col-sm-6">
                                <div class="card border-0 bg-transparent team-card text-center">
                                    <div class="img-wrapper mb-3 rounded-circle mx-auto overflow-hidden shadow-sm" style="width: 200px; height: 200px;">
                                        <img src="assets/img/aber.jpg" alt="Aber" class="w-100 h-100 object-fit-cover">
                                    </div>
                                    <h5 class="text-uppercase fw-bold mb-1" style="font-family: 'Cinzel', serif;">John Lloyd I. Aber</h5>
                                    <p class="text-muted small text-uppercase tracking-wide text-gold">Associate Developer</p>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="card border-0 bg-transparent team-card text-center">
                                    <div class="img-wrapper mb-3 rounded-circle mx-auto overflow-hidden shadow-sm" style="width: 200px; height: 200px;">
                                        <img src="assets/img/samaco.jpg" alt="Member 5" class="w-100 h-100 object-fit-cover">
                                    </div>
                                    <h5 class="text-uppercase fw-bold mb-1" style="font-family: 'Cinzel', serif;">Justine G. Samaco</h5>
                                    <p class="text-muted small text-uppercase tracking-wide text-gold">Associate Developer</p>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="card border-0 bg-transparent team-card text-center">
                                    <div class="img-wrapper mb-3 rounded-circle mx-auto overflow-hidden shadow-sm" style="width: 200px; height: 200px;">
                                        <img src="assets/img/brina.jpg" alt="Member 6" class="w-100 h-100 object-fit-cover">
                                    </div>
                                    <h5 class="text-uppercase fw-bold mb-1" style="font-family: 'Cinzel', serif;">Bryan Pableo R. Brina</h5>
                                    <p class="text-muted small text-uppercase tracking-wide text-gold">Associate Developer</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="carousel-item" data-bs-interval="4000">
                        <div class="row g-4 justify-content-center">
                            <div class="col-md-4 col-sm-6">
                                <div class="card border-0 bg-transparent team-card text-center">
                                    <div class="img-wrapper mb-3 rounded-circle mx-auto overflow-hidden shadow-sm" style="width: 200px; height: 200px;">
                                        <img src="assets/img/nafura.jpg" alt="Member 7" class="w-100 h-100 object-fit-cover">
                                    </div>
                                    <h5 class="text-uppercase fw-bold mb-1" style="font-family: 'Cinzel', serif;">Justine Kurt P. Nafura</h5>
                                    <p class="text-muted small text-uppercase tracking-wide text-gold">Associate Developer</p>
                                </div>
                            </div>
                             <div class="col-md-4 col-sm-6">
                                <div class="card border-0 bg-transparent team-card text-center">
                                    <div class="img-wrapper mb-3 rounded-circle mx-auto overflow-hidden shadow-sm" style="width: 200px; height: 200px;">
                                        <img src="assets/img/subion.jpg" alt="Member 7" class="w-100 h-100 object-fit-cover">
                                    </div>
                                    <h5 class="text-uppercase fw-bold mb-1" style="font-family: 'Cinzel', serif;">Andrei C. Subion</h5>
                                    <p class="text-muted small text-uppercase tracking-wide text-gold">Associate Developer</p>
                                </div>
                            </div>
                             <div class="col-md-4 col-sm-6">
                                <div class="card border-0 bg-transparent team-card text-center">
                                    <div class="img-wrapper mb-3 rounded-circle mx-auto overflow-hidden shadow-sm" style="width: 200px; height: 200px;">
                                        <img src="assets/img/gabon.jfif" alt="Member 7" class="w-100 h-100 object-fit-cover">
                                    </div>
                                    <h5 class="text-uppercase fw-bold mb-1" style="font-family: 'Cinzel', serif;">Angeline Joy M. Gabon</h5>
                                    <p class="text-muted small text-uppercase tracking-wide text-gold">Associate Developer</p>
                                </div>
                            </div>


                        </div>
                    </div>

                    <div class="carousel-item" data-bs-interval="4000">
                        <div class="row g-4 justify-content-center">
                            <div class="col-md-4 col-sm-6">
                                <div class="card border-0 bg-transparent team-card text-center">
                                    <div class="img-wrapper mb-3 rounded-circle mx-auto overflow-hidden shadow-sm" style="width: 200px; height: 200px;">
                                        <img src="assets/img/salvador.jfif" alt="Member 10" class="w-100 h-100 object-fit-cover">
                                    </div>
                                    <h5 class="text-uppercase fw-bold mb-1" style="font-family: 'Cinzel', serif;">Bench Mark A. Salvador</h5>
                                    <p class="text-muted small text-uppercase tracking-wide text-gold">Associate Developer</p>
                                </div>
                            </div>


                        </div>
                    </div>

                </div>

                <button class="carousel-control-prev custom-carousel-btn" type="button" data-bs-target="#teamCarousel" data-bs-slide="prev">
                    <i class="bi bi-chevron-left fs-2 text-dark"></i>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next custom-carousel-btn" type="button" data-bs-target="#teamCarousel" data-bs-slide="next">
                    <i class="bi bi-chevron-right fs-2 text-dark"></i>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>

</main>

<?php require_once('includes/footer.php'); ?>