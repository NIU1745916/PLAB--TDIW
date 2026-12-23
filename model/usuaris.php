<?php
    require_once __DIR__ . '/connectaBd.php';

    function get_usuari_per_email($email)
    {
        $conn = connectaBd();

        $sql = 'SELECT id_user,nom,cognoms,email,password FROM usuari WHERE email = $1';

        $result = pg_query_params($conn, $sql, [$email]);

        if ($result === false) {
            return null;
        }

        return pg_fetch_assoc($result) ?: false;
    }

    function registrar_usuari($nom, $cognoms, $email, $password_hash, $codi_postal, $direccio, $aniversari)
    {
        $conn = connectaBd();

        $sql = 'INSERT INTO usuari (nom, cognoms, email, password, codi_postal, direccio, aniversari) VALUES ($1, $2, $3, $4, $5, $6, $7)';

        $result = pg_query_params($conn, $sql, [$nom, $cognoms, $email, $password_hash, $codi_postal, $direccio, $aniversari]);

        if ($result === false) {
            //echo 'Error al registrar usuari';
            return false;
        }

        return true;
    }

    function get_usuari_per_id($id_user)
    {
        $conn = connectaBd();

        $sql = 'SELECT id_user,nom,cognoms,email,codi_postal,direccio,aniversari,img_url FROM usuari WHERE id_user = $1';

        $result = pg_query_params($conn, $sql, [$id_user]);

        if ($result === false) {
            return null;
        }

        return pg_fetch_assoc($result) ?: false;
    }

    function get_usuari_per_email_i_password($email, $password)
    {
        $usuari = get_usuari_per_email($email);

        if ($usuari === null) {
            return null;
        }

        if (!$usuari || !password_verify($password, $usuari['password'])) {
            return false;
        }

        return $usuari;
    }

    
function actualitzar_perfil($id, $nom, $cognoms, $email, $codi_postal, $direccio, $aniversari, $img_url, $passwordHash) {
    global $conn;

    if ($passwordHash !== null) {
        $sql = "UPDATE usuaris SET
            nom = ?,
            cognoms = ?,
            email = ?,
            codi_postal = ?,
            direccio = ?,
            aniversari = ?,
            img_url = ?,
            password = ?
            WHERE id_user = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssssssssi",
            $nom,
            $cognoms,
            $email,
            $codi_postal,
            $direccio,
            $aniversari,
            $img_url,
            $passwordHash,
            $id
        );

    } else {
        $sql = "UPDATE usuaris SET
            nom = ?,
            cognoms = ?,
            email = ?,
            codi_postal = ?,
            direccio = ?,
            aniversari = ?,
            img_url = ?
            WHERE id_user = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "sssssssi",
            $nom,
            $cognoms,
            $email,
            $codi_postal,
            $direccio,
            $aniversari,
            $img_url,
            $id
        );
    }

    $ok = $stmt->execute();
    $stmt->close();

    return $ok;
}
