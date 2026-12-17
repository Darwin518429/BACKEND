<?php
/** @var Document $doc */
/** @var bool $logejat */
?>
<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($doc->getTitol()) ?> · WinDocs</title>
    <link href="/Practicas/Backend/pt04_Darwin_Biag/public/css/global.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>

    <?php
    if (!empty($logejat)) {
        $components = ['notificacions', 'idioma', 'usuari'];
    } else {
        $components = ['idioma', 'login'];
        $url   = "/Practicas/Backend/pt04_Darwin_Biag/app/controller/Login.php";
        $valor = "Inicia sessió";
    }
    include __DIR__ . "/../layout/headerOriginal.php";
    ?>
        <!-- [BACKEND] Missatge d'error (ve del controlador) -->
<?php include __DIR__ . "/../layout/notificacions.php"?>
        <!-- [/BACKEND] -->
    <main class="mx-auto w-full max-w-4xl px-6 py-10 text-[var(--color-deep-mocha)]">

        <!-- Sortir + títol -->
        <div class="mb-6 flex items-center justify-between gap-4">
            <h1 class="min-w-0 break-words text-2xl font-semibold sm:text-3xl">
                <?php echo htmlspecialchars($doc->getTitol()) ?>
            </h1>

            <a href="/Practicas/Backend/pt04_Darwin_Biag/index.php"
                class="shrink-0 rounded-[30px] border border-[var(--color-deep-mocha)]/30 px-5 py-2 transition hover:bg-[var(--color-bone)]">
                ← Sortir
            </a>
        </div>

        <!-- Contingut: només lectura -->
        <div class="min-h-[500px] w-full rounded-[30px] bg-white p-8 text-base leading-8 shadow-sm sm:p-12
                    [&_ul]:list-disc [&_ul]:pl-6 [&_ol]:list-decimal [&_ol]:pl-6">
            <?php echo $doc->getContingut() ?>
        </div>

    </main>

</body>
</html>