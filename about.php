<?php
$title = "About Us - Luxen";
include "components/header.php";
?>

<style>
    body {
        padding-top: 0 !important;
    }

    .about-header {
        background: radial-gradient(circle at top right, #1e293b 0%, #0f172a 100%);
        padding: 10rem 0 6rem 0;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .about-header::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }

    .about-img-wrapper {
        position: relative;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    }

    .about-img-wrapper img {
        width: 100%;
        height: auto;
        display: block;
        transition: transform 0.7s ease;
    }

    .about-img-wrapper:hover img {
        transform: scale(1.05);
    }

    .stat-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 2rem;
        text-align: center;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        border-color: #cbd5e1;
    }

    .stat-number {
        font-size: 3rem;
        font-weight: 800;
        color: #6366f1;
        line-height: 1;
        margin-bottom: 0.5rem;
    }

    .value-icon {
        width: 64px;
        height: 64px;
        background: rgba(99, 102, 241, 0.1);
        color: #6366f1;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.5rem;
    }

    .team-member {
        position: relative;
        margin-bottom: 2rem;
    }

    .team-img {
        border-radius: 16px;
        width: 100%;
        margin-bottom: 1rem;
        filter: grayscale(100%);
        transition: all 0.3s ease;
    }

    .team-member:hover .team-img {
        filter: grayscale(0%);
    }

    .cta-section {
        background: #0f172a;
        color: white;
        padding: 5rem 0;
        position: relative;
        overflow: hidden;
    }
</style>

<header class="about-header">
    <div class="container position-relative z-2 text-center">
        <span class="text-uppercase tracking-wider fw-bold text-white-50 mb-3 d-block" style="letter-spacing: 3px;">Our Story</span>
        <h1 class="display-2 fw-bold mb-4">Redefining The Standard.</h1>
        <p class="lead text-white-50 mx-auto" style="max-width: 700px;">
            Luxen isn't just an electronics store. It's a curation of the future. We believe technology should be seamless, powerful, and beautiful.
        </p>
    </div>
</header>

<section class="py-5 my-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="about-img-wrapper">
                    <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=1200&auto=format&fit=crop" alt="Luxen Office">
                </div>
            </div>
            <div class="col-lg-6">
                <h2 class="display-5 fw-bold mb-4">The Luxen Vision</h2>
                <p class="text-secondary fs-5 mb-4">
                    Founded in 2024, Luxen emerged from a simple observation: the digital marketplace was cluttered, confusing, and lacked soul. We set out to change that.
                </p>
                <p class="text-secondary mb-5">
                    We meticulously select every product in our catalog. If it doesn't meet our strict standards for build quality, performance, and aesthetic design, we don't sell it. Our mission is to bridge the gap between human potential and technological innovation.
                </p>
                
                <div class="row g-4">
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="#6366f1" viewBox="0 0 16 16">
                                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                <path d="M10.97 4.97a.235.235 0 0 0-.02.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05z"/>
                            </svg>
                            <span class="fw-bold">Certified Quality</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="#6366f1" viewBox="0 0 16 16">
                                <path d="M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1zm3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4h-3.5zM2 5h12v9a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V5z"/>
                            </svg>
                            <span class="fw-bold">Global Shipping</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-light py-5">
    <div class="container py-4">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-number">50k+</div>
                    <div class="text-muted fw-semibold">Products Sold</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-number">99%</div>
                    <div class="text-muted fw-semibold">Customer Satisfaction</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-number">24/7</div>
                    <div class="text-muted fw-semibold">Expert Support</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 my-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold display-6">Our Core Values</h2>
            <p class="text-secondary">The principles that drive every decision we make.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="p-4 border rounded-4 h-100 bg-white">
                    <div class="value-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M11.251.068a.5.5 0 0 1 .227.58L9.677 6.5H13a.5.5 0 0 1 .364.843l-8 8.5a.5.5 0 0 1-.842-.49L6.323 9.5H3a.5.5 0 0 1-.364-.843l8-8.5a.5.5 0 0 1 .615-.09z"/>
                        </svg>
                    </div>
                    <h4>Innovation First</h4>
                    <p class="text-secondary">We don't follow trends; we set them. Our catalog is constantly updated with the latest breakthroughs in tech.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 border rounded-4 h-100 bg-white">
                    <div class="value-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M5.338 1.59a61.44 61.44 0 0 0-2.837.856.481.481 0 0 0-.328.39c-.554 4.157.726 7.19 2.253 9.188a10.725 10.725 0 0 0 2.287 2.233c.346.244.652.42.893.533.12.057.218.095.293.118a.55.55 0 0 0 .101.025.615.615 0 0 0 .1-.025c.076-.023.174-.061.294-.118.24-.113.547-.29.893-.533a10.726 10.726 0 0 0 2.287-2.233c1.527-1.997 2.807-5.031 2.253-9.188a.48.48 0 0 0-.328-.39c-.651-.213-1.75-.56-2.837-.855C9.552 1.29 8.531 1.067 8 1.067c-.53 0-1.552.223-2.662.524zM5.072.56C6.157.265 7.31 0 8 0s1.843.265 2.928.56c1.11.3 2.229.655 2.887.87a1.54 1.54 0 0 1 1.044 1.263 45.6 45.6 0 0 1 .078 5.017c-.02 1.687-.675 3.615-2.806 6.07l-.276.313-.292.28c-2.305 2.207-2.809 4.285-2.839 6.096h-.642c-.03-1.811-.534-3.89-2.839-6.096l-.292-.28-.276-.313c-2.131-2.455-2.786-4.383-2.806-6.07a45.6 45.6 0 0 1 .078-5.017 1.54 1.54 0 0 1 1.044-1.263c.658-.214 1.777-.57 2.887-.87z"/>
                        </svg>
                    </div>
                    <h4>Uncompromised Quality</h4>
                    <p class="text-secondary">Cheap plastic doesn't belong here. We only stock items that feel as good as they look and perform.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 border rounded-4 h-100 bg-white">
                    <div class="value-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H7Zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm-5.784 6A2.238 2.238 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.325 6.325 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1h4.216ZM4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z"/>
                        </svg>
                    </div>
                    <h4>Community Focused</h4>
                    <p class="text-secondary">We are building more than a store. We are building a loop of creators, gamers, and professionals.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cta-section text-center">
    <div class="container position-relative z-2">
        <h2 class="display-4 fw-bold mb-4">Experience the Difference</h2>
        <p class="lead text-white-50 mb-5">Ready to upgrade your setup? Dive into our curated collection today.</p>
        <a href="/products.php" class="btn btn-light rounded-pill px-5 py-3 fw-bold text-dark">Shop Now</a>
    </div>
</section>

<?php include "components/footer.php"; ?>