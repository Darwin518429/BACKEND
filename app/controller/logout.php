<?php
session_start();

// Solo aceptar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: Login.php");
    exit;
}

// BUIDAR VARIABLES
$_SESSION = [];

// Borrar la cookie de sesión
/*if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
*/
// TANCAR LA SESSIO 
session_destroy();

// Redirigir al login
header("Location: Login.php");
exit;
?>