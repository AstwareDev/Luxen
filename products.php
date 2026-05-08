<?php
$title = "Products - Luxen";
include "components/header.php";

if (file_exists("data/products.php")) {
    include "data/products.php";
} else {
    $products = [];
}

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$filtered_products = $products;

if ($search) {
    $filtered_products = array_filter($products, function($p) use ($search) {
        return stripos($p['name'], $search) !== false || stripos($p['category'], $search) !== false;
    });
}
?>

<style>
    .page-header {
        background: radial-gradient(circle at center, #1e293b 0%, #0f172a 100%);
        padding: 9rem 0 6rem 0;
        margin-bottom: 4rem;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 100%;
        height: 100%;
        background: radial-gradient(circle, rgba(99, 102, 241, 0.15) 0%, transparent 70%);
        pointer-events: none;
    }

    .search-wrapper {
        position: relative;
        max-width: 650px;
        margin: 0 auto;
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 100px;
        padding: 6px;
        display: flex;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        transition: all 0.3s ease;
    }

    .search-wrapper:focus-within {
        background: rgba(255, 255, 255, 0.12);
        border-color: rgba(255, 255, 255, 0.3);
        transform: translateY(-2px);
        box-shadow: 0 30px 60px -12px rgba(99, 102, 241, 0.25);
    }

    .search-input {
        flex-grow: 1;
        background: transparent;
        border: none;
        color: white;
        padding: 12px 25px;
        font-size: 1.1rem;
        font-weight: 300;
        outline: none;
    }

    .search-input::placeholder {
        color: rgba(255, 255, 255, 0.5);
    }

    .search-btn {
        background: #6366f1;
        color: white;
        border: none;
        padding: 10px 28px;
        border-radius: 100px;
        font-weight: 600;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .search-btn:hover {
        background: #818cf8;
        transform: scale(1.05);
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

    .product-card:hover .card-img-wrapper img {
        transform: scale(1.05);
    }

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

    body {
        padding-top: 0 !important;
    }
</style>

<div class="page-header text-center">
    <div class="container position-relative z-2">
        <h1 class="display-3 fw-bold mb-3" style="letter-spacing: -2px;">Explore The Collection</h1>
        <p class="text-light opacity-75 mb-5 fs-5">Premium electronics designed for the modern creator.</p>
        
        <form action="" method="GET" class="search-wrapper">
            <input type="text" name="search" class="search-input" placeholder="Search for headphones, gaming, cameras..." value="<?= htmlspecialchars($search) ?>" autocomplete="off">
            <button type="submit" class="search-btn">
                <span>Search</span>
            </button>
        </form>
    </div>
</div>

<div class="container mb-5" style="min-height: 50vh;">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
        <span class="text-muted fw-medium">
            Showing <?= count($filtered_products) ?> results
            <?php if($search): ?> for "<?= htmlspecialchars($search) ?>"<?php endif; ?>
        </span>
        
        <?php if($search): ?>
            <a href="/products.php" class="text-decoration-none text-danger fw-semibold small">
                &times; Clear Search
            </a>
        <?php endif; ?>
    </div>

    <?php if(empty($filtered_products)): ?>
        <div class="text-center py-5">
            <div class="display-1 text-muted opacity-25 mb-3">🔍</div>
            <h3 class="fw-bold text-dark">No products found</h3>
            <p class="text-secondary">We couldn't find anything matching "<?= htmlspecialchars($search) ?>".</p>
            <a href="/products.php" class="btn btn-outline-dark mt-3 rounded-pill px-4">View All Products</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach($filtered_products as $product): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <a href="view-product.php?id=<?= $product['id'] ?>" class="product-card">
                    <div class="card-img-wrapper">
                        <?php if($product['badge']): ?>
                            <span class="product-badge"><?= $product['badge'] ?></span>
                        <?php endif; ?>
                        <img src="<?= $product['image'] ?>" alt="<?= $product['name'] ?>" loading="lazy">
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
    <?php endif; ?>
</div>

<?php include "components/footer.php"; ?>