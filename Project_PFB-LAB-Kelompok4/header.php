<?php
    include 'utils/function.php';

    if(session_status() == PHP_SESSION_NONE){
        session_start();
    }

    date_default_timezone_set('Asia/Jakarta');

    if(!isset($_SESSION['user_id']) && isset($_COOKIE['remember_user_id'])){
        $rememberId = $_COOKIE['remember_user_id'];
        $stmt = mysqli_prepare($conn, "SELECT userID, userName, userRole FROM users WHERE userID = ?");
        mysqli_stmt_bind_param($stmt, "i", $rememberId);
        mysqli_stmt_execute($stmt);
        $rememberUser = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        if($rememberUser){
            $_SESSION['user_id'] = $rememberUser['userID'];
            $_SESSION['username'] = $rememberUser['userName'];
            $_SESSION['role'] = $rememberUser['userRole'];
        }
    }
?>
