<?php
    include 'utils/db.php';
    include 'header.php';
    harusAdmin();
    $halaman = "products";

    $id = isset($_GET['id']) ? $_GET['id'] : "";
    $edit = false;

    $brandID = "";
    $productName = "";
    $productDescription = "";
    $productPrice = "";
    $productStock = "";
    $productImage = "";

    if($id != ""){
        $stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE productID = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $product = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if(!$product){
            header("Location: manage-products.php");
            exit;
        }

        $edit = true;
        $brandID = $product['brandID'];
        $productName = $product['productName'];
        $productDescription = $product['productDescription'];
        $productPrice = $product['productPrice'];
        $productStock = $product['productStock'];
        $productImage = $product['productImage'];
    }

    $errorBrand = "";
    $errorName = "";
    $errorDescription = "";
    $errorPrice = "";
    $errorStock = "";
    $errorImage = "";

    if(isset($_POST['saveProduct'])){
        $brandID = $_POST['brandID'];
        $productName = trim($_POST['productName']);
        $productDescription = trim($_POST['productDescription']);
        $productPrice = trim($_POST['productPrice']);
        $productStock = trim($_POST['productStock']);

        $stmt = mysqli_prepare($conn, "SELECT brandID FROM brands WHERE brandID = ?");
        mysqli_stmt_bind_param($stmt, "i", $brandID);
        mysqli_stmt_execute($stmt);
        $brand = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        if(!$brand){
            $errorBrand = "Brand must be chosen from the list.";
        }

        if($productName == ""){
            $errorName = "Product name must be filled.";
        } else if(strlen($productName) < 3){
            $errorName = "Product name minimum 3 characters.";
        } else if(strlen($productName) > 100){
            $errorName = "Product name maximum 100 characters.";
        }

        if(strlen($productDescription) > 255){
            $errorDescription = "Description maximum 255 characters.";
        }

        if($productPrice == ""){
            $errorPrice = "Price must be filled.";
        } else if(!is_numeric($productPrice) || $productPrice <= 0){
            $errorPrice = "Price must be numeric and more than 0.";
        }

        if($productStock == ""){
            $errorStock = "Stock must be filled.";
        } else if(!is_numeric($productStock) || $productStock < 0){
            $errorStock = "Stock must be numeric and cannot be less than 0.";
        }

        $adaGambar = isset($_FILES['productImage']) && $_FILES['productImage']['name'] != "";
        $ext = "";
        if($adaGambar){
            $ext = strtolower(pathinfo($_FILES['productImage']['name'], PATHINFO_EXTENSION));
            if($_FILES['productImage']['error'] != 0){
                $errorImage = "Image failed to upload.";
            } else if(!in_array($ext, ["jpg", "jpeg", "png"]) || !getimagesize($_FILES['productImage']['tmp_name'])){
                $errorImage = "Image must be .jpg or .png format.";
            }
        } else if(!$edit){
            $errorImage = "Image must be chosen.";
        }

        if($errorBrand == "" && $errorName == "" && $errorDescription == "" && $errorPrice == "" && $errorStock == "" && $errorImage == ""){
            if($adaGambar){
                $productImage = "assets/images/product/product-" . time() . "." . $ext;
                if(!move_uploaded_file($_FILES['productImage']['tmp_name'], $productImage)){
                    $errorImage = "Image failed to save.";
                }
            }
        }

        if($errorBrand == "" && $errorName == "" && $errorDescription == "" && $errorPrice == "" && $errorStock == "" && $errorImage == ""){
            $desc = $productDescription == "" ? null : $productDescription;
            $price = (int) $productPrice;
            $stock = (int) $productStock;

            if($edit){
                $stmt = mysqli_prepare($conn, "UPDATE products SET brandID = ?, productName = ?, productDescription = ?, productPrice = ?, productStock = ?, productImage = ? WHERE productID = ?");
                mysqli_stmt_bind_param($stmt, "issiisi", $brandID, $productName, $desc, $price, $stock, $productImage, $id);
            } else {
                $stmt = mysqli_prepare($conn, "INSERT INTO products (brandID, productName, productDescription, productPrice, productStock, productImage) VALUES (?, ?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "issiis", $brandID, $productName, $desc, $price, $stock, $productImage);
            }
            mysqli_stmt_execute($stmt);

            header("Location: manage-products.php");
            exit;
        }
    }

    $brands = mysqli_query($conn, "SELECT * FROM brands ORDER BY brandName");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>L&amp;W | <?php echo $edit ? "Edit" : "Add"; ?> Product</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
<?php include 'navbar.php'; ?>

    <section id="form-section">

        <form action="product-form.php<?php echo $edit ? '?id=' . $product['productID'] : ''; ?>" method="POST" enctype="multipart/form-data" id="product-form">

            <h2><?php echo $edit ? "Edit" : "Add"; ?> Product</h2>

            <div class="form-group">
                <label for="brand">Brand</label>
                <select id="brand" name="brandID">
                    <option value="">Select Brand</option>
<?php while($b = mysqli_fetch_assoc($brands)): ?>
                    <option value="<?php echo $b['brandID']; ?>" <?php echo $brandID == $b['brandID'] ? 'selected' : ''; ?>><?php echo htmlspecialchars(strtoupper($b['brandName'])); ?></option>
<?php endwhile; ?>
                </select>
                <span class="error-msg" id="brand-error"><?php echo $errorBrand; ?></span>
            </div>
            <div class="form-group">
                <label for="product-name">Product Name</label>
                <input type="text" id="product-name" name="productName" value="<?php echo htmlspecialchars($productName); ?>">
                <span class="error-msg" id="product-name-error"><?php echo $errorName; ?></span>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="productDescription"><?php echo htmlspecialchars($productDescription ?? ""); ?></textarea>
                <span class="error-msg"><?php echo $errorDescription; ?></span>
            </div>
            <div class="form-group">
                <label for="price">Price (Rp)</label>
                <input type="number" id="price" name="productPrice" value="<?php echo htmlspecialchars($productPrice); ?>">
                <span class="error-msg" id="price-error"><?php echo $errorPrice; ?></span>
            </div>
            <div class="form-group">
                <label for="stock">Stock</label>
                <input type="number" id="stock" name="productStock" value="<?php echo htmlspecialchars($productStock); ?>">
                <span class="error-msg" id="stock-error"><?php echo $errorStock; ?></span>
            </div>
            <div class="form-group">
                <label for="image">Product Image</label>
<?php if($edit): ?>
                <img src="<?php echo htmlspecialchars($product['productImage']); ?>" alt="<?php echo htmlspecialchars($product['productName']); ?>" class="current-img">
<?php endif; ?>
                <input type="file" id="image" name="productImage" accept=".jpg,.jpeg,.png">
                <span class="hint">Accepted formats: .jpg, .jpeg, .png</span>
                <span class="error-msg" id="image-error"><?php echo $errorImage; ?></span>
            </div>

            <div id="form-buttons">
                <button type="button" class="btn-outline" onclick="window.location.href='manage-products.php'">CANCEL</button>
                <button type="submit" class="btn-primary" name="saveProduct">SAVE PRODUCT</button>
            </div>
        </form>
    </section>

    <footer>
        <p>
            &copy; 2026 L&amp;W Luxury &amp; Woods. All Rights Reserved.
        </p>
    </footer>

</body>

</html>
