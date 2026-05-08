<?php
if (file_exists("data/products.php")) {
    include "data/products.php";
} else {
    $products = [];
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = null;

foreach ($products as $p) {
    if ($p['id'] === $id) {
        $product = $p;
        break;
    }
}

$title = $product ? $product['name'] . " - Luxen" : "Product Not Found";
include "components/header.php";
?>

<style>
    .breadcrumb-item a {
        color: #64748b;
        text-decoration: none;
    }
    .breadcrumb-item.active {
        color: #0f172a;
    }
    
    .product-gallery {
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        background: #fff;
    }
    
    .product-main-img {
        width: 100%;
        height: auto;
        object-fit: cover;
    }

    .badge-soft {
        background: rgba(99, 102, 241, 0.1);
        color: #6366f1;
        padding: 5px 12px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.8rem;
        display: inline-block;
        margin-bottom: 1rem;
    }

    .price-lg {
        font-size: 2.5rem;
        font-weight: 800;
        color: #0f172a;
    }

    .old-price-lg {
        font-size: 1.5rem;
        color: #94a3b8;
        text-decoration: line-through;
        margin-left: 10px;
        font-weight: 400;
    }

    .btn-cart-lg {
        background: #0f172a;
        color: white;
        padding: 15px 30px;
        border-radius: 12px;
        font-weight: 600;
        width: 100%;
        border: none;
        transition: all 0.2s;
    }

    .btn-cart-lg:hover {
        background: #6366f1;
        color: white;
        transform: translateY(-2px);
    }

    .info-box {
        background: #f8fafc;
        border-radius: 12px;
        padding: 20px;
        height: 100%;
    }
</style>

<div class="container py-5 mt-5">
    <?php if (!$product): ?>
        <div class="text-center py-5">
            <h1 class="display-1 fw-bold text-muted">404</h1>
            <h2>Product Not Found</h2>
            <p class="mb-4">The product you are looking for does not exist or has been removed.</p>
            <a href="/products.php" class="btn btn-primary rounded-pill px-4">Back to Shop</a>
        </div>
    <?php else: ?>
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">Home</a></li>
                <li class="breadcrumb-item"><a href="/products.php">Shop</a></li>
                <li class="breadcrumb-item"><a href="/products.php?search=<?= urlencode($product['category']) ?>"><?= $product['category'] ?></a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= $product['name'] ?></li>
            </ol>
        </nav>

        <div class="row g-5">
            <div class="col-lg-6">
                <div class="product-gallery">
                    <img src="<?= $product['image'] ?>" alt="<?= $product['name'] ?>" class="product-main-img">
                </div>
                <div class="row g-2 mt-2">
                    <div class="col-3">
                        <img src="<?= $product['image'] ?>" class="img-fluid rounded border opacity-50" style="cursor: pointer;">
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <?php if($product['badge']): ?>
                    <span class="badge-soft"><?= $product['badge'] ?></span>
                <?php endif; ?>
                
                <h1 class="fw-bold mb-2"><?= $product['name'] ?></h1>
                <p class="text-muted mb-4">Category: <?= $product['category'] ?></p>

                <div class="d-flex align-items-center mb-4">
                    <span class="price-lg">$<?= number_format($product['price'], 2) ?></span>
                    <?php if($product['old_price']): ?>
                        <span class="old-price-lg">$<?= number_format($product['old_price'], 2) ?></span>
                    <?php endif; ?>
                </div>

                <p class="lead text-secondary mb-5">
                    Experience the pinnacle of <?= strtolower($product['category']) ?> technology. 
                    Designed for performance, built with premium materials, and engineered to last. 
                    Secure yours today.
                </p>

                <div class="row g-3 mb-5">
                    <div class="col-sm-4">
                        <input type="number" class="form-control form-control-lg text-center" value="1" min="1">
                    </div>
                    <div class="col-sm-8">
                        <button class="btn btn-cart-lg">Add to Cart</button>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-6">
                        <div class="info-box">
                            <h6 class="fw-bold"><i class="bi bi-truck me-2"></i>Free Shipping</h6>
                            <small class="text-muted">On all orders over $100</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="info-box">
                            <h6 class="fw-bold"><i class="bi bi-shield-check me-2"></i>Warranty</h6>
                            <small class="text-muted">2 Years comprehensive</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include "components/footer.php"; ?>