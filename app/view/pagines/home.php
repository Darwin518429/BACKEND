<?php

/** @var array $docs */
/** @var int $napages*/
/** @var int $nPages */
/** @var string   $contingut_Pagina*/
/** @var array  $numeros*/


$base = '/Practicas/Backend/pt04_Darwin_Biag/app/controller/homeLogin.php';

/*      LO DE ANTES PAR AMOSTRAR TODO 
  <?php if (empty($docs)): ?>
                        <p>No tens documents.</p>
                   
                        
                   
                   
                        <?php else: ?>
                        <!-- Le pides un foreach  -->
                        <?php foreach ($docs as $doc): ?>
                            <!-- tarjeta -->
                            <a class="tarjeta" href="/Practicas/Backend/pt04_Darwin_Biag/app/controller/documents.php?id=<?php echo  (int)$doc['id_document'] ?>">
                                <div class="tarjeta-icona">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="#F4F0EB" stroke="#000"
                                        stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M8 16h28v44H8z" />
                                        <path d="M14 12h28v44H14z" />
                                        <path d="M20 8h22l12 12v36H20z" />
                                        <path d="M42 8v12h12" fill="none" />
                                        <path d="M26 30h20M26 36h20M26 42h20M26 48h20" fill="none" />
                                    </svg>
                                </div>
                                <div class="tarjeta-nom"><?php echo  htmlspecialchars($doc['titol'] !== '' ? $doc['titol'] : 'Document sense títol') ?>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>*/

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel</title>
    <link href="/Practicas/Backend/pt04_Darwin_Biag/public/css/global.css" rel="stylesheet">
    <link href="/Practicas/Backend/pt04_Darwin_Biag/public/css/index.css" rel="stylesheet">
    <script defer src="/Practicas/Backend/pt04_Darwin_Biag/public/js/modal.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>

    <?php include __DIR__ . "/../layout/header.php"; ?>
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
                <p class="text-sm opacity-80"><?php echo  htmlspecialchars($error) ?></p>
            </div>

            <!-- Tancar (sense JS) -->
            <form method="dialog">
                <button type="submit" aria-label="Tancar"
                    class="cursor-pointer rounded-lg px-2 py-1 text-lg leading-none transition hover:bg-[var(--color-bone)]">✕</button>
            </form>
        </div>

    </dialog>
<?php endif; ?>
        <div>
            <h3>BENVINGUT <?php echo htmlspecialchars($nomUser  ?? "Error") ?></h1>
        </div>
        <div class="grupbts">

            <button id="arxiuCrear" class="btn-crear"> Crear <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="#F4F0EB"
                    stroke="#000" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M8 16h28v44H8z" />
                    <path d="M14 12h28v44H14z" />
                    <path d="M20 8h22l12 12v36H20z" />
                    <path d="M42 8v12h12" fill="none" />
                    <path d="M26 30h20M26 36h20M26 42h20M26 48h20" fill="none" />
                </svg></button>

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

        </div>




        <div class="contenidor_ext">

            <header class="barraInterior">

                <div class="flex flex-wrap items-center gap-6">
                    <h3>Inici</h3>

                    <!-- Paginació -->
                    <nav class="flex items-center gap-1.5" aria-label="Paginació">
                        <?php if ($npage > 1): ?>
                            <a href="<?php echo $base ?>?numPag=<?php echo $npage - 1 ?>&limit=<?= $quantitatPagina ?>"
                                aria-label="Pàgina següent"
                                class="inline-flex h-9 min-w-9 items-center justify-center rounded-[10px] bg-[var(--color-parchment)] px-2.5 font-medium text-[var(--color-deep-mocha)] no-underline transition hover:bg-[var(--color-bone)] active:scale-95">Anterior</a>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $nPages; $i++): ?>

<a href="<?= $base ?>?numPag=<?= $i ?>&limit=<?= $quantitatPagina ?>"
    <?= $i === (int)$npage ? 'aria-current="page"' : '' ?>
    aria-label="Pàgina <?= $i ?>"
    class="inline-flex h-9 min-w-9 items-center justify-center rounded-[10px] bg-[var(--color-parchment)] px-2.5 font-medium text-[var(--color-deep-mocha)] no-underline transition hover:bg-[var(--color-bone)] active:scale-95
           aria-[current=page]:bg-transparent aria-[current=page]:text-[var(--color-parchment)] aria-[current=page]:font-bold aria-[current=page]:ring-2 aria-[current=page]:ring-[var(--color-parchment)] aria-[current=page]:pointer-events-none"><?= $i ?></a>

                        <?php endfor; ?>

                        <?php if ($npage < $nPages): ?>
                            <a
                                aria-label="Pàgina següent"
                                class="inline-flex h-9 min-w-9 items-center justify-center rounded-[10px] bg-[var(--color-parchment)] px-2.5 font-medium text-[var(--color-deep-mocha)] no-underline transition hover:bg-[var(--color-bone)] active:scale-95"
                                href="<?= $base ?>?numPag=<?= $npage + 1 ?>&limit=<?= $quantitatPagina ?>">Següent</a>
                        <?php endif; ?>
                    </nav>

                    <!-- Separador -->
                    <span class="hidden h-6 w-px bg-[var(--color-parchment)] opacity-30 md:block"></span>

                    <!-- Documents per pàgina -->
                    <div class="flex items-center gap-1.5">
                        <span class="mr-1 text-sm text-[var(--color-parchment)] opacity-85">Mostrar</span>

                    </div>

                    <form action="<?php echo htmlspecialchars($base) ?>" method="get" class="flex items-center gap-2">
                        <input type="hidden" name="numPag" value="1">

                        <label for="limit" class="text-sm text-[var(--color-parchment)] opacity-85">
                            Resultats:
                        </label>

                        <div class="relative">
                            <select id="limit" name="limit" onchange="this.form.submit()"
                                class="h-9 cursor-pointer appearance-none rounded-[10px] bg-[var(--color-parchment)] pl-3 pr-8 font-medium text-[var(--color-deep-mocha)] outline-none transition hover:bg-[var(--color-bone)] focus:outline-2 focus:outline-[var(--color-bone)]">
                                
                                <?php foreach ($numeros as $opt): ?>
                                    <option value="<?php echo $opt ?>" <?php echo  (int)$quantitatPagina === $opt ? 'selected' : '' ?>><?php echo $opt ?? 'Error' ?></option>
                                <?php endforeach; ?>
                            </select>

                            <!-- Fletxa del select -->
                            <svg class="pointer-events-none absolute right-2.5 top-1/2 h-3 w-3 -translate-y-1/2 text-[var(--color-deep-mocha)]"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 12 8" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 1.5l5 5 5-5" />
                            </svg>
                        </div>
                    </form>
                </div>

                <div class="grupbts">
                    <input type="text">
                    <button>
                        <!-- tu svg de la lupa -->
                    </button>
                </div>

            </header>
            <div id="scroll">
                <div class="ordenarGrid">
                    <!-- TARJETAS  EQUIVALE COMO UN IF Y ELSE -->
                                    
                    
                    <?php foreach ($docs as $doc): ?>
                        <a class='tarjeta' href='/Practicas/Backend/pt04_Darwin_Biag/app/controller/documents.php?id=<?php echo  (int)$doc->getIdDocument() ?>'>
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
                            <div class='tarjeta-nom'><?php echo  htmlspecialchars($doc->getTitol() !== '' ? $doc->getTitol(): 'Document sense títol') ?>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>



            </div>

    </main>
    <footer>
        <p>© 2026 WinDocs · Privacitat · Contacte</p>

    </footer>
</body>

</html>