<?php
    include 'utils/db.php';
    include 'header.php';
    harusAdmin();
    $halaman = "products";

    $pesan = "";

    if(isset($_POST['deleteProduct'])){
        $productID = $_POST['productID'];

        $stmt = mysqli_prepare($conn, "SELECT COUNT(*) FROM transactiondetails WHERE productID = ?");
        mysqli_stmt_bind_param($stmt, "i", $productID);
        mysqli_stmt_execute($stmt);
        $dipakai = mysqli_fetch_row(mysqli_stmt_get_result($stmt))[0];

        if($dipakai > 0){
            $pesan = "Product cannot be deleted because it is already used in transaction.";
        } else {
            $stmt = mysqli_prepare($conn, "DELETE FROM products WHERE productID = ?");
            mysqli_stmt_bind_param($stmt, "i", $productID);
            mysqli_stmt_execute($stmt);
            header("Location: manage-products.php");
            exit;
        }
    }

    $products = mysqli_query($conn, "SELECT p.*, b.brandName FROM products p JOIN brands b ON p.brandID = b.brandID ORDER BY p.productID DESC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>L&amp;W | Manage Products</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
<?php include 'navbar.php'; ?>

    <section id="product-section">

        <div class="page-header">
            <h2>Manage Products</h2>
            <button class="btn-primary" onclick="window.location.href='product-form.php'">ADD PRODUCT</button>
        </div>

<?php if($pesan != ""): ?>
        <p class="page-error"><?php echo $pesan; ?></p>
<?php endif; ?>

        <div class="table-container">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Product Name</th>
                    <th>Brand</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th class="actions">Actions</th>
                </tr>
<?php while($p = mysqli_fetch_assoc($products)): ?>
                <tr>
                    <td><?php echo $p['productID']; ?></td>
                    <td><img src="<?php echo htmlspecialchars($p['productImage']); ?>" alt="<?php echo htmlspecialchars($p['productName']); ?>" class="product-img"></td>
                    <td class="product-name"><?php echo htmlspecialchars($p['productName']); ?></td>
                    <td><?php echo htmlspecialchars(strtoupper($p['brandName'])); ?></td>
                    <td class="price"><?php echo rupiah($p['productPrice']); ?></td>
                    <td><?php echo $p['productStock']; ?></td>
                    <td class="actions">
                        <button class="edit-btn" onclick="window.location.href='product-form.php?id=<?php echo $p['productID']; ?>'">EDIT</button>
                        <form action="manage-products.php" method="POST" class="delete-form" onsubmit="return confirm('Yakin mau hapus product ini?')">
                            <input type="hidden" name="productID" value="<?php echo $p['productID']; ?>">
                            <button type="submit" class="delete-btn" name="deleteProduct">DELETE</button>
                        </form>
                    </td>
                </tr>
<?php endwhile; ?>
            </table>
        </div>
    </section>

    <footer>
        <p>
            &copy; 2026 L&amp;W Luxury &amp; Woods. All Rights Reserved.
        </p>
    </footer>

</body>

</html>
