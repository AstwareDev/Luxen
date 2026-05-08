<?php
    include "components/header.php"
?>

<style>
    :root {
        --pp-primary: #10b981; 
        --pp-dark: #0f172a;
        --pp-card-bg: #ffffff;
        --pp-text: #334155;
        --pp-border: #e2e8f0;
    }

    .pp-hero {
        background: linear-gradient(135deg, #0f172a 0%, #064e3b 100%);
        padding: 90px 0;
        position: relative;
        overflow: hidden;
        border-radius: 0 0 2.5rem 2.5rem;
        margin-bottom: 3.5rem;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    }

    .pp-hero-graphic {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 100%;
        height: 100%;
        pointer-events: none;
        background-image: radial-gradient(circle at 80% 20%, rgba(16, 185, 129, 0.15) 0%, transparent 40%);
        animation: ppPulse 10s ease-in-out infinite alternate;
    }

    .pp-lock-icon {
        position: absolute;
        right: 10%;
        bottom: -20px;
        opacity: 0.1;
        transform: rotate(-15deg);
        width: 200px;
        height: 200px;
        color: white;
    }

    @keyframes ppPulse {
        0% { opacity: 0.5; transform: translate(-50%, -50%) scale(1); }
        100% { opacity: 1; transform: translate(-50%, -50%) scale(1.1); }
    }

    .pp-sidebar {
        position: sticky;
        top: 100px;
    }

    .pp-nav-item {
        display: flex;
        align-items: center;
        padding: 12px 20px;
        margin-bottom: 8px;
        color: #64748b;
        text-decoration: none;
        border-radius: 8px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        font-weight: 500;
        border: 1px solid transparent;
    }

    .pp-nav-item:hover {
        background-color: rgba(16, 185, 129, 0.05);
        color: var(--pp-primary);
        transform: translateX(5px);
    }

    .pp-nav-item.active {
        background-color: rgba(16, 185, 129, 0.1);
        color: var(--pp-primary);
        border-color: rgba(16, 185, 129, 0.2);
        box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.1);
    }

    .pp-card {
        background: var(--pp-card-bg);
        border-radius: 20px;
        padding: 40px;
        margin-bottom: 30px;
        border: 1px solid var(--pp-border);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .pp-card.visible {
        opacity: 1;
        transform: translateY(0);
    }

    .pp-card:hover {
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
        border-color: rgba(16, 185, 129, 0.3);
    }

    .pp-icon-box {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--pp-primary);
        margin-bottom: 20px;
        font-size: 24px;
    }

    .pp-heading {
        font-weight: 700;
        color: var(--pp-dark);
        margin-bottom: 1.5rem;
    }

    .pp-text {
        color: var(--pp-text);
        line-height: 1.8;
        font-size: 1.05rem;
    }

    .data-table-row {
        display: flex;
        padding: 15px;
        border-bottom: 1px solid #f1f5f9;
        align-items: center;
    }
    
    .data-table-row:last-child { border-bottom: none; }
    
    .data-label {
        width: 140px;
        font-weight: 600;
        color: var(--pp-dark);
        flex-shrink: 0;
    }

    .badge-secure {
        background: #ecfdf5;
        color: #059669;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }
</style>

<div class="pp-hero text-center text-white">
    <div class="pp-hero-graphic"></div>
    <svg class="pp-lock-icon" fill="currentColor" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
    <div class="container position-relative z-2">
        <span class="badge-secure mb-3 border border-white border-opacity-25">Secure Encryption Standard</span>
        <h1 class="display-3 fw-bold mb-3">Privacy Policy</h1>
        <p class="lead opacity-75 mb-0" style="max-width: 600px; margin: 0 auto;">We take the protection of your personal and financial data seriously. Here is how we handle your information.</p>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-5">
        <div class="col-lg-3 d-none d-lg-block">
            <nav class="pp-sidebar" id="privacy-nav">
                <a href="#pp-collect" class="pp-nav-item active">1. Data Collection</a>
                <a href="#pp-usage" class="pp-nav-item">2. How We Use It</a>
                <a href="#pp-sharing" class="pp-nav-item">3. Third Parties</a>
                <a href="#pp-security" class="pp-nav-item">4. Security Measures</a>
                <a href="#pp-cookies" class="pp-nav-item">5. Cookies & Tracking</a>
                <a href="#pp-rights" class="pp-nav-item">6. Your Rights</a>
            </nav>
        </div>

        <div class="col-lg-9">
            
            <section id="pp-collect" class="pp-card visible">
                <div class="pp-icon-box">
                    <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
                <h2 class="pp-heading">1. Information We Collect</h2>
                <p class="pp-text">When you purchase electronics from our store, we collect necessary information to fulfill your order and provide warranty support. This includes:</p>
                
                <div class="bg-light rounded-3 p-2 mt-4">
                    <div class="data-table-row">
                        <div class="data-label">Identity Data</div>
                        <div class="text-muted">Name, Username, Date of Birth.</div>
                    </div>
                    <div class="data-table-row">
                        <div class="data-label">Contact Data</div>
                        <div class="text-muted">Billing address, Delivery address, Email address, Phone number.</div>
                    </div>
                    <div class="data-table-row">
                        <div class="data-label">Financial Data</div>
                        <div class="text-muted">Masked credit card digits (last 4), Payment method details. Full card data is processed securely by Stripe/PayPal.</div>
                    </div>
                    <div class="data-table-row">
                        <div class="data-label">Technical Data</div>
                        <div class="text-muted">IP address, Browser type, Time zone, Device type (for UX optimization).</div>
                    </div>
                </div>
            </section>

            <section id="pp-usage" class="pp-card">
                <div class="pp-icon-box">
                    <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                </div>
                <h2 class="pp-heading">2. How We Use Your Data</h2>
                <p class="pp-text">We only use your personal data when the law allows us to. Most commonly, we use your personal data in the following circumstances:</p>
                <ul class="pp-text">
                    <li><strong>Order Fulfillment:</strong> To process and deliver your electronics orders including managing payments, fees, and charges.</li>
                    <li><strong>Fraud Prevention:</strong> Since high-value electronics are targets for fraud, we use automated systems to verify transaction authenticity.</li>
                    <li><strong>Warranty Registration:</strong> To register serial numbers of purchased devices for warranty claims.</li>
                    <li><strong>Marketing:</strong> With your consent, we may email you about new tech releases or flash sales. You can opt-out at any time.</li>
                </ul>
            </section>

            <section id="pp-sharing" class="pp-card">
                <div class="pp-icon-box">
                    <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <h2 class="pp-heading">3. Sharing with Third Parties</h2>
                <p class="pp-text">We do not sell your data. We share data only with partners essential to our service operation:</p>
                <div class="row g-3 mt-2">
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 h-100">
                            <strong class="d-block mb-2 text-dark">Logistics Partners</strong>
                            <p class="small text-muted mb-0">FedEx, UPS, and DHL receive your address and phone number for delivery updates.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 h-100">
                            <strong class="d-block mb-2 text-dark">Payment Processors</strong>
                            <p class="small text-muted mb-0">Stripe and PayPal process your financial data encrypted directly on their servers.</p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="pp-security" class="pp-card">
                <div class="pp-icon-box">
                    <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
                <h2 class="pp-heading">4. Data Security</h2>
                <p class="pp-text">We have put in place appropriate security measures to prevent your personal data from being accidentally lost, used, or accessed in an unauthorized way.</p>
                <ul class="pp-text mb-0">
                    <li><strong>SSL Encryption:</strong> All data transmitted between your browser and our server is encrypted via TLS 1.3.</li>
                    <li><strong>Hashing:</strong> Passwords are hashed using bcrypt before storage. We never see your actual password.</li>
                    <li><strong>Access Control:</strong> Only employees who need the information to perform a specific job (e.g., billing or customer service) are granted access to PII.</li>
                </ul>
            </section>

            <section id="pp-cookies" class="pp-card">
                <div class="pp-icon-box">
                    <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
                <h2 class="pp-heading">5. Cookies & Tracking</h2>
                <p class="pp-text">Our website uses cookies to distinguish you from other users. This helps us to provide you with a good experience when you browse our website and also allows us to improve our site.</p>
                <p class="pp-text">We use <strong>Essential Cookies</strong> (for cart functionality and login sessions) and <strong>Analytics Cookies</strong> (Google Analytics) to understand how customers interact with the site. You can block cookies via your browser settings, though some site features may stop working.</p>
            </section>

            <section id="pp-rights" class="pp-card">
                <div class="pp-icon-box">
                    <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg>
                </div>
                <h2 class="pp-heading">6. Your Legal Rights</h2>
                <p class="pp-text">Depending on your location (GDPR/CCPA), you have rights regarding your personal data:</p>
                <div class="row mt-4">
                    <div class="col-sm-6 mb-3">
                        <h6 class="text-dark fw-bold">Right to Access</h6>
                        <p class="small text-muted">Request a copy of the personal data we hold about you.</p>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <h6 class="text-dark fw-bold">Right to Erasure</h6>
                        <p class="small text-muted">Ask us to delete data when there is no good reason for us continuing to process it ("Right to be forgotten").</p>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <h6 class="text-dark fw-bold">Right to Correction</h6>
                        <p class="small text-muted">Request correction of incomplete or inaccurate data.</p>
                    </div>
                </div>
                <div class="mt-3 pt-3 border-top">
                    <p class="mb-0 text-muted small">To exercise these rights, please contact our Data Protection Officer at <a href="mailto:privacy@luxen.com" class="text-decoration-none fw-bold" style="color: var(--pp-primary)">privacy@luxen.com</a></p>
                </div>
            </section>

        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        // Intersection Observer for fade-in animations
        const observerOptions = {
            root: null,
            rootMargin: '0px',
            threshold: 0.15
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    
                    // Update Sidebar Active State
                    const id = entry.target.getAttribute('id');
                    document.querySelectorAll('.pp-nav-item').forEach(link => {
                        link.classList.remove('active');
                        if(link.getAttribute('href') === '#' + id) {
                            link.classList.add('active');
                        }
                    });
                }
            });
        }, observerOptions);

        document.querySelectorAll('.pp-card').forEach(section => {
            observer.observe(section);
        });

        // Smooth Scroll for Sidebar
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href').substring(1);
                const targetElement = document.getElementById(targetId);
                
                if (targetElement) {
                    const headerOffset = 80;
                    const elementPosition = targetElement.getBoundingClientRect().top;
                    const offsetPosition = elementPosition + window.pageYOffset - headerOffset;
                
                    window.scrollTo({
                        top: offsetPosition,
                        behavior: "smooth"
                    });
                }
            });
        });
    });
</script>

<?php
    include "components/footer.php"
?>