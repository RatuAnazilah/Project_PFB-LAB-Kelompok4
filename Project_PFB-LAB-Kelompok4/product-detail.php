<?php
    include 'utils/db.php';
    include 'header.php';
    $halaman = "catalog";

    $id = isset($_GET['id']) ? $_GET['id'] : 0;

    $stmt = mysqli_prepare($conn, "SELECT p.*, b.brandName FROM products p JOIN brands b ON p.brandID = b.brandID WHERE p.productID = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $product = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if(!$product){
        header("Location: product-catalog.php");
        exit;
    }

    $error = "";
    $success = "";
    $quantity = 1;

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        if(!isset($_SESSION['user_id'])){
            header("Location: login.php");
            exit;
        }

        $quantity = trim($_POST['quantity']);
        $userID = $_SESSION['user_id'];

        $stmt = mysqli_prepare($conn, "SELECT quantity FROM carts WHERE userID = ? AND productID = ?");
        mysqli_stmt_bind_param($stmt, "ii", $userID, $id);
        mysqli_stmt_execute($stmt);
        $cart = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        $diCart = $cart ? $cart['quantity'] : 0;

        if($_SESSION['role'] != 'Member'){
            $error = "Only member can add product to cart.";
        } else if($quantity == ""){
            $error = "Quantity must be filled.";
        } else if(!ctype_digit($quantity) || $quantity < 1){
            $error = "Quantity minimum is 1.";
        } else if($quantity > $product['productStock']){
            $error = "Quantity cannot exceed available stock.";
        } else if($quantity + $diCart > $product['productStock']){
            $error = "You already have " . $diCart . " in cart, quantity cannot exceed available stock.";
        } else {
            if($cart){
                $stmt = mysqli_prepare($conn, "UPDATE carts SET quantity = quantity + ? WHERE userID = ? AND productID = ?");
            } else {
                $stmt = mysqli_prepare($conn, "INSERT INTO carts (quantity, userID, productID) VALUES (?, ?, ?)");
            }
            mysqli_stmt_bind_param($stmt, "iii", $quantity, $userID, $id);
            mysqli_stmt_execute($stmt);

            $success = "Product added to cart.";
            $quantity = 1;
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>L&amp;W | Product Detail</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/product-detail.css">
</head>
<body>
<?php include 'navbar.php'; ?>

    <main>
        <section class="product-detail">
            <div class="product-photo">
                <img src="<?php echo htmlspecialchars($product['productImage']); ?>" alt="<?php echo htmlspecialchars($product['productName']); ?>">
            </div>

            <div class="product-information">
                <p class="product-brand"><?php echo htmlspecialchars(strtoupper($product['brandName'])); ?></p>
                <h1><?php echo htmlspecialchars($product['productName']); ?></h1>
                <p class="product-price"><?php echo rupiah($product['productPrice']); ?></p>
                <p class="description"><?php echo htmlspecialchars($product['productDescription'] ?? ""); ?></p>
                <p class="stock-status">Stock Available: <strong><?php echo $product['productStock']; ?></strong></p>

                <form class="cart-form" action="product-detail.php?id=<?php echo $product['productID']; ?>" method="post">
                    <label for="quantity">Quantity</label>
                    <div class="cart-controls">
                        <input id="quantity" name="quantity" type="number" value="<?php echo htmlspecialchars($quantity); ?>" min="1" max="<?php echo $product['productStock']; ?>">
<?php if($product['productStock'] > 0): ?>
                        <button type="submit">ADD TO CART</button>
<?php else: ?>
                        <button type="submit" disabled>OUT OF STOCK</button>
<?php endif; ?>
                    </div>
<?php if($error != ""): ?>
                    <span class="error-msg"><?php echo $error; ?></span>
<?php endif; ?>
<?php if($success != ""): ?>
                    <span class="success-msg"><?php echo $success; ?> <a href="cart.php">View cart</a></span>
<?php endif; ?>
                </form>
            </div>
        </section>
    </main>

    <footer>
        <p>
            &copy; 2026 L&amp;W Luxury &amp; Woods. All Rights Reserved.
        </p>
    </footer>
</body>
</html>
