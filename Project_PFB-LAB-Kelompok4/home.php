<?php
    include 'utils/db.php';
    include 'header.php';
    $halaman = "home";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>L&amp;W</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/home.css">
</head>
<body>
<?php include 'navbar.php'; ?>

    <section id="banner-section">
        <div class="banner-content" id="banner-1">
            <img class="product-image" src="assets/images/banner/banner-1.jpg" alt="Perfume bottles on a vanity table">
            <div class="banner-text">
                <p>NICHE FRAGRANCES COLLECTION</p>
                <h1>New Arrival This Spring</h1>
                <a href="product-catalog.php">SHOP NOW</a>
            </div>
            <div class="banner-dots">
                <a href="#banner-1" class="active"></a>
                <a href="#banner-2"></a>
                <a href="#banner-3"></a>
                <a href="#banner-4"></a>
                <a href="#banner-5"></a>
            </div>
        </div>

        <div class="banner-content" id="banner-2">
            <img class="product-image" src="assets/images/banner/banner-2.jpg" alt="Perfume collection with roses">
            <div class="banner-text">
                <p>PAYDAY HAUL</p>
                <h1>Save up to 79% &amp; 75K off</h1>
                <a href="product-catalog.php">SHOP NOW</a>
            </div>
            <div class="banner-dots">
                <a href="#banner-1"></a>
                <a href="#banner-2" class="active"></a>
                <a href="#banner-3"></a>
                <a href="#banner-4"></a>
                <a href="#banner-5"></a>
            </div>
        </div>

        <div class="banner-content" id="banner-3">
            <img class="product-image" src="assets/images/banner/banner-3.jpg" alt="Perfume bottles on satin fabric">
            <div class="banner-text">
                <p>THE ART OF FRAGRANCE</p>
                <h1>Find a scent that feels like you.</h1>
                <a href="product-catalog.php">SHOP NOW</a>
            </div>
            <div class="banner-dots">
                <a href="#banner-1"></a>
                <a href="#banner-2"></a>
                <a href="#banner-3" class="active"></a>
                <a href="#banner-4"></a>
                <a href="#banner-5"></a>
            </div>
        </div>

        <div class="banner-content" id="banner-4">
            <img class="product-image" src="assets/images/banner/banner-4.jpg" alt="Perfume bottles on marble pedestals">
            <div class="banner-text">
                <p>TIMELESS COLLECTION</p>
                <h1>Make every day memorable.</h1>
                <a href="product-catalog.php">SHOP NOW</a>
            </div>
            <div class="banner-dots">
                <a href="#banner-1"></a>
                <a href="#banner-2"></a>
                <a href="#banner-3"></a>
                <a href="#banner-4" class="active"></a>
                <a href="#banner-5"></a>
            </div>
        </div>

        <div class="banner-content" id="banner-5">
            <img class="product-image" src="assets/images/banner/banner-5.jpg" alt="Perfume bottles with rose petals">
            <div class="banner-text">
                <p>100% AUTHENTIC</p>
                <h1>Your signature fragrance awaits.</h1>
                <a href="product-catalog.php">SHOP NOW</a>
            </div>
            <div class="banner-dots">
                <a href="#banner-1"></a>
                <a href="#banner-2"></a>
                <a href="#banner-3"></a>
                <a href="#banner-4"></a>
                <a href="#banner-5" class="active"></a>
            </div>
        </div>
    </section>

    <footer>
        <p>
            &copy; 2026 L&amp;W Luxury &amp; Woods. All Rights Reserved.
        </p>
    </footer>
</body>
</html>
