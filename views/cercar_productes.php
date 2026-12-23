<main class="contingut">
    <h2>Resultats de la cerca: <?= htmlspecialchars($terme) ?></h2>

    <?php if (!$productes): ?>
        <p>No s'han trobat productes.</p>
    <?php endif; ?>

    <?php foreach ($productes as $p): ?>
        <div class="producte"
             data-id="<?= (int)$p['id_producte'] ?>">

            <img
                src="<?= htmlspecialchars($p['imatge']) ?>"
                alt="Imatge de <?= htmlspecialchars($p['nom']) ?>"
                class="imatge-producte"
            >

            <h3><?= htmlspecialchars($p['nom']) ?></h3>

            <p><?= htmlspecialchars($p['descripcio'] ?? '') ?></p>

            <p><?= number_format((float)$p['preu'], 2) ?> €</p>
        </div>
    <?php endforeach; ?>
</main>
