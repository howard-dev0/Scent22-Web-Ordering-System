<?php require_once('includes/header.php'); ?>

<main class="flex-grow-1 bg-white">

    <section class="py-5 bg-light text-center">
        <div class="container py-4">
            <span class="text-uppercase tracking-wide small mb-3 d-block text-muted">Client Services</span>
            <h1 class="display-4 fw-bold mb-3" style="font-family: 'Cinzel', serif;">GET IN TOUCH</h1>
            <p class="lead mx-auto text-muted" style="max-width: 600px; font-weight: 300;">
                Whether you have a question about our artisanal fragrances, your recent order, or our seasonal Choco-Mallows, our team is here to assist you.
            </p>
        </div>
    </section>

    <section class="py-5 my-md-4">
        <div class="container">
            <div class="row g-5">
                
                <div class="col-lg-5 pe-lg-5">
                    <h3 class="mb-4" style="font-family: 'Cinzel', serif;">Contact Information</h3>
                    <p class="text-muted mb-5" style="line-height: 1.8;">
                        We strive to respond to all inquiries within 24 hours. For immediate assistance during business hours, please reach out via phone.
                    </p>

                    <div class="d-flex align-items-start mb-4">
                        <div class="icon-box bg-dark text-white d-flex align-items-center justify-content-center me-4" style="width: 50px; height: 50px; border-radius: 50%;">
                            <i class="bi bi-geo-alt fs-5"></i>
                        </div>
                        <div>
                            <h6 class="text-uppercase tracking-wide fw-bold mb-1">Our Location</h6>
                            <p class="text-muted mb-0">Novaliches, Quezon City<br>Metro Manila, Philippines</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-4">
                        <div class="icon-box bg-dark text-white d-flex align-items-center justify-content-center me-4" style="width: 50px; height: 50px; border-radius: 50%;">
                            <i class="bi bi-telephone fs-5"></i>
                        </div>
                        <div>
                            <h6 class="text-uppercase tracking-wide fw-bold mb-1">Phone Number</h6>
                            <p class="text-muted mb-0">0908 243 0328</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-5">
                        <div class="icon-box bg-dark text-white d-flex align-items-center justify-content-center me-4" style="width: 50px; height: 50px; border-radius: 50%;">
                            <i class="bi bi-envelope fs-5"></i>
                        </div>
                        <div>
                            <h6 class="text-uppercase tracking-wide fw-bold mb-1">Email Address</h6>
                            <p class="text-muted mb-0">info.scent22@gmail.com</p>
                        </div>
                    </div>

                    <h6 class="text-uppercase tracking-wide fw-bold mb-3 border-top pt-4">Follow Our Journey</h6>
                    <div class="d-flex gap-3">
                        <a href="https://x.com/x_scent22" target="_blank" class="text-dark fs-5 social-hover"><i class="bi bi-twitter-x"></i></a>
                        <a href="https://www.tiktok.com/@scent22.ph" target="_blank" class="text-dark fs-5 social-hover"><i class="bi bi-tiktok"></i></a>
                        <a href="https://ph.pinterest.com/infoscent22/" target="_blank" class="text-dark fs-5 social-hover"><i class="bi bi-pinterest"></i></a>
                        <a href="https://www.facebook.com/scent22" target="_blank" class="text-dark fs-5 social-hover"><i class="bi bi-facebook"></i></a>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="bg-white p-4 p-md-5 border" style="border-radius: 8px;">
                        <h3 class="mb-4" style="font-family: 'Cinzel', serif;">Send a Message</h3>
                        
                        <form action="api/process_contact.php" method="POST" class="contact-form">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control rounded-0 border-0 border-bottom shadow-none px-0" id="contactName" name="name" placeholder="John Doe" required>
                                        <label for="contactName" class="px-0 text-muted">Your Name</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="email" class="form-control rounded-0 border-0 border-bottom shadow-none px-0" id="contactEmail" name="email" placeholder="name@example.com" required>
                                        <label for="contactEmail" class="px-0 text-muted">Your Email</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <input type="text" class="form-control rounded-0 border-0 border-bottom shadow-none px-0" id="contactSubject" name="subject" placeholder="Order Inquiry" required>
                                        <label for="contactSubject" class="px-0 text-muted">Subject</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating mb-4">
                                        <textarea class="form-control rounded-0 border-0 border-bottom shadow-none px-0" id="contactMessage" name="message" placeholder="How can we help?" style="height: 120px" required></textarea>
                                        <label for="contactMessage" class="px-0 text-muted">Your Message</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-dark w-100 py-3 text-uppercase tracking-wide fw-bold rounded-0 luxury-btn">Send Message</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="container-fluid p-0">
        <div class="map-wrapper w-100" style="height: 400px; overflow: hidden;">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d123512.63945826966!2d120.9754976!3d14.721471!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397b049b4fce23b%3A0x1d5f30cb3f31f9!2sNovaliches%2C%20Quezon%20City%2C%20Metro%20Manila%2C%20Philippines!5e0!3m2!1sen!2sus!4v1700000000000!5m2!1sen!2sus" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </section>

</main>

<?php require_once('includes/footer.php'); ?>