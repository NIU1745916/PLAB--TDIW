<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (empty($_SESSION['USER'])) { header('Location: ../index.php?accio=login'); exit; }
require_once __DIR__ . '/../model/comandes.php';
$files = get_comandes_usuari((int)$_SESSION['USER']);
$comandes = [];
foreach ($files as $fila) $comandes[$fila['id_comanda']][] = $fila;
#require __DIR__ . '/../resource_menu.php';
require __DIR__ . '/../views/mis_pedidos.php';
#require __DIR__ . '/../resource_footer.php';
