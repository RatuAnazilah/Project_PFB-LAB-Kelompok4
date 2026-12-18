<?php
    include 'utils/db.php';
    include 'header.php';
    harusAdmin();
    $halaman = "dashboard";

    $totalProducts = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM products"))[0];
    $totalBrands = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM brands"))[0];
    $totalTransactions = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM transactions"))[0];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>L&amp;W | Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
<?php include 'navbar.php'; ?>

    <section id="dashboard-section">

        <div class="page-header">
            <h2>Admin Dashboard</h2>
        </div>

        <div id="summary-container">

            <div class="summary-card">
                <h3>Total Products</h3>
                <p class="total"><?php echo $totalProducts; ?></p>
                <button class="btn-outline" onclick="window.location.href='manage-products.php'">MANAGE PRODUCTS</button>
            </div>

            <div class="summary-card">
                <h3>Total Brands</h3>
                <p class="total"><?php echo $totalBrands; ?></p>
                <button class="btn-outline" onclick="window.location.href='manage-brands.php'">MANAGE BRANDS</button>
            </div>

            <div class="summary-card">
                <h3>Total Transactions</h3>
                <p class="total"><?php echo $totalTransactions; ?></p>
                <button class="btn-outline" onclick="window.location.href='transactions.php'">VIEW TRANSACTIONS</button>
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
