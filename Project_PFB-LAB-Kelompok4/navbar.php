<?php
    if(!isset($halaman)){
        $halaman = "";
    }
    $role = "Guest";
    if(isset($_SESSION['role'])){
        $role = $_SESSION['role'];
    }
?>
    <nav>
        <a href="<?php echo $role == 'Admin' ? 'dashboard.php' : 'home.php'; ?>" id="logo">L&amp;W</a>
        <div id="nav-links">
<?php if($role == 'Admin'): ?>
            <a href="dashboard.php" <?php echo $halaman == 'dashboard' ? 'class="active"' : ''; ?>>DASHBOARD</a>
            <a href="manage-products.php" <?php echo $halaman == 'products' ? 'class="active"' : ''; ?>>PRODUCTS</a>
            <a href="manage-brands.php" <?php echo $halaman == 'brands' ? 'class="active"' : ''; ?>>BRANDS</a>
            <a href="transactions.php" <?php echo $halaman == 'transactions' ? 'class="active"' : ''; ?>>TRANSACTIONS</a>
<?php else: ?>
            <a href="home.php" <?php echo $halaman == 'home' ? 'class="active"' : ''; ?>>HOME</a>
            <a href="product-catalog.php" <?php echo $halaman == 'catalog' ? 'class="active"' : ''; ?>>CATALOG</a>
<?php if($role == 'Member'): ?>
            <a href="history.php" <?php echo $halaman == 'history' ? 'class="active"' : ''; ?>>HISTORY</a>
<?php endif; ?>
<?php endif; ?>
        </div>
        <div id="nav-right">
<?php if($role == 'Guest'): ?>
            <a href="login.php" class="nav-link <?php echo $halaman == 'login' ? 'active' : ''; ?>">LOGIN</a>
            <a href="register.php" class="nav-register">REGISTER</a>
<?php else: ?>
            <p>Hi, <span><?php echo htmlspecialchars($_SESSION['username']); ?></span></p>
<?php if($role == 'Member'): ?>
            <a href="cart.php" class="nav-link nav-cart <?php echo $halaman == 'cart' ? 'active' : ''; ?>">&#128722;</a>
<?php endif; ?>
            <a href="logout.php" id="logout">LOGOUT</a>
<?php endif; ?>
        </div>
    </nav>
