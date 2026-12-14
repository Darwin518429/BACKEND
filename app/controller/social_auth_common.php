<?php


// LÒGICA COMUNA DEL LOGIN SOCIAL (GitHub, Google...)
require_once __DIR__ . "/session.php";
require_once __DIR__ . "/../service/UsuariService.php";

function autenticarSocial(Hybridauth\Adapter\AdapterInterface $adapter, string $proveidor): void{
    $login = "/Practicas/Backend/pt04_Darwin_Biag/app/controller/Login.php";
    $home  = "/Practicas/Backend/pt04_Darwin_Biag/app/controller/homeLogin.php";

    startSession();

    try {
        // 1. Anar al proveïdor (1a vegada) o recollir la resposta (en tornar)
        $adapter->authenticate();

        // 2. Les dades de l'usuari agafades del github 
        $perfil = $adapter->getUserProfile();
        $email  = $perfil->email ?? '';
        $nom    = $perfil->firstName ?: ($perfil->displayName ?: 'Usuari');
        $cognom = $perfil->lastName ?? '';

        //TANQUME COM LA OCNEIXO 
        $adapter->disconnect();

        if ($email === '') {
            throw new Exception("El teu compte de " . ucfirst($proveidor) . " no té cap correu públic.");
        }

        // 3. Entrar o crear l'usuari
        $service = new UsuariService();
        $usuari  = $service->loginSocial($email, $nom, $cognom, $proveidor);

        // 4. Iniciar la sessió i anar a l'inici
        startSessionByUserId($usuari->getIdUsuari(), $usuari->getNom(), $usuari->getEmail());
        header("Location: $home");
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        $_SESSION['error'] = "Ara mateix no es pot iniciar sessió. Torna-ho a provar més tard.";
    } catch (Exception $e) {
        error_log($e->getMessage());
        $_SESSION['error'] = $e->getMessage();
    }

    header("Location: $login");
    exit;
}
?>