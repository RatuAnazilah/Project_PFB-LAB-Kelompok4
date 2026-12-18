<?php
    include 'utils/db.php';
    include 'header.php';
    harusAdmin();
    $halaman = "transactions";

    $transactions = mysqli_query($conn, "SELECT t.*, u.userName, u.userEmail FROM transactions t JOIN users u ON t.userID = u.userID ORDER BY t.transactionID DESC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>L&amp;W | Transactions</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
<?php include 'navbar.php'; ?>

    <section id="transaction-section">

        <div class="page-header">
            <h2>All Transactions</h2>
        </div>

<?php if(mysqli_num_rows($transactions) == 0): ?>
        <p class="empty-text">No transactions yet.</p>
<?php endif; ?>

        <div id="transaction-container">
<?php while($t = mysqli_fetch_assoc($transactions)):
    $stmt = mysqli_prepare($conn, "SELECT d.*, p.productName, p.productImage, b.brandName
    FROM transactiondetails d
    JOIN products p ON d.productID = p.productID
    JOIN brands b ON p.brandID = b.brandID
    WHERE d.transactionID = ?");
    mysqli_stmt_bind_param($stmt, "i", $t['transactionID']);
    mysqli_stmt_execute($stmt);
    $details = mysqli_stmt_get_result($stmt);
?>

            <div class="transaction-card">
                <div class="trx-header">
                    <div>
                        <span class="trx-label">Transaction Date</span>
                        <p class="trx-value"><?php echo date("d F Y", strtotime($t['transactionDate'])); ?></p>
                    </div>
                    <div>
                        <span class="trx-label">Customer</span>
                        <p class="trx-value"><?php echo htmlspecialchars($t['userName']); ?></p>
                        <span class="trx-email"><?php echo htmlspecialchars($t['userEmail']); ?></span>
                    </div>
                    <div>
                        <span class="trx-label">Total Amount</span>
                        <p class="trx-value trx-total"><?php echo rupiah($t['totalAmount']); ?></p>
                    </div>
                    <div class="trx-id">
                        <span class="trx-label">Trx ID</span>
                        <p class="trx-value">#<?php echo $t['transactionID']; ?></p>
                    </div>
                </div>
                <div class="trx-address">
                    <h4>Delivery Address:</h4>
                    <p><?php echo htmlspecialchars($t['shippingAddress']); ?></p>
                </div>
<?php while($d = mysqli_fetch_assoc($details)): ?>
                <div class="trx-item">
                    <img src="<?php echo htmlspecialchars($d['productImage']); ?>" alt="<?php echo htmlspecialchars($d['productName']); ?>">
                    <div class="trx-item-info">
                        <p class="trx-item-brand"><?php echo htmlspecialchars(strtoupper($d['brandName'])); ?></p>
                        <p class="trx-item-name"><?php echo htmlspecialchars($d['productName']); ?></p>
                    </div>
                    <p class="trx-item-qty">x<?php echo $d['quantity']; ?></p>
                    <p class="trx-item-price"><?php echo rupiah($d['subtotalPrice']); ?></p>
                </div>
<?php endwhile; ?>
            </div>
<?php endwhile; ?>
        </div>
    </section>

    <footer>
        <p>
            &copy; 2026 L&amp;W Luxury &amp; Woods. All Rights Reserved.
        </p>
    </footer>

</body>

</html>
