
<footer class="luxen-footer">
    <div class="container position-relative z-2">
        <div class="row g-5 justify-content-between">
            <div class="col-lg-5 col-md-6">
                <a href="/" class="footer-brand">
                    <img src="/media/icon.png" alt="Luxen">
                    Luxen
                </a>
                <p class="mb-4 text-secondary" style="max-width: 350px;">
                    Experience the future of digital design.
                </p>
                <div class="d-flex gap-2">
                    <a href="#" class="social-link">x</a>
                    <a href="#" class="social-link">in</a>
                    <a href="#" class="social-link">ig</a>
                </div>
            </div>

            <div class="col-lg-2 col-md-3 col-6">
                <h6 class="footer-heading">Menu</h6>
                <a href="/" class="footer-link">Home</a>
                <a href="/products.php" class="footer-link">Products</a>
                <a href="/about.php" class="footer-link">About Us</a>
            </div>

            <div class="col-lg-2 col-md-3 col-6">
                <h6 class="footer-heading">Legal</h6>
                <a href="/terms.php" class="footer-link">Terms of Service</a>
                <a href="/privacy.php" class="footer-link">Privacy Policy</a>
            </div>
        </div>

        <hr class="footer-divider">

        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="small mb-0">&copy; <?= date('Y') ?> Luxen. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
                <div class="d-inline-flex gap-3">
                    <a href="/login.php" class="text-secondary text-decoration-none small">Log In</a>
                    <a href="/register.php" class="text-secondary text-decoration-none small">Register</a>
                </div>
            </div>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<script>
    window.addEventListener('scroll', function() {
        const nav = document.querySelector('.navbar');
        if (window.scrollY > 20) {
            nav.classList.add('scrolled');
        } else {
            nav.classList.remove('scrolled');
        }
    });
</script>

</body>
</html>