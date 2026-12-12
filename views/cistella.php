<?php if (!$productes): ?>
    <p>La cistella és buida.</p>
<?php else: ?>
    <?php foreach ($productes as $p): ?>
        <article>
            <img src="<?= htmlspecialchars($p['imatge']) ?>" alt="" width="90">
            <h3><?= htmlspecialchars($p['nom']) ?></h3>
            <p><?= number_format((float)$p['preu'], 2) ?> € x <?= $p['quantitat'] ?> = <?= number_format($p['subtotal'], 2) ?> €</p>
            <form action="index.php?accio=modificar_cistella" method="POST">
                <input type="hidden" name="id_producte" value="<?= (int)$p['id_producte'] ?>">
                <label>Quantitat <input type="number" name="quantitat" min="1" max="99" value="<?= $p['quantitat'] ?>" required></label>
                <button type="submit">Actualitzar</button>
            </form>
            <form action="index.php?accio=eliminar_cistella" method="POST">
                <input type="hidden" name="id_producte" value="<?= (int)$p['id_producte'] ?>">
                <button type="submit">Eliminar</button>
            </form>
        </article>
    <?php endforeach; ?>
    <h3>Total: <?= number_format($total, 2) ?> €</h3>
    <form action="index.php?accio=cistella" method="POST">
        <button type="submit" name="cistella[operacio]" value="buidar">Buidar cistella</button>
    </form>
    <form action="index.php?accio=cistella" method="POST">
        <button type="submit" name="cistella[operacio]" value="finalitzar">Finalitzar compra</button>
    </form>
<?php endif; ?>

