<?php

/** @var array $publics */
/** @var int $npage */
/** @var int $nPages */
/** @var int $quantitatPagina */
/** @var array $numeros */
/** @var bool $logejat */
/** @var string $ordreSelect */

// $Base CANVI: la base és l'index.php (arrel), no homeLogin.php
$base = '/Practicas/Backend/pt04_Darwin_Biag/index.php';

?>
<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documents públics</title>
    <link href="/Practicas/Backend/pt04_Darwin_Biag/public/css/global.css" rel="stylesheet">
    <link href="/Practicas/Backend/pt04_Darwin_Biag/public/css/index.css" rel="stylesheet">
    <!--  CANVI: sense modal.js (ja no hi ha botó de crear) -->
    <script defer src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>

    <?php
    // ← CANVI: header segons si hi ha sessió o no
    if ($logejat) {
        $components = ['notificacions', 'idioma', 'usuari'];
    } else {
        $components = ['idioma', 'login'];
        $url = "/Practicas/Backend/pt04_Darwin_Biag/app/controller/registrarUsuari.php";
        $valor = "Registrar";
    }
    include __DIR__ . "/../layout/headerOriginal.php";
    ?>
    <main>
        <?php if (!empty($error)): ?>
            <dialog open
                class="fixed inset-x-0 top-6 z-50 mx-auto w-fit max-w-md rounded-[20px] border-2 border-red-300 bg-[var(--color-parchment)] p-5 text-[var(--color-deep-mocha)] shadow-lg">

                <div class="flex items-start gap-4">
                    <!-- Icona d'avís -->
                    <svg class="mt-0.5 h-6 w-6 shrink-0 text-red-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 8v4M12 16h.01" />
                    </svg>

                    <div class="flex-1">
                        <h2 class="mb-1 font-semibold">S'ha produït un error</h2>
                        <p class="text-sm opacity-80"><?php echo htmlspecialchars($error) ?></p>
                    </div>

                    <!-- Tancar (sense JS) -->
                    <form method="dialog">
                        <button type="submit" aria-label="Tancar"
                            class="cursor-pointer rounded-lg px-2 py-1 text-lg leading-none transition hover:bg-[var(--color-bone)]">✕</button>
                    </form>
                </div>

            </dialog>
        <?php endif; ?>

        <!-- ← CANVI: tret el bloc "grupbts" amb el botó Crear i el diàleg -->

        <div class="contenidor_ext">

            <header class="barraInterior">

                <div class="flex flex-wrap items-center gap-6">
                    <h3>Documents públics</h3>

                    <?php
                    // Sempre 3 números: l'anterior, l'actual i el següent
                    $desde = max(1, min($npage - 1, $nPages - 2));
                    $fins  = min($nPages, $desde + 2);

                    // Classe dels botons
                    $btn = "inline-flex h-9 min-w-9 items-center justify-center rounded-[10px] bg-[var(--color-parchment)] px-2.5 font-medium text-[var(--color-deep-mocha)] no-underline transition hover:bg-[var(--color-bone)] active:scale-95";
                    ?>

                    <!-- Paginació -->
                    <nav class="flex items-center gap-1.5" aria-label="Paginació">

                        <!-- Anterior -->
                        <?php if ($npage > 1): ?>
                            <a href="<?php echo $base ?>?numPag=<?php echo $npage - 1 ?>&limit=<?php echo $quantitatPagina ?>&ordre=<?php echo  $ordreSelect ?>"
                                aria-label="Pàgina anterior"
                                class="<?php echo $btn ?>">Anterior</a>
                        <?php endif; ?>

                        <!-- Els 3 números -->
                        <?php for ($i = $desde; $i <= $fins; $i++): ?>
                            <a href="<?php echo $base ?>?numPag=<?php echo $i ?>&limit=<?php echo $quantitatPagina ?>"
                                <?php echo $i === (int)$npage ? 'aria-current="page"' : '' ?>
                                aria-label="Pàgina <?php echo $i ?>"
                                class="<?php echo $btn ?> aria-[current=page]:bg-transparent aria-[current=page]:text-[var(--color-parchment)] aria-[current=page]:font-bold aria-[current=page]:ring-2 aria-[current=page]:ring-[var(--color-parchment)] aria-[current=page]:pointer-events-none"><?php echo $i ?></a>
                        <?php endfor; ?>

                        <!-- Següent -->
                        <?php if ($npage < $nPages): ?>
                            <a href="<?php echo $base ?>?numPag=<?php echo $npage + 1 ?>&limit=<?php echo $quantitatPagina ?>&ordre=<?php echo  $ordreSelect ?>"
                                aria-label="Pàgina següent"
                                class="<?php echo $btn ?>">Següent</a>
                        <?php endif; ?>

                    </nav>

                    <!-- Separador -->
                    <span class="hidden h-6 w-px bg-[var(--color-parchment)] opacity-30 md:block"></span>

                    <!-- Documents per pàgina -->
                    <form action="<?php echo htmlspecialchars($base) ?>" method="get" class="flex items-center gap-2">
                        <input type="hidden" name="numPag" value="1">

                        <label for="limit" class="text-sm text-[var(--color-parchment)] opacity-85">
                            Resultats:
                        </label>

                        <div class="relative">
                            <select id="limit" name="limit" onchange="this.form.submit()"
                                class="h-9 cursor-pointer appearance-none rounded-[10px] bg-[var(--color-parchment)] pl-3 pr-8 font-medium text-[var(--color-deep-mocha)] outline-none transition hover:bg-[var(--color-bone)] focus:outline-2 focus:outline-[var(--color-bone)]">
                                <?php foreach ($numeros as $opt): ?>
                                    <option value="<?php echo $opt ?>" <?php echo (int)$quantitatPagina === $opt ? 'selected' : '' ?>><?php echo $opt ?></option>
                                <?php endforeach; ?>
                            </select>

                            <!-- Fletxa del select -->
                            <svg class="pointer-events-none absolute right-2.5 top-1/2 h-3 w-3 -translate-y-1/2 text-[var(--color-deep-mocha)]"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 12 8" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 1.5l5 5 5-5" />
                            </svg>
                        </div>
                        <span class="hidden h-6 w-px bg-[var(--color-parchment)] opacity-30 md:block"></span>
                        <?php include __DIR__ . "/../layout/ordreLlista.php" ?>
                    </form>


                </div>

                <!-- Cerca (de moment només visual) -->
                <div class="grupbts">
                    <input type="text">
                    <button>
                        <!-- tu svg de la lupa -->
                    </button>
                </div>

            </header>
            <div id="scroll">
                <div class="ordenarGrid">

                    <?php if (empty($publics)): ?>
                        <p class="text-[var(--color-parchment)] opacity-80">No hi ha documents públics.</p>
                    <?php endif; ?>

                    <!-- ← CANVI: $publics, cada fila té 'doc' i 'autor' -->
                    <?php foreach ($publics as $fila): ?>
                        <?php
                        $doc    = $fila['doc'];
                        $nom    = $fila['autor']['nom'];
                        $cognom = $fila['autor']['cognom'];
                        ?>
                        <a class='tarjeta' href='/Practicas/Backend/pt04_Darwin_Biag/app/controller/docPublic.php?id=<?php echo (int)$doc->getIdDocument() ?>'>
                            <div class='tarjeta-icona'>
                                <svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64' fill='#F4F0EB' stroke='#000'
                                    stroke-width='3' stroke-linecap='round' stroke-linejoin='round'>
                                    <path d='M8 16h28v44H8z' />
                                    <path d='M14 12h28v44H14z' />
                                    <path d='M20 8h22l12 12v36H20z' />
                                    <path d='M42 8v12h12' fill='none' />
                                    <path d='M26 30h20M26 36h20M26 42h20M26 48h20' fill='none' />
                                </svg>
                            </div>
                            <!-- Títol + autor dins la mateixa franja -->
                            <div class='tarjeta-nom flex flex-col items-center gap-0.5'>
                                <span class="font-semibold">
                                    <?php echo htmlspecialchars($doc->getTitol() !== '' ? $doc->getTitol() : 'Document sense títol') ?>
                                </span>
                                <span class="w-full truncate text-center text-xs font-normal opacity-60">
                                    <?php echo htmlspecialchars($nom) ?> <?php echo htmlspecialchars($cognom) ?>
                                </span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>

            </div>
        </div>

    </main>
    <footer>
        <p>© 2026 WinDocs · Privacitat · Contacte</p>
    </footer>
</body>

</html>