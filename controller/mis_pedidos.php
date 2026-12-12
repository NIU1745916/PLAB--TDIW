<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
$user = $_SESSION['USER'] ?? null;
if (is_string($user)) {
    $user = json_decode($user, true);
}
$userId = is_array($user) ? filter_var($user['user_id'] ?? null, FILTER_VALIDATE_INT) : false;
if (!$userId) { header('Location: ../index.php?accio=login'); exit; }
require_once __DIR__ . '/../model/comandes.php';
$files = get_comandes_usuari((int)$userId);
$comandes = [];
foreach ($files as $fila) $comandes[$fila['id_comanda']][] = $fila;

require __DIR__ . '/../views/mis_pedidos.php';
