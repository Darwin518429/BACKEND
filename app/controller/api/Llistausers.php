<?php
require_once __DIR__ . "/../session.php";

// 1. Si no és admin → respon {"ok":false,...} i s'acaba aquí
requireAdminJson();

// 2. Si és admin → demana els usuaris i els retorna en JSON
try {
    $usuaris = (new UsuariService())->llistarUsuaris();
    echo json_encode(['ok' => true, 'usuaris' => $usuaris]);

} catch (Exception $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => "No s'han pogut carregar els usuaris"]);
}
?>