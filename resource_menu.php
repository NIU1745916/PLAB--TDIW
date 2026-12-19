<?php
$base = '/';
$usuariMenu = null;

if (!empty($_SESSION['USER'])) {
    require_once __DIR__ . '/model/usuaris.php';

    $sessionUser = $_SESSION['USER'];

    if (is_string($sessionUser)) {
        $sessionUser = json_decode($sessionUser, true);
    }

    $userId = is_array($sessionUser)
        ? filter_var($sessionUser['user_id'] ?? null, FILTER_VALIDATE_INT)
        : false;

    if ($userId) {
        $usuariMenu = get_usuari_per_id((int)$userId);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Veleria</title>
    <link rel="stylesheet" href="<?= $base ?>css/uab.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="<?= $base ?>js/functions.js" defer></script>
</head>
<body>
<header>
    <div class="menu">
        <button id="menuButton" type="button" aria-label="Mostrar menú d'usuario"
                aria-expanded="false" aria-controls="menuCategorias">☰</button>
        <div id="menuCategorias" class="menu-categorias" hidden>
            <p><?= !empty($_SESSION['USER']) ? 'El meu compte' : 'Menú' ?></p>
            <div id="categories"><ul>
                <li><a href="<?= $base ?>index.php">Inici</a></li>
                <?php if (!empty($_SESSION['USER'])): ?>
                    <li><a href="<?= $base ?>index.php?accio=editar_perfil">Editar perfil</a></li>
                    <li><a href="<?= $base ?>index.php?accio=mis_pedidos">Les meves comandes</a></li>
                    <li><a href="<?= $base ?>index.php?accio=logout">Tancar sessió</a></li>
                <?php else: ?>
                    <li><a href="<?= $base ?>index.php?accio=registre">Registrar-se</a></li>
                    <li><a href="<?= $base ?>index.php?accio=login">Login</a></li>
                <?php endif; ?>
                <li><a href="<?= $base ?>index.php?accio=cistella">Cistella (<?= array_sum($_SESSION['carrito'] ?? []) ?>)</a></li>
            </ul></div>
        </div>
    </div>
    <h1><a href="<?= $base ?>index.php">Veleria</a></h1>
    <form class="buscador"
        action="<?= $base ?>index.php?accio=cercar_productes"
        method="POST">
        <input type="search" name="cerca" placeholder="Buscar productes">
        <button type="submit">Buscar</button>
    </form>

    <?php if ($usuariMenu): ?>
        <a class="perfil-header"
        href="<?= $base ?>index.php?accio=editar_perfil"
        title="Editar perfil">

            <img
                src="<?= $base ?>uploadedFiles/<?= htmlspecialchars(rawurlencode($usuariMenu['img_url'] ?? 'default.jpeg')) ?>"
                alt="Mi perfil">
        </a>
    <?php endif; ?>
</header>
