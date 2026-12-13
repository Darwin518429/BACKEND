<?php
/** @var array $publics   Cada element: ['doc' => Document, 'autor' => array] */
/** @var bool $logejat */
/** @var string|null $error */
?>
<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WinDocs · Documents públics</title>
    <link href="/Practicas/Backend/pt04_Darwin_Biag/public/css/global.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>

    <?php
    // Header: amb sessió, el menú de l'usuari; sense, el botó d'iniciar sessió
    if ($logejat) {
        $components = ['notificacions', 'idioma', 'usuari'];
    } else {
        $components = ['idioma', 'login'];
        $url   = "/Practicas/Backend/pt04_Darwin_Biag/app/controller/Login.php";
        $valor = "Inicia sessió";
    }
    include __DIR__ . "/../layout/headerOriginal.php";
    ?>

    <main class="mx-auto w-full max-w-6xl px-6 py-10 text-[var(--color-deep-mocha)]">

        <!-- Avís d'error -->
        <?php if (!empty($error)): ?>
            <p class="mb-6 rounded-[20px] border-2 border-red-300 bg-red-50 px-5 py-3 text-sm text-red-700">
                <?php echo htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <!-- Títol -->
        <section class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="mb-1 text-3xl font-semibold">Documents públics</h1>
                <p class="opacity-70">Apunts compartits per la comunitat de WinDocs.</p>
            </div>

            <?php if ($logejat): ?>
                <a href="/Practicas/Backend/pt04_Darwin_Biag/app/controller/homeLogin.php"
                    class="rounded-[30px] bg-[var(--color-deep-mocha)] px-5 py-2 text-[var(--color-parchment)] transition hover:opacity-80">
                    Els meus documents →
                </a>
            <?php endif; ?>
        </section>

        <!-- Llistat -->
        <?php if (empty($publics)): ?>

            <div class="rounded-[30px] border-2 border-dashed border-[var(--color-deep-mocha)]/20 px-6 py-16 text-center">
                <p class="text-lg font-medium">Encara no hi ha documents públics.</p>
                <p class="mt-1 text-sm opacity-70">Quan algú en publiqui un, apareixerà aquí.</p>
            </div>

        <?php else: ?>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($publics as $p): ?>
                    <?php
                    $doc   = $p['doc'];
                    $autor = $p['autor']['nom'] . ' ' . $p['autor']['cognom'];
                    $text  = trim(strip_tags($doc->getContingut()));
                    $resum = mb_strlen($text) > 120 ? mb_substr($text, 0, 120) . '…' : $text;
                    ?>
                    <a href="/Practicas/Backend/pt04_Darwin_Biag/app/controller/docPublic.php?id=<?php echo $doc->getIdDocument() ?>"
                        class="group flex flex-col overflow-hidden rounded-[30px] border-2 border-[var(--color-bone)] bg-[var(--color-parchment)] no-underline shadow-sm transition hover:-translate-y-1 hover:shadow-md">

                        <!-- Capçalera de la targeta -->
                        <div class="flex items-center gap-3 bg-[var(--color-deep-mocha)] px-5 py-4 text-[var(--color-parchment)]">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[var(--color-parchment)] font-semibold text-[var(--color-deep-mocha)]">
                                <?php echo htmlspecialchars(mb_strtoupper(mb_substr($p['autor']['nom'], 0, 1))) ?>
                            </div>
                            <div class="min-w-0">
                                <h2 class="truncate font-semibold"><?php echo htmlspecialchars($doc->getTitol()) ?></h2>
                                <p class="truncate text-xs opacity-80">Per <?php echo htmlspecialchars($autor) ?></p>
                            </div>
                        </div>

                        <!-- Resum del contingut -->
                        <div class="flex flex-1 flex-col justify-between gap-4 p-5">
                            <p class="text-sm leading-6 opacity-80">
                                <?php echo $resum !== '' ? htmlspecialchars($resum) : '<span class="italic opacity-60">Sense contingut</span>' ?>
                            </p>

                            <div class="flex items-center justify-between text-xs opacity-60">
                                <span><?php echo htmlspecialchars(date('d/m/Y', strtotime($doc->getFechaModificacion() ?? 'now'))) ?></span>
                                <span class="font-medium transition group-hover:translate-x-1">Llegir →</span>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>

        <?php endif; ?>

    </main>

    <footer>
        <p>© 2026 WinDocs · Privacitat · Contacte</p>
    </footer>

</body>
</html>