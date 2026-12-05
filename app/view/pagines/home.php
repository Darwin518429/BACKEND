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
            <span class="inline-flex h-9 min-w-9 items-center justify-center rounded-[10px] bg-[var(--color-parchment)] px-2.5 font-medium text-[var(--color-deep-mocha)] opacity-35 pointer-events-none">‹</span>

            <a href="#" aria-current="page"
               class="inline-flex h-9 min-w-9 items-center justify-center rounded-[10px] bg-[var(--color-bone)] px-2.5 font-bold text-[var(--color-deep-mocha)] no-underline outline-2 outline-[var(--color-parchment)]">1</a>

            <a href="#"
               class="inline-flex h-9 min-w-9 items-center justify-center rounded-[10px] bg-[var(--color-parchment)] px-2.5 font-medium text-[var(--color-deep-mocha)] no-underline transition hover:bg-[var(--color-bone)] active:scale-95">2</a>

            <a href="#"
               class="inline-flex h-9 min-w-9 items-center justify-center rounded-[10px] bg-[var(--color-parchment)] px-2.5 font-medium text-[var(--color-deep-mocha)] no-underline transition hover:bg-[var(--color-bone)] active:scale-95">3</a>

            <a href="#" aria-label="Pàgina següent"
               class="inline-flex h-9 min-w-9 items-center justify-center rounded-[10px] bg-[var(--color-parchment)] px-2.5 font-medium text-[var(--color-deep-mocha)] no-underline transition hover:bg-[var(--color-bone)] active:scale-95">›</a>
        </nav>

        <!-- Separador -->
        <span class="hidden h-6 w-px bg-[var(--color-parchment)] opacity-30 md:block"></span>

        <!-- Documents per pàgina -->
        <div class="flex items-center gap-1.5">
            <span class="mr-1 text-sm text-[var(--color-parchment)] opacity-85">Mostrar</span>

            <a href="#"
               class="inline-flex h-9 min-w-9 items-center justify-center rounded-[10px] bg-[var(--color-parchment)] px-2.5 font-medium text-[var(--color-deep-mocha)] no-underline transition hover:bg-[var(--color-bone)] active:scale-95">6</a>

            <a href="#" aria-current="true"
               class="inline-flex h-9 min-w-9 items-center justify-center rounded-[10px] bg-[var(--color-bone)] px-2.5 font-bold text-[var(--color-deep-mocha)] no-underline outline-2 outline-[var(--color-parchment)]">12</a>

            <a href="#"
               class="inline-flex h-9 min-w-9 items-center justify-center rounded-[10px] bg-[var(--color-parchment)] px-2.5 font-medium text-[var(--color-deep-mocha)] no-underline transition hover:bg-[var(--color-bone)] active:scale-95">24</a>
        </div>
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
                    <?php endif; ?>








                </div>



            </div>

    </main>
    <footer>
        <p>© 2026 WinDocs · Privacitat · Contacte</p>

    </footer>
</body>

</html>