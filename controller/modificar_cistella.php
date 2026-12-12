<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
$id = filter_input(INPUT_POST, 'id_producte', FILTER_VALIDATE_INT);
$q = filter_input(INPUT_POST, 'quantitat', FILTER_VALIDATE_INT);
if ($id && $q && $q >= 1 && $q <= 99 && isset($_SESSION['carrito'][$id])) {
    $_SESSION['carrito'][$id] = $q;
}
header('Location: index.php?accio=cistella');
exit;
