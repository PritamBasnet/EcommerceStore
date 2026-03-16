<?php
include "db.php";
$result = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pritkes | Premium Essentials</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --accent: #6366f1;
            --accent-soft: rgba(99, 102, 241, 0.1);
            --dark: #0f172a;
            --glass: rgba(255, 255, 255, 0.7);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #ffffff;
            color: var(--dark);
        }

        /* --- MODERN HERO SECTION --- */
        .hero-wrapper {
            position: relative;
            padding: 120px 0 100px;
            background: radial-gradient(circle at 90% 10%, var(--accent-soft) 0%, transparent 40%),
                        radial-gradient(circle at 10% 90%, rgba(244, 63, 94, 0.05) 0%, transparent 40%);
            overflow: hidden;
        }

        .hero-badge {
            display: inline-block;
            padding: 6px 16px;
            background: var(--accent-soft);
            color: var(--accent);
            border-radius: 100px;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 20px;
        }

        .hero-title {
            font-size: clamp(2.5rem, 6vw, 4.5rem);
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -0.04em;
            margin-bottom: 25px;
        }

        .text-gradient {
            background: linear-gradient(135deg, var(--accent), #f43f5e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-subtitle {
            font-size: 1.15rem;
            color: #64748b;
            max-width: 500px;
            margin-bottom: 40px;
            line-height: 1.6;
        }

        /* Hero Image/Card Animation */
        .hero-visual {
            position: relative;
            z-index: 1;
        }

        .floating-card {
            background: white;
            padding: 20px;
            border-radius: 24px;
            box-shadow: 0 40px 80px -15px rgba(0,0,0,0.15);
            transform: rotate(3deg);
            transition: all 0.5s ease;
        }

        .floating-card:hover {
            transform: rotate(0deg) scale(1.05);
        }

        /* --- PRODUCT GRID --- */
        .section-header { margin-bottom: 50px; }

        .product-card {
            border: none;
            border-radius: 24px;
            background: #fff;
            transition: all 0.3s ease;
        }

        .product-card:hover {
            box-shadow: 0 30px 60px -12px rgba(15, 23, 42, 0.12);
            transform: translateY(-8px);
        }

        .img-wrapper {
            border-radius: 20px;
            margin: 12px;
            overflow: hidden;
            aspect-ratio: 1/1;
        }

        .btn-primary-custom {
            background-color: var(--dark);
            color: white;
            border-radius: 14px;
            padding: 14px 32px;
            font-weight: 600;
            border: none;
            transition: 0.3s;
        }

        .btn-primary-custom:hover {
            background-color: var(--accent);
            box-shadow: 0 10px 20px -5px var(--accent-soft);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top bg-white border-bottom py-3">
    <div class="container">
        <a class="navbar-brand fw-extrabold fs-3" href="#">Pritkes</a>
        <div class="d-flex align-items-center">
            <a href="login.php" class="btn btn-link text-dark text-decoration-none fw-bold me-2">Login</a>
            <a href="register.php" class="btn btn-dark rounded-pill px-4">Get Started</a>
        </div>
    </div>
</nav>

<div class="hero-wrapper">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="hero-badge">Curated Collection 2026</span>
                <h1 class="hero-title">Elevate your  <span class="text-gradient">Everyday Cap.</span></h1>
                <p class="hero-subtitle">
                    Crafted for everyday comfort and effortless style.
This cap combines a modern look with a perfect fit, making it your go-to accessory for any day.
                </p>
                <div class="d-flex gap-3">
                    <a href="#shop" class="btn btn-primary-custom">Explore Shop</a>
                    <a href="#" class="btn btn-outline-dark rounded-pill px-4 d-flex align-items-center">
                        View Lookbook
                    </a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div class="hero-visual">
                    <div class="floating-card">
                        <img src="./upload/1773577014.webp" class="img-fluid rounded-4" alt="Featured Product">
                        <div class="mt-3 d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0 fw-bold">Limited T shirt</h6>
                                <small class="text-muted">...</small>
                            </div>
                            <span class="badge bg-dark rounded-pill">$399</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="shop" class="container py-5">
    <div class="section-header d-flex justify-content-between align-items-end">
        <div>
            <h2 class="fw-bold h1">Featured Products</h2>
            <p class="text-muted">Handpicked for quality and durability.</p>
        </div>
        <div class="d-none d-md-block">
            <button class="btn btn-light rounded-circle me-2">←</button>
            <button class="btn btn-light rounded-circle">→</button>
        </div>
    </div>

    <div class="row g-4">
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <div class="col-sm-6 col-lg-4 col-xl-3">
            <div class="product-card card h-100 shadow-sm">
                <div class="img-wrapper">
                    <?php if($row['image']): ?>
                        <img src="upload/<?php echo $row['image']; ?>" class="w-100 h-100 object-fit-cover" alt="...">
                    <?php else: ?>
                        <div class="bg-light d-flex align-items-center justify-content-center h-100">No Image</div>
                    <?php endif; ?>
                </div>
                <div class="card-body pt-0">
                    <h6 class="text-muted small mb-1">Standard Item</h6>
                    <h5 class="fw-bold mb-3"><?php echo htmlspecialchars($row['name']); ?></h5>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="h5 mb-0 fw-bold text-primary">$<?php echo number_format($row['price'], 2); ?></span>
                        <a href="#" class="btn btn-dark btn-sm rounded-pill px-3">Add</a>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<footer class="py-5 border-top mt-5 bg-white">
    <div class="container text-center">
        <p class="text-muted small mb-0">&copy; 2026 Pritkes STORE. DESIGNED FOR EXCELLENCE.</p>
    </div>
</footer>

</body>
</html>