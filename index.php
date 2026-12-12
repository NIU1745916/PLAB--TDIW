<?php
    ob_start();
    session_start();
    
    $filesAbsolutePath = '/home/TDIW/tdiw-a13/public_html/uploadedFiles/';
    $filesPublicPath = '/uploadedFiles/';

    $accio = $_GET['accio'] ?? NULL;

    $pagina = NULL;

    switch ($accio) {

        case 'login':
            $pagina = 'resource_login.php';
            break;
        case 'registre':
            $pagina = 'resource_registre.php';
            break;
        case 'llistar-productes':
            $pagina = 'resource_llistar_productes.php';
            break;
        case 'cistella':
            $pagina = 'resource_cistella.php';
            break;
        case 'confirmacio':
            $pagina = 'resource_confirmacio.php';
            break;
        case 'mis_pedidos':
            $pagina = 'resource_mis_pedidos.php';
            break;
        case 'editar_perfil':
            $pagina = 'resource_editar_perfil.php';
            break;
        case 'logout':
            $pagina = 'resource_logout.php';
            break;
        case 'cercar_productes':
            $pagina = 'resource_cercar_productes.php';
            break;
        case 'modificar_cistella':
            $pagina = 'resource_modificar_cistella.php';
            break;
        case 'eliminar_cistella':
            $pagina = 'resource_eliminar_cistella.php';
            break;
        default:
            $pagina = 'resource_portada.php';
            break;
    }

    require __DIR__ . '/resource_menu.php';    // layout: top
    require __DIR__ . '/' . $pagina;           // what changes
    require __DIR__ . '/resource_footer.php';  // layout: bottom

    //que las consultas sean directamente al controlador y no al Index.php
?>