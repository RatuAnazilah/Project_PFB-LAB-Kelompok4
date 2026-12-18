<?php
    include 'utils/db.php';
    include 'header.php';
    harusAdmin();
    $halaman = "brands";

    $pesan = "";
    $popup = "";
    $errorName = "";
    $errorOrigin = "";
    $brandID = "";
    $brandName = "";
    $brandOrigin = "";

    if($_SERVER['REQUEST_METHOD'] === 'POST'){

        if(isset($_POST['deleteBrand'])){
            $brandID = $_POST['brandID'];

            $stmt = mysqli_prepare($conn, "SELECT COUNT(*) FROM products WHERE brandID = ?");
            mysqli_stmt_bind_param($stmt, "i", $brandID);
            mysqli_stmt_execute($stmt);
            $dipakai = mysqli_fetch_row(mysqli_stmt_get_result($stmt))[0];

            if($dipakai > 0){
                $pesan = "Brand cannot be deleted because it is still used by " . $dipakai . " product(s).";
            } else {
                $stmt = mysqli_prepare($conn, "DELETE FROM brands WHERE brandID = ?");
                mysqli_stmt_bind_param($stmt, "i", $brandID);
                mysqli_stmt_execute($stmt);
                header("Location: manage-brands.php");
                exit;
            }
        }

        if(isset($_POST['addBrand']) || isset($_POST['editBrand'])){
            $brandName = trim($_POST['brandName']);
            $brandOrigin = trim($_POST['brandOrigin']);

            if($brandName == ""){
                $errorName = "Brand name must be filled.";
            } else if(strlen($brandName) > 30){
                $errorName = "Brand name maximum 30 characters.";
            }

            if($brandOrigin == ""){
                $errorOrigin = "Brand origin must be filled.";
            } else if(strlen($brandOrigin) > 100){
                $errorOrigin = "Brand origin maximum 100 characters.";
            }

            if($errorName == "" && $errorOrigin == ""){
                if(isset($_POST['addBrand'])){
                    $stmt = mysqli_prepare($conn, "INSERT INTO brands (brandName, brandOrigin) VALUES (?, ?)");
                    mysqli_stmt_bind_param($stmt, "ss", $brandName, $brandOrigin);
                } else {
                    $brandID = $_POST['brandID'];
                    $stmt = mysqli_prepare($conn, "UPDATE brands SET brandName = ?, brandOrigin = ? WHERE brandID = ?");
                    mysqli_stmt_bind_param($stmt, "ssi", $brandName, $brandOrigin, $brandID);
                }
                mysqli_stmt_execute($stmt);
                header("Location: manage-brands.php");
                exit;
            }

            if(isset($_POST['addBrand'])){
                $popup = "add";
            } else {
                $popup = "edit";
                $brandID = $_POST['brandID'];
            }
        }
    }

    $brands = mysqli_query($conn, "SELECT * FROM brands ORDER BY brandID");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>L&amp;W | Manage Brands</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
<?php include 'navbar.php'; ?>

    <section id="brand-section">

        <div class="page-header">
            <h2>Manage Brands</h2>
            <button class="btn-primary" id="add-brand-btn">ADD BRAND</button>
        </div>

<?php if($pesan != ""): ?>
        <p class="page-error"><?php echo $pesan; ?></p>
<?php endif; ?>

        <div class="table-container">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Brand Name</th>
                    <th>Origin</th>
                    <th class="actions">Actions</th>
                </tr>
<?php while($b = mysqli_fetch_assoc($brands)): ?>
                <tr>
                    <td><?php echo $b['brandID']; ?></td>
                    <td class="brand-name"><?php echo htmlspecialchars(strtoupper($b['brandName'])); ?></td>
                    <td><?php echo htmlspecialchars($b['brandOrigin']); ?></td>
                    <td class="actions">
                        <button class="edit-btn" data-id="<?php echo $b['brandID']; ?>" data-name="<?php echo htmlspecialchars($b['brandName']); ?>" data-origin="<?php echo htmlspecialchars($b['brandOrigin']); ?>">EDIT</button>
                        <form action="manage-brands.php" method="POST" class="delete-form" onsubmit="return confirm('Yakin mau hapus brand ini?')">
                            <input type="hidden" name="brandID" value="<?php echo $b['brandID']; ?>">
                            <button type="submit" class="delete-btn" name="deleteBrand">DELETE</button>
                        </form>
                    </td>
                </tr>
<?php endwhile; ?>
            </table>
        </div>
    </section>

    <div class="popup" id="add-brand-popup" <?php echo $popup == 'add' ? 'style="display: flex;"' : ''; ?>>
        <div class="popup-content">
            <h3>Add Brand</h3>
            <form action="manage-brands.php" method="POST">
                <div class="form-group">
                    <label for="add-brand-name">Brand Name</label>
                    <input type="text" id="add-brand-name" name="brandName" value="<?php echo $popup == 'add' ? htmlspecialchars($brandName) : ''; ?>">
                    <span class="error-msg" id="add-brand-name-error"><?php echo $popup == 'add' ? $errorName : ''; ?></span>
                </div>
                <div class="form-group">
                    <label for="add-brand-origin">Origin</label>
                    <input type="text" id="add-brand-origin" name="brandOrigin" value="<?php echo $popup == 'add' ? htmlspecialchars($brandOrigin) : ''; ?>">
                    <span class="error-msg" id="add-brand-origin-error"><?php echo $popup == 'add' ? $errorOrigin : ''; ?></span>
                </div>
                <div class="popup-buttons">
                    <button type="button" class="btn-outline" id="cancel-add-btn">CANCEL</button>
                    <button type="submit" class="btn-primary" name="addBrand">SAVE CHANGES</button>
                </div>
            </form>
        </div>
    </div>

    <div class="popup" id="edit-brand-popup" <?php echo $popup == 'edit' ? 'style="display: flex;"' : ''; ?>>
        <div class="popup-content">
            <h3>Edit Brand</h3>
            <form action="manage-brands.php" method="POST">
                <input type="hidden" id="edit-brand-id" name="brandID" value="<?php echo $popup == 'edit' ? htmlspecialchars($brandID) : ''; ?>">
                <div class="form-group">
                    <label for="edit-brand-name">Brand Name</label>
                    <input type="text" id="edit-brand-name" name="brandName" value="<?php echo $popup == 'edit' ? htmlspecialchars($brandName) : ''; ?>">
                    <span class="error-msg" id="edit-brand-name-error"><?php echo $popup == 'edit' ? $errorName : ''; ?></span>
                </div>
                <div class="form-group">
                    <label for="edit-brand-origin">Origin</label>
                    <input type="text" id="edit-brand-origin" name="brandOrigin" value="<?php echo $popup == 'edit' ? htmlspecialchars($brandOrigin) : ''; ?>">
                    <span class="error-msg" id="edit-brand-origin-error"><?php echo $popup == 'edit' ? $errorOrigin : ''; ?></span>
                </div>
                <div class="popup-buttons">
                    <button type="button" class="btn-outline" id="cancel-edit-btn">CANCEL</button>
                    <button type="submit" class="btn-primary" name="editBrand">SAVE CHANGES</button>
                </div>
            </form>
        </div>
    </div>

    <footer>
        <p>
            &copy; 2026 L&amp;W Luxury &amp; Woods. All Rights Reserved.
        </p>
    </footer>
    <script src="assets/js/script.js"></script>

</body>

</html>
