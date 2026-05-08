<?php
    include "components/header.php"
?>

<style>
    :root {
        --tos-primary: #0d6efd;
        --tos-bg-light: #f8f9fa;
        --tos-card-bg: #ffffff;
    }

    .tos-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        padding: 80px 0;
        position: relative;
        overflow: hidden;
        border-radius: 0 0 2rem 2rem;
        margin-bottom: 3rem;
    }

    .tos-hero::before {
        content: '';
        position: absolute;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(13,110,253,0.15) 0%, rgba(0,0,0,0) 70%);
        top: -50%;
        right: -10%;
        border-radius: 50%;
        animation: tosPulse 8s infinite;
    }

    @keyframes tosPulse {
        0%, 100% { transform: scale(1); opacity: 0.5; }
        50% { transform: scale(1.2); opacity: 0.8; }
    }

    .tos-sidebar {
        position: sticky;
        top: 100px;
        transition: top 0.3s;
    }

    .tos-nav-link {
        color: #64748b;
        padding: 1rem 1.5rem;
        border-left: 2px solid #e2e8f0;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 500;
        text-decoration: none;
    }

    .tos-nav-link:hover {
        color: var(--tos-primary);
        background: rgba(13, 110, 253, 0.03);
    }

    .tos-nav-link.active {
        color: var(--tos-primary);
        border-left-color: var(--tos-primary);
        background: linear-gradient(90deg, rgba(13, 110, 253, 0.05) 0%, rgba(255,255,255,0) 100%);
        padding-left: 2rem;
    }

    .tos-card {
        background: var(--tos-card-bg);
        border: 1px solid rgba(0,0,0,0.05);
        border-radius: 1rem;
        padding: 2.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .tos-card.revealed {
        opacity: 1;
        transform: translateY(0);
    }

    .tos-card:hover {
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
        transform: translateY(-2px);
    }

    .tos-icon-wrapper {
        width: 48px;
        height: 48px;
        background: rgba(13, 110, 253, 0.1);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--tos-primary);
        margin-bottom: 1.5rem;
    }

    .tos-section-title {
        font-weight: 700;
        margin-bottom: 1rem;
        letter-spacing: -0.02em;
    }

    .tos-content p {
        color: #64748b;
        line-height: 1.7;
        margin-bottom: 1rem;
    }

    .tos-content ul {
        list-style: none;
        padding-left: 0;
    }

    .tos-content ul li {
        padding-left: 1.5rem;
        position: relative;
        margin-bottom: 0.5rem;
        color: #64748b;
    }

    .tos-content ul li::before {
        content: '→';
        position: absolute;
        left: 0;
        color: var(--tos-primary);
    }

    .last-updated-badge {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(5px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 0.85rem;
        display: inline-block;
        margin-top: 1rem;
    }
</style>

<div class="tos-hero text-center text-white">
    <div class="container position-relative z-2">
        <h1 class="display-4 fw-bold mb-3">Terms of Service</h1>
        <p class="lead opacity-75 mb-0">Legal agreement for the purchase and use of electronics via Luxen</p>
        <span class="last-updated-badge">Last Revised: <?= date('F j, Y') ?></span>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-5">
        <div class="col-lg-3 d-none d-lg-block">
            <nav class="tos-sidebar" id="tos-scroll-spy">
                <div class="d-flex flex-column">
                    <a href="#tos-1" class="tos-nav-link active">1. Overview</a>
                    <a href="#tos-2" class="tos-nav-link">2. Tech Products</a>
                    <a href="#tos-3" class="tos-nav-link">3. Payments</a>
                    <a href="#tos-4" class="tos-nav-link">4. Shipping & Batteries</a>
                    <a href="#tos-5" class="tos-nav-link">5. Warranty & Returns</a>
                    <a href="#tos-6" class="tos-nav-link">6. Liability</a>
                </div>
            </nav>
        </div>

        <div class="col-lg-9">
            
            <section id="tos-1" class="tos-card revealed">
                <div class="d-flex align-items-center mb-3">
                    <div class="tos-icon-wrapper me-3">
                        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <h2 class="h3 tos-section-title mb-0">Overview & Acceptance</h2>
                </div>
                
                <div class="tos-content">
                    <p>By accessing this website, purchasing electronics, or using our services, you agree to be bound by these Terms of Service. These terms apply to all users of the site, including browsers, vendors, customers, merchants, and contributors of content.</p>
                    <p>Please read these Terms of Service carefully before accessing or using our website. If you do not agree to all the terms and conditions of this agreement, then you may not access the website or use any services.</p>
                </div>
            </section>

            <section id="tos-2" class="tos-card">
                <div class="d-flex align-items-center mb-3">
                    <div class="tos-icon-wrapper me-3">
                        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    </div>
                    <h2 class="h3 tos-section-title mb-0">Product Descriptions & Specs</h2>
                </div>
                <div class="tos-content">
                    <p>We strive to display the colors, specifications, and technical details of our electronics as accurately as possible. However, we do not warrant that product descriptions or other content is accurate, complete, reliable, current, or error-free.</p>
                    <ul>
                        <li>Screen displays may vary based on user hardware.</li>
                        <li>Storage capacity listed excludes operating system files.</li>
                        <li>We reserve the right to limit the sales of our products to any person, geographic region, or jurisdiction.</li>
                        <li>Offers for any product or service made on this site are void where prohibited.</li>
                    </ul>
                </div>
            </section>

            <section id="tos-3" class="tos-card">
                <div class="d-flex align-items-center mb-3">
                    <div class="tos-icon-wrapper me-3">
                        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    </div>
                    <h2 class="h3 tos-section-title mb-0">Pricing & Billing</h2>
                </div>
                <div class="tos-content">
                    <p>Prices for our products are subject to change without notice. We reserve the right at any time to modify or discontinue the Service (or any part or content thereof) without notice at any time.</p>
                    <p>We reserve the right to refuse any order you place with us. In the event that we make a change to or cancel an order, we may attempt to notify you by contacting the e-mail or billing address provided at the time the order was made.</p>
                </div>
            </section>

            <section id="tos-4" class="tos-card">
                <div class="d-flex align-items-center mb-3">
                    <div class="tos-icon-wrapper me-3">
                        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h2 class="h3 tos-section-title mb-0">Shipping & Lithium Batteries</h2>
                </div>
                <div class="tos-content">
                    <p>Shipping times are estimates and are not guaranteed. Risk of loss and title for items purchased pass to you upon delivery of the items to the carrier.</p>
                    <p><strong>Lithium-Ion Regulations:</strong> Due to aviation safety regulations, products containing high-capacity lithium batteries may be subject to specific shipping restrictions:</p>
                    <ul>
                        <li>International shipments may require ground transport only.</li>
                        <li>Expedited shipping may not be available for power banks or loose batteries.</li>
                        <li>We are not responsible for delays caused by dangerous goods inspections.</li>
                    </ul>
                </div>
            </section>

            <section id="tos-5" class="tos-card">
                <div class="d-flex align-items-center mb-3">
                    <div class="tos-icon-wrapper me-3">
                        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <h2 class="h3 tos-section-title mb-0">Warranty & Returns</h2>
                </div>
                <div class="tos-content">
                    <p><strong>1-Year Limited Warranty:</strong> We warrant that electronics purchased directly from us will be free from defects in materials and workmanship for a period of one (1) year from the date of delivery. This does not cover liquid damage, drops, or unauthorized modifications.</p>
                    <p><strong>Returns:</strong> Items may be returned within 30 days of receipt. Devices must be factory reset, unlocked from cloud accounts (iCloud/Google), and returned in original packaging with all accessories.</p>
                </div>
            </section>

            <section id="tos-6" class="tos-card">
                <div class="d-flex align-items-center mb-3">
                    <div class="tos-icon-wrapper me-3">
                        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <h2 class="h3 tos-section-title mb-0">Limitation of Liability</h2>
                </div>
                <div class="tos-content">
                    <p>In no case shall Luxen, our directors, officers, employees, affiliates, agents, contractors, interns, suppliers, service providers or licensors be liable for any injury, loss, claim, or any direct, indirect, incidental, punitive, special, or consequential damages of any kind.</p>
                    <p>This includes, without limitation lost profits, lost revenue, lost savings, loss of data, replacement costs, or any similar damages, whether based in contract, tort (including negligence), strict liability or otherwise.</p>
                </div>
            </section>

        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const observerOptions = {
            root: null,
            rootMargin: '-20% 0px -20% 0px',
            threshold: 0.1
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('revealed');
                    
                    const id = entry.target.getAttribute('id');
                    document.querySelectorAll('.tos-nav-link').forEach(link => {
                        link.classList.remove('active');
                        if(link.getAttribute('href') === '#' + id) {
                            link.classList.add('active');
                        }
                    });
                }
            });
        }, observerOptions);

        document.querySelectorAll('.tos-card').forEach(section => {
            observer.observe(section);
        });

        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href').substring(1);
                const targetElement = document.getElementById(targetId);
                
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 100, 
                        behavior: 'smooth'
                    });
                }
            });
        });
    });
</script>

<?php
    include "components/footer.php"
?>