<?php
/* ============================================================
   BOTÓ GESTIONAR USUARIS (icona)
   Només es mostra si l'usuari amb sessió és admin.
   (La seguretat de veritat és requireAdmin() al controlador)
   ============================================================ */

$esAdmin = isset($_SESSION['id_user'])
    && (new UsuariService())->esAdmin($_SESSION['id_user']);
?>
<?php if ($esAdmin): ?>
    <a class="botonestil" href="/Practicas/Backend/pt04_Darwin_Biag/app/controller/gestioUsuaris.php"
        aria-label="Gestionar usuaris" title="Gestionar usuaris">
        <!-- Icona: escut amb un usuari (administració) -->
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#4A3B32"
            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
            aria-hidden="true" focusable="false">
            <path d="M12 2.5 4 5.5v6c0 5 3.4 8.6 8 10 4.6-1.4 8-5 8-10v-6z" />
            <circle cx="12" cy="10" r="2.5" />
            <path d="M7.8 16.5c.9-1.9 2.4-2.9 4.2-2.9s3.3 1 4.2 2.9" />
        </svg>
    </a>
<?php endif; ?>