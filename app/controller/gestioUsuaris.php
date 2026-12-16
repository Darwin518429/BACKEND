<?php
/* ============================================================
   CONTROLADOR: GESTIONAR USUARIS (només admin)
   - Comprova que l'usuari és admin. Si no, l'envia al home.
   - NO carrega els usuaris: ho fa el JS amb fetch a l'API
     (api/Llistausers.php). Aquí només es mostra la vista.
   ============================================================ */

require_once __DIR__ . "/session.php";

// Si no hi ha sessió o no és admin → al home (i s'acaba aquí)
requireAdmin();

include __DIR__ . "/../view/pagines/gestioUsuaris.php";