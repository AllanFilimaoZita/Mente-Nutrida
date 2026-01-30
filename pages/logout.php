<?php
    require __DIR__ . '/../includes/config.php';

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    session_destroy();
    header("Location: ../index.php");
    exit;
?>