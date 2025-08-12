<?php
    session_start();

    // Unset session variables
    unset($_SESSION['id']);
    unset($_SESSION['user_name']);
    unset($_SESSION['full_name']);
    unset($_SESSION['profile_pic']);
    unset($_SESSION['is_loged']);

    // Unset cookies by setting expiration time in the past
    setcookie('id', '', time() - 3600, "/");
    setcookie('user_name', '', time() - 3600, "/");
    setcookie('full_name', '', time() - 3600, "/");
    setcookie('profile_pic', '', time() - 3600, "/");
    setcookie('type', '', time() - 3600, "/");
    setcookie('is_loged', '', time() - 3600, "/");

    // Destroy the session
    session_destroy();

    // Redirect to login page
    header('location:../auth/login.php');
    exit;
?>
