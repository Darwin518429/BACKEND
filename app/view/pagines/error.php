<?php
/* ============================================================
   VISTA: PÀGINA D'ERROR (NOU)
   Variables del controlador (error.php):
   ============================================================ */

/** @var int    $codi   403, 404 o 500 */
/** @var string $titol  ex: "Pàgina no trobada" */
/** @var string $text   explicació curta */

$baseUrl = '/Practicas/Backend/pt04_Darwin_Biag';
?>
<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $codi ?> · <?php echo htmlspecialchars($titol) ?> · WinDocs</title>
    <link href="<?php echo $baseUrl ?>/public/css/global.css" rel="stylesheet">
    <!-- Tailwind per a les classes d'aquesta pàgina -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>
    <?php
    $components = ['idioma'];
    include __DIR__ . "/../layout/headerOriginal.php";
    ?>

    <main id="contingut" tabindex="-1" class="flex items-center justify-center px-4 py-12">
        <section class="w-full max-w-lg overflow-hidden rounded-[20px] bg-[var(--color-bone)] text-center"
            aria-labelledby="titolError">

            <!-- Barra marró de dalt amb el número (com el home) -->
            <div class="bg-[var(--color-deep-mocha)] px-6 py-8 text-[var(--color-parchment)]">
                <p class="text-7xl font-bold leading-none sm:text-8xl"><?php echo $codi ?></p>
            </div>

            <div class="flex flex-col items-center gap-4 px-6 py-8 text-[var(--color-deep-mocha)]">
                <!-- Icona del document trencat -->
                <svg class="h-16 w-16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="#F4F0EB"
                    stroke="#4A3B32" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M14 6h24l12 12v40H14z" />
                    <path d="M38 6v12h12" fill="none" />
                    <path d="M24 32l16 12M40 32L24 44" fill="none" />
                </svg>

                <h1 id="titolError" class="text-2xl font-bold sm:text-3xl"><?php echo htmlspecialchars($titol) ?></h1>
                <p class="opacity-80"><?php echo htmlspecialchars($text) ?></p>

                <!-- Botons per sortir de l'error -->
                <div class="mt-2 flex flex-wrap justify-center gap-3">
                    <a href="<?php echo $baseUrl ?>/index.php"
                        class="rounded-full bg-[var(--color-deep-mocha)] px-6 py-2.5 text-[var(--color-parchment)] transition hover:opacity-90">
                        Anar a l'inici
                    </a>
                    <a href="<?php echo $baseUrl ?>/app/controller/homeLogin.php"
                        class="rounded-full border-2 border-[var(--color-deep-mocha)] px-6 py-2 transition hover:bg-[var(--color-parchment)]">
                        Els meus documents
                    </a>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p>© 2026 WinDocs · Privacitat · Contacte</p>
    </footer>
</body>

</html>
