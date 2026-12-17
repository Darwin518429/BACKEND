<?php
require_once __DIR__ . "/session.php";
require_once __DIR__ . "/../service/UsuariService.php";
require_once __DIR__ . "/../../config/notificacions.php";
// 1. NOMÉS USUARIS AMB SESSIÓ
$idUser = getSessionUserId();


if ($idUser === null) {
    header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/Login.php");
    exit;
}
$missatge = llegirMissatge('correcte');
$avis     = llegirMissatge('avis');
$error    = llegirMissatge('error');

$errors = [];

$url    = "/Practicas/Backend/pt04_Darwin_Biag/app/controller/perfil.php";

// 2. FORMULARI: DADES PERSONALS
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn-perfil'])) {

    $nom    = trim($_POST['nom'] ?? '');
    $cognom = trim($_POST['cognom'] ?? '');
    $email  = trim($_POST['email'] ?? '');

    // Validacions del formulari (com al registre)
    if ($nom === '') {
        $errors['nom'] = "Nom obligatori";
    } elseif (!preg_match('/^[a-zA-Z]{3,15}$/', $nom)) {
        $errors['nom'] = "Format incorrecte, mínim 3 lletres";
    }

    if ($cognom === '') {
        $errors['cognom'] = "Cognom obligatori";
    } elseif (!preg_match('/^[a-zA-Z]{3,15}$/', $cognom)) {
        $errors['cognom'] = "Format incorrecte, mínim 3 lletres";
    }

    if ($email === '') {
        $errors['email'] = "Es obligatori posar el correu";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "L'email no és vàlid";
    }

    if (empty($errors)) {
        try {
            $service = new UsuariService();
            $service->actualitzarDades($idUser, $nom, $cognom, $email);

            // La sessió també ha de tenir les dades noves
            $_SESSION['nom']   = $nom;
            $_SESSION['email'] = $email;

            $_SESSION['missatge'] = "Dades actualitzades correctament";
            $nomUser = $nom;
            header("Location: $url");
            exit;

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = "Ara mateix no es poden desar els canvis. Torna-ho a provar més tard.";
        } catch (Exception $e) {
            $errors['email'] = $e->getMessage();   // "Aquest correu ja està en ús"
        }
    }
}

// 3. FORMULARI: CONTRASENYA
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn-pass'])) {

    $actual = $_POST['pass_actual'] ?? '';
    $nova   = $_POST['pass_nova'] ?? '';
    $nova2  = $_POST['pass_nova_2'] ?? '';

    if (trim($actual) === '') {
        $errors['pass_actual'] = "Escriu la contrasenya actual";
    }

    if (trim($nova) === '') {
        $errors['pass_nova'] = "Escriu la nova contrasenya";
    } elseif (strlen($nova) < 8) {
        $errors['pass_nova'] = "Mínim 8 caràcters";
    }

    if ($nova !== $nova2) {
        $errors['pass_nova_2'] = "No són la mateixa contrasenya";
    }

    if (empty($errors)) {
        try {
            $service = new UsuariService();
            $service->canviarContrasenya($idUser, $actual, $nova);
            //REMEMEBR ME 
            $service->esborrarTotsRememberMe($idUser);
            esborrarCookie('rememberme');

            $_SESSION['missatge'] = "Contrasenya canviada correctament";
            header("Location: $url");
            exit;

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = "Ara mateix no es pot canviar la contrasenya. Torna-ho a provar més tard.";
        } catch (Exception $e) {
            $errors['pass_actual'] = $e->getMessage();   // "La contrasenya actual no és correcta"
        }
    }
}

// 4. CARREGAR L'USUARI PER MOSTRAR LA VISTA
try {
    $service = new UsuariService();
    $usuari  = $service->getUserById($idUser);

} catch (PDOException $e) {
    error_log($e->getMessage());
    $_SESSION['error'] = "No s'ha pogut carregar el perfil";
    header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/homeLogin.php");
    exit;

} catch (Exception $e) {
    // L'usuari ja no existeix : tancar sessió
    logout();
    header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/Login.php");
    exit;
}

// Missatge d'èxit (flash): es mostra una vegada i s'esborra
$missatge = $_SESSION['missatge'] ?? null;
unset($_SESSION['missatge']);

include __DIR__ . "/../view/pagines/perfil.php";
