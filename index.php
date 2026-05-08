<?php
$title = "Luxen - Home";
include "components/header.php";
include "data/products.php";

$trending_products = array_slice($products, 0, 8);
?>

<style>
    body { padding-top: 0 !important; }

    .hero-carousel {
        position: relative;
        height: 100vh;
        width: 100%;
        overflow: hidden;
        background: #000;
    }

    .carousel-item {
        height: 100vh;
        background-color: #000;
    }

    .carousel-item img {
        height: 100%;
        width: 100%;
        object-fit: cover;
        opacity: 0.8;
        transform: scale(1.0);
        transition: transform 10s ease-out;
    }

    .carousel-item.active img {
        transform: scale(1.1);
    }

    .hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to right, rgba(0, 0, 0, 0.9) 0%, rgba(0, 0, 0, 0.5) 50%, transparent 100%);
        z-index: 1;
    }

    .carousel-caption {
        z-index: 2;
        bottom: 0;
        top: 0;
        left: 0;
        right: 0;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        text-align: left;
        padding-left: 10%;
    }

    .hero-badge {
        font-size: 0.85rem;
        font-weight: 700;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: #6366f1;
        margin-bottom: 1rem;
        opacity: 0;
        transform: translateY(20px);
    }

    .hero-title {
        font-size: 5rem;
        font-weight: 800;
        line-height: 1;
        margin-bottom: 1rem;
        color: white;
        letter-spacing: -2px;
        opacity: 0;
        transform: translateY(30px);
    }

    .hero-price {
        font-size: 1.5rem;
        color: white;
        font-weight: 300;
        margin-bottom: 1.5rem;
        opacity: 0;
        transform: translateY(30px);
    }
    
    .hero-price span {
        font-size: 1rem;
        color: #94a3b8;
        text-decoration: line-through;
        margin-right: 10px;
    }

    .hero-desc {
        color: #cbd5e1;
        max-width: 500px;
        margin-bottom: 2.5rem;
        font-size: 1.1rem;
        line-height: 1.6;
        opacity: 0;
        transform: translateY(30px);
    }

    .btn-luxen-primary {
        background: white;
        color: black;
        border-radius: 50px;
        padding: 12px 35px;
        font-weight: 700;
        transition: transform 0.2s;
        text-decoration: none;
        display: inline-block;
    }
    .btn-luxen-primary:hover { transform: scale(1.05); color: black; }

    .carousel-item.active .hero-badge { animation: fadeInUp 0.8s ease forwards 0.3s; }
    .carousel-item.active .hero-title { animation: fadeInUp 0.8s ease forwards 0.4s; }
    .carousel-item.active .hero-price { animation: fadeInUp 0.8s ease forwards 0.5s; }
    .carousel-item.active .hero-desc  { animation: fadeInUp 0.8s ease forwards 0.6s; }
    .carousel-item.active .hero-btns  { animation: fadeInUp 0.8s ease forwards 0.7s; }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    section { padding: 5rem 0; }
    
    .section-title {
        font-weight: 700;
        margin-bottom: 3rem;
        position: relative;
        display: inline-block;
        color: #0f172a;
    }
    
    .section-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 0;
        width: 60px;
        height: 3px;
        background: #6366f1;
    }

    .product-card {
        background: white;
        border: 1px solid #f1f5f9;
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        height: 100%;
        display: flex;
        flex-direction: column;
        text-decoration: none;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        border-color: #cbd5e1;
    }

    .card-img-wrapper {
        position: relative;
        padding-top: 100%;
        overflow: hidden;
        background: #f8fafc;
    }

    .card-img-wrapper img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .product-card:hover .card-img-wrapper img { transform: scale(1.05); }

    .product-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        background: rgba(15, 23, 42, 0.9);
        color: white;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        z-index: 2;
    }

    .card-content {
        padding: 1.25rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .product-category {
        color: #94a3b8;
        font-size: 0.8rem;
        text-transform: uppercase;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .product-title {
        font-weight: 600;
        font-size: 1.1rem;
        margin-bottom: 0.5rem;
        color: #0f172a;
    }

    .product-price {
        font-weight: 700;
        color: #6366f1;
        font-size: 1.1rem;
        margin-top: auto;
    }

    .old-price {
        color: #94a3b8;
        text-decoration: line-through;
        font-size: 0.9rem;
        margin-left: 8px;
        font-weight: 400;
    }

    .feature-icon {
        width: 60px;
        height: 60px;
        background: rgba(99, 102, 241, 0.1);
        color: #6366f1;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.5rem;
    }
    
    .feature-icon svg {
        width: 28px;
        height: 28px;
    }

    @media (max-width: 768px) {
        .hero-title { font-size: 3rem; }
        .hero-overlay { background: rgba(0,0,0,0.6); }
        .carousel-caption { padding-left: 2rem; padding-right: 2rem; align-items: center; text-align: center; }
    }
</style>

<div id="luxenHero" class="carousel slide carousel-fade hero-carousel" data-bs-ride="carousel" data-bs-interval="6000">
    <div class="carousel-indicators mb-5">
        <button type="button" data-bs-target="#luxenHero" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#luxenHero" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#luxenHero" data-bs-slide-to="2"></button>
        <button type="button" data-bs-target="#luxenHero" data-bs-slide-to="3"></button>
        <button type="button" data-bs-target="#luxenHero" data-bs-slide-to="4"></button>
    </div>

    <div class="carousel-inner">
        <div class="carousel-item active">
            <div class="hero-overlay"></div>
            <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=1920&auto=format&fit=crop" alt="Luxen X1 Headphones">
            <div class="carousel-caption">
                <span class="hero-badge">New Arrival</span>
                <h1 class="hero-title">Pure.<br>Silence.</h1>
                <div class="hero-price"><span>$399</span> $299</div>
                <p class="hero-desc">Experience the Luxen X1. Industry-leading noise cancellation meets studio-quality audio in a lightweight, premium chassis.</p>
                <div class="hero-btns">
                    <a href="/products.php" class="btn btn-luxen-primary">Shop Now</a>
                </div>
            </div>
        </div>

        <div class="carousel-item">
            <div class="hero-overlay"></div>
            <img src="https://images.unsplash.com/photo-1616348436168-de43ad0db179?q=80&w=1920&auto=format&fit=crop" alt="Smartphone">
            <div class="carousel-caption">
                <span class="hero-badge">Flagship</span>
                <h1 class="hero-title">Vision<br>Evolved.</h1>
                <div class="hero-price">Starting at $999</div>
                <p class="hero-desc">The new Luxen Edge. Featuring a borderless titanium display and our most powerful processor ever created.</p>
                <div class="hero-btns">
                    <a href="/products.php" class="btn btn-luxen-primary">Shop Now</a>
                </div>
            </div>
        </div>

        <div class="carousel-item">
            <div class="hero-overlay"></div>
            <img src="https://images.unsplash.com/photo-1593640408182-31c70c8268f5?q=80&w=1920&auto=format&fit=crop" alt="Gaming Setup">
            <div class="carousel-caption">
                <span class="hero-badge">Performance</span>
                <h1 class="hero-title">Unrivaled<br>Power.</h1>
                <div class="hero-price">$1,499</div>
                <p class="hero-desc">Dominate the leaderboard with the Luxen G-Series. Ray-tracing graphics, liquid cooling, and zero compromise.</p>
                <div class="hero-btns">
                    <a href="/products.php" class="btn btn-luxen-primary">Shop Now</a>
                </div>
            </div>
        </div>

        <div class="carousel-item">
            <div class="hero-overlay"></div>
            <img src="https://images.unsplash.com/photo-1473968512647-3e447244af8f?q=80&w=1920&auto=format&fit=crop" alt="Drone">
            <div class="carousel-caption">
                <span class="hero-badge">Adventure</span>
                <h1 class="hero-title">Take<br>Flight.</h1>
                <div class="hero-price">$899</div>
                <p class="hero-desc">Capture the world from above with the Sky Drone Air. 4K HDR video, obstacle avoidance, and 45-minute flight time.</p>
                <div class="hero-btns">
                    <a href="/products.php" class="btn btn-luxen-primary">Shop Now</a>
                </div>
            </div>
        </div>

        <div class="carousel-item">
            <div class="hero-overlay"></div>
            <img src="https://images.unsplash.com/photo-1508685096489-7aacd43bd3b1?q=80&w=1920&auto=format&fit=crop" alt="Smartwatch">
            <div class="carousel-caption">
                <span class="hero-badge">Wearable</span>
                <h1 class="hero-title">Stay<br>Connected.</h1>
                <div class="hero-price">$349</div>
                <p class="hero-desc">The Luxen Watch Series 5 monitors your health, tracks your fitness, and keeps you in sync with your digital life.</p>
                <div class="hero-btns">
                    <a href="/products.php" class="btn btn-luxen-primary">Shop Now</a>
                </div>
            </div>
        </div>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#luxenHero" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#luxenHero" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
    </button>
</div>

<section>
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h2 class="section-title h2 m-0">Trending Now</h2>
            <a href="/products.php" class="text-decoration-none fw-semibold">View All Products &rarr;</a>
        </div>

        <div class="row g-4">
            <?php foreach($trending_products as $product): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <a href="view-product.php?id=<?= $product['id'] ?>" class="product-card">
                    <div class="card-img-wrapper">
                        <?php if($product['badge']): ?>
                            <span class="product-badge"><?= $product['badge'] ?></span>
                        <?php endif; ?>
                        <img src="<?= $product['image'] ?>" alt="<?= $product['name'] ?>">
                    </div>
                    <div class="card-content">
                        <div class="product-category"><?= $product['category'] ?></div>
                        <h3 class="product-title"><?= $product['name'] ?></h3>
                        <div class="product-price">
                            $<?= number_format($product['price'], 2) ?>
                            <?php if($product['old_price']): ?>
                                <span class="old-price">$<?= number_format($product['old_price'], 2) ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="mt-3 btn btn-dark w-100">View Details</div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="bg-light">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="p-4 h-100">
                    <div class="feature-icon mx-auto">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-rocket-takeoff-fill" viewBox="0 0 16 16"><path d="M12.17 9.53c2.27-2.38 3.038-5.632 2.17-7.86a.988.988 0 0 0-.29-.292c-2.228-.868-5.48-.102-7.86 2.17l-.598.6c-2.422 2.42-3.1 6.804-1.474 9.387-1.168.618-2.653 1.22-4.088 1.808a.956.956 0 0 0-.077 1.408l1.412 1.411c.36.36.953.36 1.353.033.486-.395 1.132-.975 1.714-1.636 2.583 1.625 6.967.95 9.387-1.473l.6-.598Z"/></svg>
                    </div>
                    <h4>Same Day Shipping</h4>
                    <p class="text-muted">Order before 2 PM and get your gear moving immediately.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 h-100">
                    <div class="feature-icon mx-auto">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-shield-fill-check" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M8 0c-.69 0-1.843.265-2.928.56-1.11.3-2.229.655-2.887.87a1.54 1.54 0 0 0-1.044 1.263 45 45 0 0 0-.078 5.017c.02 1.687.675 3.615 2.806 6.07l.276.313.292-.28c2.305-2.207 2.809-4.285 2.839-6.096.009-.595.013-1.137.013-1.609V1.062zM10.854 5.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 7.793l2.646-2.647a.5.5 0 0 1 .708 0z"/></svg>
                    </div>
                    <h4>2-Year Warranty</h4>
                    <p class="text-muted">We stand by our quality. All electronics come with coverage.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 h-100">
                    <div class="feature-icon mx-auto">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-arrow-counterclockwise" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M8 3a5 5 0 1 1-4.546 2.914.5.5 0 0 0-.908-.417A6 6 0 1 0 8 2v1z"/><path fill-rule="evenodd" d="M8 4.466V.534a.25.25 0 0 0-.41-.192L5.23 2.308a.25.25 0 0 0 0 .384l2.36 1.966A.25.25 0 0 0 8 4.466z"/></svg>
                    </div>
                    <h4>Easy Returns</h4>
                    <p class="text-muted">Not feeling it? Return it within 30 days, no questions asked.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include "components/footer.php"; ?>