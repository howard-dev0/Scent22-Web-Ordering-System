<?php require_once('includes/header.php'); ?>

<main class="flex-grow-1 d-flex align-items-center py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-9">
                <div class="card border-0 shadow-lg overflow-hidden" style="border-radius: 12px;">
                    <div class="row g-0">
                        
                        <div class="col-md-6 d-none d-md-block position-relative bg-dark">
                            <img src="assets/img/login-bg.svg" alt="Scent 22 Luxury" class="img-fluid w-100 h-100 object-fit-cover opacity-50" style="min-height: 600px;">
                            <div class="position-absolute top-50 start-50 translate-middle text-center w-100 px-4">
                                <h2 class="display-5 text-white mb-3" style="font-family: 'Cinzel', serif; font-weight: 600;">SCENT 22</h2>
                                <p class="text-white-50 lead" style="font-family: 'Poppins', sans-serif; font-weight: 300;">Unlock your signature aura. Join our exclusive members club.</p>
                            </div>
                        </div>

                        <div class="col-md-6 p-4 p-sm-5 bg-white position-relative">
                            
                            <div class="d-flex justify-content-center mb-5 border-bottom pb-2">
                                <button class="btn btn-link text-decoration-none fs-5 px-4 auth-tab active-tab" id="tab-login" onclick="toggleAuth('login')">Sign In</button>
                                <button class="btn btn-link text-decoration-none text-muted fs-5 px-4 auth-tab" id="tab-register" onclick="toggleAuth('register')">Register</button>
                            </div>

                            <form id="form-login" class="auth-form" action="api/auth.php" method="POST">
                                <input type="hidden" name="action" value="login">
                                
                                <div class="form-floating mb-4">
                                    <input type="email" class="form-control rounded-0 border-0 border-bottom shadow-none px-0" id="loginEmail" name="email" placeholder="name@example.com" required>
                                    <label for="loginEmail" class="px-0 text-muted">Email address</label>
                                </div>
                                
                                <div class="form-floating mb-4">
                                    <input type="password" class="form-control rounded-0 border-0 border-bottom shadow-none px-0" id="loginPassword" name="password" placeholder="Password" required>
                                    <label for="loginPassword" class="px-0 text-muted">Password</label>
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-center mb-5 small">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="rememberMe">
                                        <label class="form-check-label text-muted" for="rememberMe">Remember me</label>
                                    </div>
                                    <a href="#" class="text-dark text-decoration-none hover-accent">Forgot password?</a>
                                </div>
                                
                                <button type="submit" class="btn btn-gold w-100 py-3 text-uppercase tracking-wide fw-bold rounded-0">Sign In</button>
                            </form>

                            <form id="form-register" class="auth-form d-none" action="api/auth.php" method="POST">
                                <input type="hidden" name="action" value="register">
                                
                                <div class="form-floating mb-4">
                                    <input type="text" class="form-control rounded-0 border-0 border-bottom shadow-none px-0" id="regName" name="full_name" placeholder="John Doe" required>
                                    <label for="regName" class="px-0 text-muted">Full Name</label>
                                </div>

                                <div class="form-floating mb-4">
                                    <input type="email" class="form-control rounded-0 border-0 border-bottom shadow-none px-0" id="regEmail" name="email" placeholder="name@example.com" required>
                                    <label for="regEmail" class="px-0 text-muted">Email address</label>
                                </div>
                                
                                <div class="form-floating mb-4">
                                    <input type="password" class="form-control rounded-0 border-0 border-bottom shadow-none px-0" id="regPassword" name="password" placeholder="Password" required>
                                    <label for="regPassword" class="px-0 text-muted">Create Password</label>
                                </div>

                                <button type="submit" class="btn btn-dark w-100 py-3 text-uppercase tracking-wide fw-bold rounded-0 mt-3 luxury-btn">Create Account</button>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once('includes/footer.php'); ?>