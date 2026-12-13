<?php
//SELECCIONAR ELS COMPONENTS
$components = $components ?? ['idioma'];

$disponibles = [
    'notificacions' => 'menuNotificacions.php',
    'idioma'        => 'menuIdioma.php',
    'usuari'        => 'menuUsuari.php',
    'login'         => 'botoLogin.php',
];
?>
<header class="header">

    <!-- ESQUERRA: sempre igual -->
    <div class="filaInterior">
        <h1><a href="/Practicas/Backend/pt04_Darwin_Biag/index.php">WINDOCS</a></h1>
        <nav>
            <?php include __DIR__ . "/components/menuAjuda.php"; ?>
        </nav>
    </div>

    <!-- DRETA: els components que demani la vista, en aquest ordre -->
    <div class="filaInterior">
        <?php foreach ($components as $nom): ?>
            <?php if (isset($disponibles[$nom])): ?>
                <?php include __DIR__ . "/components/" . $disponibles[$nom]; ?>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>

</header>