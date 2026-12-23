
<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../model/usuaris.php';

$sessionUser = $_SESSION['USER'] ?? null;

if (is_string($sessionUser)) {
    $sessionUser = json_decode($sessionUser, true);
}

$userId = is_array($sessionUser)
    ? filter_var($sessionUser['user_id'] ?? null, FILTER_VALIDATE_INT)
    : false;

if (!$userId) {
    header('Location: ../index.php?accio=login');
    exit;
}

$errors = [];
$actualitzat = false;

$usuari = get_usuari_per_id((int)$userId);

if (!$usuari) {
    http_response_code(404);
    exit('No s’ha trobat l’usuari.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');
    $cognoms = trim($_POST['cognoms'] ?? '');
    $email = trim($_POST['email'] ?? '');

    $password = $_POST['password'] ?? '';
    $passwordConfirmation = $_POST['password_confirmation'] ?? '';

    $codi_postal = trim($_POST['codi_postal'] ?? '');
    $direccio = trim($_POST['direccio'] ?? '');
    $aniversari = $_POST['aniversari'] ?? '';

    $nomImatge = null;
    $fitxerMogut = null;

    // Validació de dades obligatòries
    if ($nom === '' || $cognoms === '' || $codi_postal === '' ||
        $direccio === '' || $aniversari === '') {
        $errors[] = 'Omple tots els camps.';
    }

    // Validació del correu
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'El correu no és vàlid.';
    } else {
        $actual = get_usuari_per_email($email);

        if ($actual === null) {
            $errors[] = 'No s’ha pogut comprovar el correu.';
        } elseif ((int)$actual['id_user'] !== (int)$userId) {
            $errors[] = 'Aquest correu ja està registrat.';
        }
    }

    // Validació de la contrasenya
    if (!is_string($password) || !is_string($passwordConfirmation)) {

        $errors[] = 'Les dades de la contrasenya no són vàlides.';

        $password = '';
        $passwordConfirmation = '';

    } elseif ($password !== '') {

        if (strlen($password) < 8) {
            $errors[] = 'La contrasenya ha de tenir almenys 8 caràcters.';
        }

        if (!hash_equals($password, $passwordConfirmation)) {
            $errors[] = 'Les contrasenyes no coincideixen.';
        }
    }

    // Validació de la direcció
    if (strlen($direccio) > 30) {
        $errors[] = 'La direcció no pot tenir més de 30 caràcters.';
    }

    // Validació del codi postal
    if (strlen($codi_postal) !== 8) {
        $errors[] = 'El codi postal ha de tenir 8 caràcters.';
    }

    if (!ctype_digit($codi_postal)) {
        $errors[] = 'El codi postal només pot contenir números.';
    }

    // Gestió de la imatge de perfil
    if (
        isset($_FILES['profile_image']) &&
        $_FILES['profile_image']['error'] !== UPLOAD_ERR_NO_FILE
    ) {

        $file = $_FILES['profile_image'];

        if ($file['error'] !== UPLOAD_ERR_OK) {

            $errors[] = 'Error al pujar la imatge.';

        } elseif (!is_uploaded_file($file['tmp_name'])) {

            $errors[] = 'El fitxer pujat no és vàlid.';

        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            $extensions = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (!isset($extensions[$mime])) {

                $errors[] = 'Només s’admeten imatges JPG, PNG o WEBP.';

            } else {

                $nomImatge = $userId . '_' . bin2hex(random_bytes(8)) . '.' . $extensions[$mime];

                $fitxerMogut = $filesAbsolutePath . '/' . $nomImatge;

                if (!move_uploaded_file($file['tmp_name'], $fitxerMogut)) {

                    $errors[] = 'No s’ha pogut desar la imatge.';
                    $nomImatge = null;

                }
            }
        }
    }

    // Preparar les dades de sessió i la contrasenya
    if (!$errors) {

        // Si no s'introdueix una contrasenya nova, es manté l'actual
        $passwordHash = $password === ''
            ? null
            : password_hash($password, PASSWORD_DEFAULT);

        $updatedSession = $sessionUser;

        $updatedSession['user_name'] = $nom;
        $updatedSession['user_email'] = $email;

        $updatedSessionJson = json_encode(
            $updatedSession,
            JSON_UNESCAPED_UNICODE
        );

        if ($updatedSessionJson === false) {
            $errors[] = 'No s’han pogut preparar les dades de sessió.';
        }
    }

    // Actualitzar perfil
    if (!$errors) {

        $ok = actualitzar_perfil(
            (int)$userId,
            $nom,
            $cognoms,
            $email,
            $codi_postal,
            $direccio,
            $aniversari ?: null,
            $nomImatge ?: null,
            $passwordHash
        );

        if ($ok) {

            $_SESSION['USER'] = $updatedSessionJson;
            $actualitzat = true;

        } else {

            // Eliminar la imatge si ha fallat l'actualització
            if ($fitxerMogut && is_file($fitxerMogut)) {
                unlink($fitxerMogut);
            }

            $errors[] = 'No s’han pogut actualitzar les dades.';
        }
    }

    // Mantenir les dades introduïdes al formulari
    $usuari = array_merge($usuari, compact(
        'nom',
        'cognoms',
        'email',
        'codi_postal',
        'direccio',
        'aniversari'
    ));
}

