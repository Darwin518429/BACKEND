<?php
/* ============================================================
   VISTA HOME (nova interfície)
   - Classes i estructura: les del teu disseny (index.html).
   - [BACKEND] = el que he afegit o adaptat per al PHP.

   Variables que arriben del controlador (homeLogin.php), les de sempre:
   ============================================================ */

/** @var array  $docs             documents de la pàgina (objectes Document) */
/** @var int    $npage            pàgina actual */
/** @var int    $nPages           total de pàgines */
/** @var int    $quantitatPagina  documents per pàgina */
/** @var array  $numeros          opcions de quantitat [5, 10, 50] */
/** @var string $ordreSelect      ordre actual ('recent', 'az'...) */
/** @var string|null $error       missatge d'error */
/* ORDRES → constant de config/ordres.php */

// [BACKEND] URL del controlador i paràmetres que conserven els enllaços
$base        = '/Practicas/Backend/pt04_Darwin_Biag/app/controller/homeLogin.php';
$ordreActual = $ordreSelect ?? 'recent';
$extra       = '&limit=' . (int)$quantitatPagina . '&ordre=' . urlencode($ordreActual);

// [BACKEND] Paginació: sempre 3 números (anterior, actual, següent)
$desde = max(1, min($npage - 1, $nPages - 2));
$fins  = min($nPages, $desde + 2);
?>
<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel</title>
    <!-- [BACKEND] rutes absolutes (abans ./public/...) -->
    <link href="/Practicas/Backend/pt04_Darwin_Biag/public/css/global.css" rel="stylesheet">
    <link href="/Practicas/Backend/pt04_Darwin_Biag/public/css/index.css" rel="stylesheet">
    <!-- [BACKEND] obre/tanca el diàleg de crear document -->
    <script defer src="/Practicas/Backend/pt04_Darwin_Biag/public/js/modal.js"></script>
</head>

<body>
    <?php
    $components = ['notificacions', 'idioma', 'usuari'];
    include __DIR__ . "/../layout/headerOriginal.php";
    ?>

    <main id="contingut" tabindex="-1">

        <!-- [BACKEND] Missatge d'error (ve del controlador) -->
        <?php if (!empty($error)): ?>
            <dialog open
                class="fixed inset-x-0 top-6 z-50 mx-auto w-fit max-w-md rounded-[20px] border-2 border-red-300 bg-[var(--color-parchment)] p-5 text-[var(--color-deep-mocha)] shadow-lg">
                <div class="flex items-start gap-4">
                    <svg class="mt-0.5 h-6 w-6 shrink-0 text-red-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 8v4M12 16h.01" />
                    </svg>
                    <div class="flex-1">
                        <h2 class="mb-1 font-semibold">S'ha produït un error</h2>
                        <p class="text-sm opacity-80"><?php echo htmlspecialchars($error) ?></p>
                    </div>
                    <form method="dialog">
                        <button type="submit" aria-label="Tancar"
                            class="cursor-pointer rounded-lg px-2 py-1 text-lg leading-none transition hover:bg-[var(--color-bone)]">✕</button>
                    </form>
                </div>
            </dialog>
        <?php endif; ?>
        <!-- [/BACKEND] -->

        <div class="grupbts">
            <!-- [BACKEND] afegit id="arxiuCrear" perquè modal.js obri el diàleg -->
            <button type="button" id="arxiuCrear" class="btn-crear" aria-label="Crear document">
                Crear
                <svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="#F4F0EB"
                    stroke="#000" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M8 16h28v44H8z" />
                    <path d="M14 12h28v44H14z" />
                    <path d="M20 8h22l12 12v36H20z" />
                    <path d="M42 8v12h12" fill="none" />
                    <path d="M26 30h20M26 36h20M26 42h20M26 48h20" fill="none" />
                </svg>
            </button>

            <!-- [BACKEND] Diàleg per crear document (el de la vista antiga) -->
            <dialog id="modal-crear"
                class="fixed inset-0 m-auto h-fit min-w-85 rounded-[30px] border-2 border-bone bg-parchment p-6 text-deep-mocha backdrop:bg-deep-mocha/50">
                <form method="post" action="/Practicas/Backend/pt04_Darwin_Biag/app/controller/createdocuments.php" class="flex flex-col gap-4">
                    <h2 class="text-2xl">Nou document</h2>
                    <input type="text" name="nomDoc" placeholder="Nom del document" required
                        class="rounded-[30px] bg-bone px-4 py-3 outline-none focus:outline-2 focus:outline-deep-mocha">
                    <div class="flex justify-end gap-2">
                        <button type="button" id="btn-cancelar"
                            class="cursor-pointer rounded-[30px] bg-bone px-5 py-2 text-deep-mocha">Cancel·lar</button>
                        <button type="submit" name="enviarDoc"
                            class="cursor-pointer rounded-[30px] bg-deep-mocha px-5 py-2 text-parchment">Crear</button>
                    </div>
                </form>
            </dialog>
            <!-- [/BACKEND] -->
        </div>

        <section class="contenidor_ext" aria-labelledby="titolInici">
            <header class="barraInterior">
                <!-- [BACKEND] afegit el h1 al qual apunta aria-labelledby="titolInici" -->
                <h1 id="titolInici">Inici</h1>

                <search>
                    <!-- Cerca: de moment només visual -->
                    <form class="grupbts" action="<?php echo htmlspecialchars($base) ?>" method="get">
                        <input type="search" name="q" placeholder="Cercar" aria-label="Cercar documents">
                        <button type="submit" aria-label="Confirma cerca">
                            <svg id="lupa" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="#F4F0EB"
                                stroke="#000" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true" focusable="false">
                                <circle cx="38" cy="26" r="18" />
                                <circle cx="38" cy="26" r="12" fill="none" />
                                <path d="M25 39L8 56" fill="none" stroke-width="6" />
                                <path d="M25 39L8 56" fill="none" stroke="#F4F0EB" stroke-width="2" />
                            </svg>
                        </button>
                    </form>
                </search>
            </header>

            <div id="scroll">
                <ul id="TarjetaAfegir" class="ordenarGrid">

                    <!-- [BACKEND] Targetes amb els documents de la BD (abans les creava tarjeta.js) -->
                    <?php if (empty($docs)): ?>
                        <li>No tens cap document.</li>
                    <?php endif; ?>

                    <?php foreach ($docs as $doc): ?>
                        <li class="tarjeta">
                            <!-- [BACKEND] <a> en lloc de <button>: porta a l'editor.
                                 Les classes d'aquí copien les de ".tarjeta button" -->
                            <a href="/Practicas/Backend/pt04_Darwin_Biag/app/controller/documents.php?id=<?php echo (int)$doc->getIdDocument() ?>"
                                class="block w-full text-left focus-visible:outline-[#B0B0B0] focus-visible:outline-4 focus-visible:outline-offset-2">
                                <span class="tarjeta-icona">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="#F4F0EB" stroke="#000"
                                        stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M8 16h28v44H8z" />
                                        <path d="M14 12h28v44H14z" />
                                        <path d="M20 8h22l12 12v36H20z" />
                                        <path d="M42 8v12h12" fill="none" />
                                        <path d="M26 30h20M26 36h20M26 42h20M26 48h20" fill="none" />
                                    </svg>
                                </span>
                                <span class="tarjeta-nom"><?php echo htmlspecialchars($doc->getTitol() !== '' ? $doc->getTitol() : 'Document sense títol') ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                    <!-- [/BACKEND] -->

                </ul>
            </div>
        </section>

        <!-- [BACKEND] Formulari ocult: els dos <select> s'hi connecten amb form="formPaginacio".
             Així no cal embolicar-los i no es toca el disseny de .controlsPaginacio -->
        <form id="formPaginacio" class="hidden" method="get" action="<?php echo htmlspecialchars($base) ?>">
            <input type="hidden" name="numPag" value="1">
        </form>
        <!-- [/BACKEND] -->

        <section class="controlsPaginacio">

            <!-- Elements per pàgina -->
            <div class="elementsPagina">
                <label for="quantitatPagina">Elements per pàgina</label>

                <div class="casellaSelect">
                    <!-- [BACKEND] name="limit" (el que llegeix el controlador), form i onchange -->
                    <select id="quantitatPagina" name="limit" form="formPaginacio" onchange="this.form.submit()">
                        <?php foreach ($numeros as $opt): ?>
                            <option value="<?php echo $opt ?>" <?php echo (int)$quantitatPagina === $opt ? 'selected' : '' ?>><?php echo $opt ?></option>
                        <?php endforeach; ?>
                    </select>

                    <svg class="fletxaSelect" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
                        aria-hidden="true" focusable="false">
                        <path d="M40 150l216 216 216-216" fill="none" stroke="#4A3B32" stroke-width="80"
                            stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
            </div>

            <!-- Ordenar -->
            <div class="ordenar">
                <label for="ordenar">Ordenar</label>
                <!-- [BACKEND] name="ordre" (el que llegeix el controlador), opcions de ORDRES -->
                <select id="ordenar" name="ordre" form="formPaginacio" onchange="this.form.submit()">
                    <?php foreach (ORDRES as $valor => $text): ?>
                        <option value="<?php echo $valor ?>" <?php echo $ordreActual === $valor ? 'selected' : '' ?>><?php echo $text ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Paginació -->
            <nav class="paginacio" aria-label="Paginació">
                <ul>
                    <!-- [BACKEND] Anterior: enllaç si n'hi ha, botó desactivat si no -->
                    <li>
                        <?php if ($npage > 1): ?>
                            <a href="<?php echo $base ?>?numPag=<?php echo $npage - 1 ?><?php echo $extra ?>" class="btnPagina" aria-label="Pàgina anterior">&lsaquo;</a>
                        <?php else: ?>
                            <button type="button" class="btnPagina" aria-label="Pàgina anterior" disabled>&lsaquo;</button>
                        <?php endif; ?>
                    </li>

                    <!-- [BACKEND] Números de pàgina -->
                    <?php for ($i = $desde; $i <= $fins; $i++): ?>
                        <li>
                            <a href="<?php echo $base ?>?numPag=<?php echo $i ?><?php echo $extra ?>" class="btnPagina"
                                <?php echo $i === (int)$npage ? 'aria-current="page"' : '' ?>
                                aria-label="Pàgina <?php echo $i ?>"><?php echo $i ?></a>
                        </li>
                    <?php endfor; ?>

                    <!-- [BACKEND] Següent -->
                    <li>
                        <?php if ($npage < $nPages): ?>
                            <a href="<?php echo $base ?>?numPag=<?php echo $npage + 1 ?><?php echo $extra ?>" class="btnPagina" aria-label="Pàgina següent">&rsaquo;</a>
                        <?php else: ?>
                            <button type="button" class="btnPagina" aria-label="Pàgina següent" disabled>&rsaquo;</button>
                        <?php endif; ?>
                    </li>
                    <!-- [/BACKEND] -->
                </ul>
            </nav>
        </section>

    </main>

    <footer>
        <p>© 2026 WinDocs · Privacitat · Contacte</p>
    </footer>
</body>

</html>
