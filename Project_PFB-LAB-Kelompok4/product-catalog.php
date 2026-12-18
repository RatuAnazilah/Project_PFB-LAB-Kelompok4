<?php
    include 'utils/db.php';
    include 'header.php';
    $halaman = "catalog";

    $search = isset($_GET['search']) ? trim($_GET['search']) : "";
    $brand = isset($_GET['brand']) ? $_GET['brand'] : "";
    $sort = isset($_GET['sort']) ? $_GET['sort'] : "newest";

    $brands = mysqli_query($conn, "SELECT * FROM brands ORDER BY brandName");

    $sql = "SELECT p.*, b.brandName FROM products p JOIN brands b ON p.brandID = b.brandID WHERE p.productName LIKE ?";
    if($brand != ""){
        $sql .= " AND p.brandID = ?";
    }

    if($sort == "highest"){
        $sql .= " ORDER BY p.productPrice DESC";
    } else if($sort == "lowest"){
        $sql .= " ORDER BY p.productPrice ASC";
    } else if($sort == "oldest"){
        $sql .= " ORDER BY p.productID ASC";
    } else {
        $sql .= " ORDER BY p.productID DESC";
    }

    $cari = "%" . $search . "%";
    $stmt = mysqli_prepare($conn, $sql);
    if($brand != ""){
        mysqli_stmt_bind_param($stmt, "si", $cari, $brand);
    } else {
        mysqli_stmt_bind_param($stmt, "s", $cari);
    }
    mysqli_stmt_execute($stmt);
    $products = mysqli_stmt_get_result($stmt);
    $jumlah = mysqli_num_rows($products);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>L&amp;W | Catalog</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/product-catalog.css">
</head>
<body>
<?php include 'navbar.php'; ?>

    <main>
        <div class="catalog-filter">
            <form action="product-catalog.php" method="get">
                <input type="search" name="search" placeholder="Search" aria-label="Search catalog" value="<?php echo htmlspecialchars($search); ?>">
                <select name="brand" aria-label="Select brand">
                    <option value="">All Brands</option>
<?php while($b = mysqli_fetch_assoc($brands)): ?>
                    <option value="<?php echo $b['brandID']; ?>" <?php echo $brand == $b['brandID'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($b['brandName']); ?></option>
<?php endwhile; ?>
                </select>

                <select name="sort" id="sort" aria-label="Sort catalog">
                    <option value="newest" <?php echo $sort == 'newest' ? 'selected' : ''; ?>>Newest First</option>
                    <option value="highest" <?php echo $sort == 'highest' ? 'selected' : ''; ?>>Highest Price</option>
                    <option value="lowest" <?php echo $sort == 'lowest' ? 'selected' : ''; ?>>Lowest Price</option>
                    <option value="oldest" <?php echo $sort == 'oldest' ? 'selected' : ''; ?>>Oldest</option>
                </select>
                <button type="submit">Apply</button>
                <p>Results: <?php echo $jumlah; ?> products</p>
            </form>
        </div>

        <div id="card-container">
<?php while($p = mysqli_fetch_assoc($products)): ?>
            <a class="product-content" href="product-detail.php?id=<?php echo $p['productID']; ?>">
                <img class="product-image" src="<?php echo htmlspecialchars($p['productImage']); ?>" alt="<?php echo htmlspecialchars($p['productName']); ?>">
                <h3><?php echo htmlspecialchars(strtoupper($p['brandName'])); ?></h3>
                <p><?php echo htmlspecialchars($p['productName']); ?></p>
                <strong><?php echo rupiah($p['productPrice']); ?></strong>
            </a>
<?php endwhile; ?>
        </div>
    </main>

    <footer>
        <p>
            &copy; 2026 L&amp;W Luxury &amp; Woods. All Rights Reserved.
        </p>
    </footer>
</body>
</html>
