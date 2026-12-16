<?php
/* ============================================================
   API: ESBORRAR UN USUARI (només admin)
   - La crida el JS (gestioUsuaris.js) amb fetch i method POST.
   - Respon en JSON: {"ok": true} o {"ok": false, "error": "..."}
   ============================================================ */

require_once __DIR__ . "/../session.php";

// Si no és admin → {"ok":false,"error":"No tens permís"} (403) i s'acaba aquí
$idAdmin = requireAdminJson();

// Esborrar NOMÉS per POST (no per un enllaç GET)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Mètode no permès']);
    exit;
}

try {
    $id = (int) ($_POST['id'] ?? 0);

    // El service comprova: id vàlid, no esborrar-se a si mateix, que existeixi
    (new UsuariService())->esborrarUsuari($idAdmin, $id);

    echo json_encode(['ok' => true]);

} catch (PDOException $e) {
    // Error de BD (p. ex. clau forana sense ON DELETE CASCADE): el detall al log
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => "No s'ha pogut esborrar l'usuari"]);

} catch (Exception $e) {
    // Errors del service (missatges pensats per a l'usuari)
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}