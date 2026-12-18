<?php
    include 'utils/db.php';
    include 'header.php';

    if(isset($_SESSION['user_id'])){
        header("Location: " . ($_SESSION['role'] == 'Admin' ? "dashboard.php" : "home.php"));
        exit;
    }

    $errorEmail = "";
    $errorPassword = "";
    $popup = "";
    $email = "";

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        if($email == ""){
            $errorEmail = "Email must be filled.";
        }
        if($password == ""){
            $errorPassword = "Password must be filled.";
        }

        if($errorEmail == "" && $errorPassword == ""){
            $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE userEmail = ?");
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

            if($user && password_verify($password, $user['userPassword'])){
                $_SESSION['user_id'] = $user['userID'];
                $_SESSION['username'] = $user['userName'];
                $_SESSION['role'] = $user['userRole'];

                if(isset($_POST['remember'])){
                    setcookie("remember_user_id", $user['userID'], time() + 24 * 60 * 60 * 30, "/");
                    setcookie("remember_username", $user['userName'], time() + 24 * 60 * 60 * 30, "/");
                }

                if($user['userRole'] == 'Admin'){
                    header("Location: dashboard.php");
                } else {
                    header("Location: home.php");
                }
                exit;
            } else {
                $popup = "Invalid credentials.";
            }
        }
    }

    $halaman = "login";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>L&amp;W Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<?php if($popup != ""): ?>
    <div class="toast" id="toast"><?php echo $popup; ?></div>
<?php endif; ?>

    <section id="form-section">
        <form action="login.php" method="post" class="login-form">
            <h2>Login</h2>

<?php if(isset($_GET['registered'])): ?>
            <span class="success-msg">Register success, please login.</span>
<?php endif; ?>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="text" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
                <span class="error-msg"><?php echo $errorEmail; ?></span>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password">
                <span class="error-msg"><?php echo $errorPassword; ?></span>
            </div>

            <div class="checkbox-group">
                <input type="checkbox" id="remember" name="remember" value="yes">
                <label for="remember">Remember me</label>
            </div>

            <button type="submit" class="btn-primary">LOGIN</button>
            <p class="form-link">Don't have an account? <a href="register.php">Register here</a></p>
        </form>
    </section>

    <footer>
        <p>
            &copy; 2026 L&amp;W Luxury &amp; Woods. All Rights Reserved.
        </p>
    </footer>
    <script>
        const toast = document.getElementById("toast");
        if(toast){
            setTimeout(function(){
                toast.style.display = "none";
            }, 3000);
        }
    </script>
</body>
</html>
