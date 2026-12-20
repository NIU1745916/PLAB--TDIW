<main class="contingut edit-profile-page">
    <section class="edit-profile-card">
        <h2>Editar perfil</h2>

        <?php if ($actualitzat): ?>
            <p role="status">Perfil actualitzat correctament.</p>
        <?php endif; ?>

        <?php if ($errors): ?>
            <ul role="alert">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <?php if (!empty($usuari['imatge_perfil'])): ?>
            <div class="edit-profile-avatar">
                <img
                    src="/uploadedFiles/<?= rawurlencode($usuari['imatge_perfil']) ?>"
                    alt="Imatge de perfil">
            </div>
        <?php endif; ?>

        <form class="edit-profile-form"
              action="index.php?accio=editar_perfil"
              method="POST"
              enctype="multipart/form-data">

            <div class="field">
                <label for="nom">Nom</label>
                <input id="nom" name="nom"
                       value="<?= htmlspecialchars($usuari['nom'] ?? '') ?>" required>
            </div>

            <div class="field">
                <label for="cognoms">Cognoms</label>
                <input id="cognoms" name="cognoms"
                       value="<?= htmlspecialchars($usuari['cognoms'] ?? '') ?>">
            </div>

            <div class="field">
                <label for="email">Correu</label>
                <input id="email" type="email" name="email"
                       value="<?= htmlspecialchars($usuari['email'] ?? '') ?>" required>
            </div>

            <div class="field">
                <label for="password">Nova contrasenya</label>
                <input id="password" type="password" name="password"
                       minlength="8" autocomplete="new-password">
                <small>Deixa-la en blanc per mantenir la contrasenya actual.</small>
            </div>

            <div class="field">
                <label for="password_confirmation">Confirma la nova contrasenya</label>
                <input id="password_confirmation" type="password" name="password_confirmation"
                       minlength="8" autocomplete="new-password">
            </div>

            <div class="field">
                <label for="codi_postal">Codi postal</label>
                <input id="codi_postal" name="codi_postal"
                       value="<?= htmlspecialchars($usuari['codi_postal'] ?? '') ?>">
            </div>

            <div class="field full">
                <label for="direccio">Adreça</label>
                <input id="direccio" name="direccio"
                       value="<?= htmlspecialchars($usuari['direccio'] ?? '') ?>">
            </div>

            <div class="field">
                <label for="aniversari">Data de naixement</label>
                <input id="aniversari" type="date" name="aniversari"
                       value="<?= htmlspecialchars($usuari['aniversari'] ?? '') ?>">
            </div>

            <div class="field full">
                <img class='avatar-perfil' src="<?= $filesPublicPath ?><?= $usuari['img_url'] ?? 'default.jpeg' ?>" alt="<?= $usuari['nom'] ?>"/>
                <label for="profile_image">Imatge de perfil</label>
                <input id="profile_image" type="file" name="profile_image"
                       accept="image/jpeg,image/png,image/webp">
            </div>

            <div class="field full">
                <button type="submit">Guardar canvis</button>
            </div>
        </form>
    </section>
</main>