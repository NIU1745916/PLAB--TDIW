<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
$id = filter_input(INPUT_POST, 'id_producte', FILTER_VALIDATE_INT);
if ($id) unset($_SESSION['carrito'][$id]);
header('Location: index.php?accio=cistella');
exit;
