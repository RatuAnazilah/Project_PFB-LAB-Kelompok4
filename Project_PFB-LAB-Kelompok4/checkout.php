<?php
    include 'utils/db.php';
    include 'header.php';
    harusMember();

    $userID = $_SESSION['user_id'];
    $error = "";
    $alamat = "";

    if(isset($_POST['dariCart'])){
        $_SESSION['checkout'] = isset($_POST['pilih']) ? $_POST['pilih'] : [];
    }

    $stmt = mysqli_prepare($conn, "SELECT c.productID, c.quantity, p.productName, p.productPrice, p.productStock, b.brandName
        FROM carts c
        JOIN products p ON c.productID = p.productID
        JOIN brands b ON p.brandID = b.brandID
        WHERE c.userID = ?");
    mysqli_stmt_bind_param($stmt, "i", $userID);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);

    $items = [];
    $total = 0;
    while($row = mysqli_fetch_assoc($hasil)){
        if(isset($_SESSION['checkout']) && !in_array($row['productID'], $_SESSION['checkout'])){
            continue;
        }
        $row['subtotal'] = $row['productPrice'] * $row['quantity'];
        $total += $row['subtotal'];
        $items[] = $row;
    }

    if(count($items) == 0){
        unset($_SESSION['checkout']);
        header("Location: cart.php?error=1");
        exit;
    }

    if(isset($_POST['alamat'])){
        $alamat = trim($_POST['alamat']);

        if($alamat == ""){
            $error = "Shipping address must be filled.";
        } else if(strlen($alamat) < 15){
            $error = "Shipping address minimum 15 characters.";
        } else {
            foreach($items as $item){
                if($item['quantity'] > $item['productStock']){
                    $error = "Stock for " . $item['productName'] . " is not enough.";
                }
            }
        }

        if($error == ""){
            $tanggal = date("Y-m-d");
            $stmt = mysqli_prepare($conn, "INSERT INTO transactions (userID, transactionDate, totalAmount, shippingAddress) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "isis", $userID, $tanggal, $total, $alamat);
            mysqli_stmt_execute($stmt);
            $transactionID = mysqli_insert_id($conn);

            foreach($items as $item){
                $stmt = mysqli_prepare($conn, "INSERT INTO transactiondetails (transactionID, productID, quantity, subtotalPrice) VALUES (?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "iiii", $transactionID, $item['productID'], $item['quantity'], $item['subtotal']);
                mysqli_stmt_execute($stmt);

                $stmt = mysqli_prepare($conn, "UPDATE products SET productStock = productStock - ? WHERE productID = ?");
                mysqli_stmt_bind_param($stmt, "ii", $item['quantity'], $item['productID']);
                mysqli_stmt_execute($stmt);

                $stmt = mysqli_prepare($conn, "DELETE FROM carts WHERE userID = ? AND productID = ?");
                mysqli_stmt_bind_param($stmt, "ii", $userID, $item['productID']);
                mysqli_stmt_execute($stmt);
            }

            unset($_SESSION['checkout']);
            header("Location: history.php");
            exit;
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>L&amp;W | Checkout</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/checkout.css">
</head>
<body>
<?php include 'navbar.php'; ?>

    <section id="checkout-section">

        <div class="page-header">
            <h2>Checkout</h2>
        </div>

        <div class="checkout-layout">
            <section class="shipping-box">
                <h2>Shipping Details</h2>
                <form id="checkout-form" action="checkout.php" method="post">
                    <div class="form-group">
                        <label for="alamat">Full Mailing Address</label>
                        <textarea id="alamat" name="alamat" placeholder="Enter your full shipping address..."><?php echo htmlspecialchars($alamat); ?></textarea>
                        <span class="error-msg" id="error-message"><?php echo htmlspecialchars($error); ?></span>
                    </div>
                    <button type="submit" class="btn-primary">PLACE ORDER</button>
                </form>
            </section>

            <aside class="order-summary">
                <h2>Order Summary</h2>

<?php foreach($items as $item): ?>
                <div class="order-item">
                    <div>
                        <p class="item-brand"><?php echo htmlspecialchars(strtoupper($item['brandName'])); ?></p>
                        <p class="item-name"><?php echo htmlspecialchars($item['productName']); ?></p>
                        <p class="item-qty">x<?php echo $item['quantity']; ?></p>
                    </div>
                    <p class="item-price"><?php echo rupiah($item['subtotal']); ?></p>
                </div>
<?php endforeach; ?>

                <p class="grand-label">Grand Total</p>
                <p class="summary-total"><?php echo rupiah($total); ?></p>
                <a href="cart.php" class="back-link">&larr; BACK TO CART</a>
            </aside>
        </div>
    </section>

    <footer>
        <p>
            &copy; 2026 L&amp;W Luxury &amp; Woods. All Rights Reserved.
        </p>
    </footer>
</body>
</html>
