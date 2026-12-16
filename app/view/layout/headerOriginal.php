<?php
/* ============================================================
   CAPÇALERA (disseny nou) amb el MATEIX sistema que tenies:
   la vista defineix $components (i $url / $valor per al botó)
   abans de fer l'include.
   ============================================================ */

//SELECCIONAR ELS COMPONENTS
$components = $components ?? ['idioma'];

$disponibles = [
    'notificacions' => 'menuNotificacions.php',
    'idioma'        => 'menuIdioma.php',
    'usuari'        => 'menuUsuari.php',
    'login'         => 'botoLogin.php',
    'gestio'        => 'botoAdmin.php'
];
?>
<!-- Menú hamburguesa del mòbil (així funciona a totes les pàgines sense tocar-les) -->
<script defer src="/Practicas/Backend/pt04_Darwin_Biag/public/js/layout/hamburguesa.js"></script>

<a class="skip-link" href="#contingut">Saltar al contingut principal</a>

<header class="header">
    <div id="avis" aria-live="polite" class="sr-only"></div>

    <!-- ESQUERRA: sempre igual -->
    <a href="/Practicas/Backend/pt04_Darwin_Biag/index.php" class="logo">WINDOCS</a>

    <!-- Hamburguesa (només mòbil) -->
    <button id="btnHamburguesa" type="button" class="hamburguesa" aria-expanded="false"
        aria-controls="menuMovil" aria-label="Menú">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#4A3B32"
            stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false">
            <path d="M3 6h18M3 12h18M3 18h18" />
        </svg>
    </button>

    <div id="menuMovil" class="menuMovil">
        <nav aria-label="Navegació principal">
            <?php include __DIR__ . "/components/menuAjuda.php"; ?>
        </nav>

        <!-- DRETA: els components que demani la vista, en aquest ordre -->
        <nav class="filaInterior" aria-label="Opcions d'usuari">
            <?php foreach ($components as $nom): ?>
                <?php if (isset($disponibles[$nom])): ?>
                    <?php include __DIR__ . "/components/" . $disponibles[$nom]; ?>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>
    </div>
</header>
