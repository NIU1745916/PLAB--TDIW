
<section class="contingut">
    <h2 id="tituloProductos"><?= htmlspecialchars($_GET['categoria'] ?? '') ?></h2>
    <div id="product-list" class="productes">
        <?php require_once __DIR__.'/controller/cercar_productes.php' ?>
    </div>
</section>