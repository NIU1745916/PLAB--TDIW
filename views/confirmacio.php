<main class="contingut">
    <h2>La compra ha finalitzat correctament.</h2>
    <?php if ($id_comanda): ?><p>El número de comanda és #<?= (int)$id_comanda ?>.</p><?php endif; ?>
    <p>Gràcies per comprar a la nostra botiga.</p>
    <a href="<?= $base ?>index.php">Tornar a la botiga</a>
    <a href="<?= $base ?>index.php?accio=mis_pedidos">Veure les meves comandes</a>
</main>
