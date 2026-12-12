<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (empty($_SESSION['USER'])) {
    header('Location: index.php?accio=login');
    exit;
}

$id_comanda = $_SESSION['ultima_comanda'] ?? null;
require_once __DIR__ . '/controller/mis_pedidos.php';
