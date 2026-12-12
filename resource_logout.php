<?php
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    if (isset($_SESSION['USER'])) {
        include_once __DIR__ . '/controller/logout.php';
    }
    header('Location: index.php');

?>