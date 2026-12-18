<?php
    include 'utils/db.php';
    include 'header.php';
    harusMember();
    $halaman = "cart";

    $userID = $_SESSION['user_id'];
    $error = "";

    if(isset($_GET['hapus'])){
        $stmt = mysqli_prepare($conn, "DELETE FROM carts WHERE userID = ? AND productID = ?");
        mysqli_stmt_bind_param($stmt, "ii", $userID, $_GET['hapus']);
        mysqli_stmt_execute($stmt);
        header("Location: cart.php");
        exit;
    }

    if(isset($_POST['ubahQty'])){
        $productID = $_POST['productID'];
        $quantity = trim($_POST['quantity']);

        $stmt = mysqli_prepare($conn, "SELECT productName, productStock FROM products WHERE productID = ?");
        mysqli_stmt_bind_param($stmt, "i", $productID);
        mysqli_stmt_execute($stmt);
        $product = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if(!$product){
            $error = "Product not found.";
        } else if($quantity == ""){
            $error = "Quantity must be filled.";
        } else if(!ctype_digit($quantity) || $quantity < 1){
            $error = "Quantity minimum is 1.";
        } else if($quantity > $product['productStock']){
            $error = "Quantity for " . $product['productName'] . " cannot exceed stock (" . $product['productStock'] . ").";
        } else {
            $stmt = mysqli_prepare($conn, "UPDATE carts SET quantity = ? WHERE userID = ? AND productID = ?");
            mysqli_stmt_bind_param($stmt, "iii", $quantity, $userID, $productID);
            mysqli_stmt_execute($stmt);
            header("Location: cart.php");
            exit;
        }
    }

    if(isset($_GET['error'])){
        $error = "Please select at least one product.";
    }

    $stmt = mysqli_prepare($conn, "SELECT c.productID, c.quantity, p.productName, p.productPrice, p.productStock, p.productImage, b.brandName
        FROM carts c
        JOIN products p ON c.productID = p.productID
        JOIN brands b ON p.brandID = b.brandID
        WHERE c.userID = ?");
    mysqli_stmt_bind_param($stmt, "i", $userID);
    mysqli_stmt_execute($stmt);
    $items = mysqli_stmt_get_result($stmt);
    $total = 0;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>L&amp;W | Shopping Cart</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/cart.css">
</head>

<body>
<?php include 'navbar.php'; ?>

    <section id="cart-section">

        <div class="page-header">
            <h2>Shopping Cart</h2>
        </div>

<?php if(mysqli_num_rows($items) == 0): ?>
        <div class="empty-box" id="cart-kosong">
            <p>Your cart is empty.</p>
            <a href="product-catalog.php" class="btn-primary">CONTINUE SHOPPING</a>
        </div>
<?php else: ?>
        <form action="checkout.php" method="POST" class="cart-layout" id="cart-isi">
            <input type="hidden" name="dariCart" value="1">

            <table class="cart-table">
                <tr>
                    <th><input type="checkbox" id="cek-semua" checked onclick="pilihSemua()"></th>
                    <th colspan="2">Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th class="col-right">Subtotal</th>
                </tr>
<?php while($item = mysqli_fetch_assoc($items)):
    $subtotal = $item['productPrice'] * $item['quantity'];
    $total += $subtotal;
?>
                <tr class="cart-row">
                    <td>
                        <input type="checkbox" class="cek" name="pilih[]" value="<?php echo $item['productID']; ?>" data-subtotal="<?php echo $subtotal; ?>" checked onclick="aturCekSemua(); hitungTotal()">
                    </td>
                    <td><img class="cart-product-image" src="<?php echo htmlspecialchars($item['productImage']); ?>" alt="<?php echo htmlspecialchars($item['productName']); ?>"></td>
                    <td>
                        <p class="item-brand"><?php echo htmlspecialchars(strtoupper($item['brandName'])); ?></p>
                        <p class="item-name"><?php echo htmlspecialchars($item['productName']); ?></p>
                        <a href="cart.php?hapus=<?php echo $item['productID']; ?>" class="remove" onclick="return confirm('Yakin mau hapus product ini dari cart?')">Remove</a>
                    </td>
                    <td class="price"><?php echo rupiah($item['productPrice']); ?></td>
                    <td><input type="number" class="qty" value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $item['productStock']; ?>" onchange="ubahQty(<?php echo $item['productID']; ?>, this)"></td>
                    <td class="price col-right"><?php echo rupiah($subtotal); ?></td>
                </tr>
<?php endwhile; ?>
            </table>

            <div class="order-summary">
                <h2>Order Summary</h2>
                <p>Selected Total</p>
                <p class="summary-total" id="total-pilih"><?php echo rupiah($total); ?></p>
                <span class="error-msg" id="cart-error"><?php echo $error; ?></span>
                <button type="submit" class="btn-primary" onclick="return cekPilihan()">PROCEED TO CHECKOUT</button>
            </div>
        </form>

        <form action="cart.php" method="POST" id="form-qty">
            <input type="hidden" name="productID" id="qty-product">
            <input type="hidden" name="quantity" id="qty-jumlah">
            <input type="hidden" name="ubahQty" value="1">
        </form>
<?php endif; ?>
    </section>

    <footer>
        <p>
            &copy; 2026 L&amp;W Luxury &amp; Woods. All Rights Reserved.
        </p>
    </footer>
    <script src="assets/js/cart.js"></script>

</body>

</html>
