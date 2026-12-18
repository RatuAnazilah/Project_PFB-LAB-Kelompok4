<?php
    include 'utils/db.php';
    include 'header.php';

    if(isset($_SESSION['user_id'])){
        header("Location: home.php");
        exit;
    }

    $errorUsername = "";
    $errorEmail = "";
    $errorPassword = "";
    $errorConfirm = "";
    $username = "";
    $email = "";

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $confirm = $_POST['confirm-password'];

        if($username == ""){
            $errorUsername = "Username must be filled.";
        } else if(strlen($username) < 5 || strlen($username) > 20){
            $errorUsername = "Username must be between 5 and 20 characters.";
        } else {
            $stmt = mysqli_prepare($conn, "SELECT userID FROM users WHERE userName = ?");
            mysqli_stmt_bind_param($stmt, "s", $username);
            mysqli_stmt_execute($stmt);
            $ada = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
            if($ada){
                $errorUsername = "Username is already taken.";
            }
        }

        if($email == ""){
            $errorEmail = "Email must be filled.";
        } else if(substr($email, -10) != "@gmail.com" || strlen($email) <= 10){
            $errorEmail = "Email must be a @gmail.com domain.";
        } else {
            $stmt = mysqli_prepare($conn, "SELECT userID FROM users WHERE userEmail = ?");
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            $ada = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
            if($ada){
                $errorEmail = "Email is already registered.";
            }
        }

        if($password == ""){
            $errorPassword = "Password must be filled.";
        } else if(strlen($password) < 8){
            $errorPassword = "Password must be at least 8 characters long.";
        }

        if($confirm != $password){
            $errorConfirm = "Confirm password must match with password.";
        }

        if($errorUsername == "" && $errorEmail == "" && $errorPassword == "" && $errorConfirm == ""){
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, "INSERT INTO users (userName, userEmail, userPassword, userRole) VALUES (?, ?, ?, 'Member')");
            mysqli_stmt_bind_param($stmt, "sss", $username, $email, $hash);
            mysqli_stmt_execute($stmt);

            header("Location: login.php?registered=1");
            exit;
        }
    }

    $halaman = "register";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>L&amp;W Register</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/register.css">
</head>
<body>
<?php include 'navbar.php'; ?>

    <section id="form-section">
        <form action="register.php" method="post" class="register-form">
            <h2>Register</h2>

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>">
                <span class="error-msg"><?php echo $errorUsername; ?></span>
            </div>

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

            <div class="form-group">
                <label for="confirm-password">Confirm password</label>
                <input type="password" id="confirm-password" name="confirm-password">
                <span class="error-msg"><?php echo $errorConfirm; ?></span>
            </div>

            <button type="submit" class="btn-primary">REGISTER</button>
            <p class="form-link">Already have an account? <a href="login.php">Login here</a></p>
        </form>
    </section>

    <footer>
        <p>
            &copy; 2026 L&amp;W Luxury &amp; Woods. All Rights Reserved.
        </p>
    </footer>
</body>
</html>
