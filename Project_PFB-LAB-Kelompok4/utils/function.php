<?php
    function rupiah($angka){
        return "Rp " . number_format($angka, 0, ',', '.');
    }

    function harusMember(){
        if(!isset($_SESSION['user_id'])){
            header("Location: login.php");
            exit;
        }
        if($_SESSION['role'] == 'Admin'){
            header("Location: dashboard.php");
            exit;
        }
    }

    function harusAdmin(){
        if(!isset($_SESSION['user_id'])){
            header("Location: login.php");
            exit;
        }
        if($_SESSION['role'] != 'Admin'){
            header("Location: home.php");
            exit;
        }
    }
?>
