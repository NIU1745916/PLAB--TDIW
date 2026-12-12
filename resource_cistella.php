<?php
$form = $_POST['cistella'] ?? [];

if (is_array($form)) {
    switch ($form['operacio'] ?? '') {
        case 'buidar':
            require __DIR__ . '/controller/buidar_cistella.php';
            exit;

        case 'finalitzar':
            require __DIR__ . '/controller/confirmar_comanda.php';
            exit;
    }
}
?>
<main class="contingut" id="cistella">
    <h2>La meva cistella</h2>
    <?php require __DIR__ . '/controller/cistella.php'; ?>
</main>