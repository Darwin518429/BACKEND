<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editor de documents</title>

    <!-- Tailwind CSS 4 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <!-- CSS global -->
    <link href="/Practicas/Backend/pt04_Darwin_Biag/public/css/global.css" rel="stylesheet">
</head>

<body>

    <?php include __DIR__ . "/../layout/header.php"; ?>

    <main class="mx-auto w-full max-w-7xl px-6 py-8">

        <!-- Títol -->
        <section class="mb-8">
            <h1 class="mb-2 text-3xl font-semibold">
                Editor de documents
            </h1>

            <p class="opacity-70">
                Crea i edita els teus documents de text.
            </p>
        </section>

        <!-- Espai de treball -->
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-[260px_minmax(0,1fr)]">

            <!-- Barra lateral -->
            <aside class="h-fit rounded-2xl bg-[var(--color-bone)] p-5">

                <h2 class="mb-5 text-xl font-semibold">
                    Els meus documents
                </h2>

                <button
                    class="mb-5 w-full rounded-xl bg-[var(--color-deep-mocha)] px-4 py-3 text-[var(--color-parchment)] transition hover:opacity-80"
                    type="button"
                >
                    + Document nou
                </button>

                <!-- Documents -->
                <div class="flex flex-col gap-2">

                    <div class="cursor-pointer rounded-xl border border-[var(--color-deep-mocha)]/20 bg-[var(--color-parchment)] p-3 font-medium">
                        📄 Document sense títol
                    </div>

                    <div class="cursor-pointer rounded-xl p-3 transition hover:bg-[var(--color-parchment)]">
                        📄 Apunts de classe
                    </div>

                    <div class="cursor-pointer rounded-xl p-3 transition hover:bg-[var(--color-parchment)]">
                        📄 Treball de PHP
                    </div>

                </div>

            </aside>

            <!-- Editor -->
            <section class="min-w-0 overflow-hidden rounded-2xl border border-[var(--color-deep-mocha)]/15 bg-white shadow-sm">

                <!-- Capçalera -->
                <div class="flex flex-col gap-4 border-b border-[var(--color-deep-mocha)]/15 p-5 sm:flex-row sm:items-center sm:justify-between">

                    <input
                        class="min-w-0 flex-1 rounded-lg border border-transparent bg-transparent px-3 py-2 text-xl font-semibold outline-none transition focus:border-[var(--color-deep-mocha)]/30 focus:bg-[var(--color-parchment)]"
                        type="text"
                        name="nom"
                        value="Document sense títol"
                        aria-label="Nom del document"
                    >

                    <div class="flex flex-wrap gap-2">

                        <button
                            class="rounded-xl border border-[var(--color-deep-mocha)]/30 px-4 py-2 transition hover:bg-[var(--color-parchment)]"
                            type="button"
                        >
                            Descarregar
                        </button>

                        <button
                            class="rounded-xl bg-[var(--color-deep-mocha)] px-5 py-2 text-[var(--color-parchment)] transition hover:opacity-80"
                            type="button"
                        >
                            Desar
                        </button>

                    </div>

                </div>

                <!-- Barra d'eines -->
                <div class="flex flex-wrap items-center gap-2 border-b border-[var(--color-deep-mocha)]/15 bg-[var(--color-parchment)] p-3"
                    aria-label="Barra d'eines">

                    <button class="rounded-lg border border-[var(--color-deep-mocha)]/20 bg-white px-4 py-2 transition hover:bg-[var(--color-bone)]"
                        type="button" title="Negreta">
                        <strong>N</strong>
                    </button>

                    <button class="rounded-lg border border-[var(--color-deep-mocha)]/20 bg-white px-4 py-2 transition hover:bg-[var(--color-bone)]"
                        type="button" title="Cursiva">
                        <em>C</em>
                    </button>

                    <button class="rounded-lg border border-[var(--color-deep-mocha)]/20 bg-white px-4 py-2 transition hover:bg-[var(--color-bone)]"
                        type="button" title="Subratllat">
                        <u>S</u>
                    </button>

                    <span class="mx-1 h-7 w-px bg-[var(--color-deep-mocha)]/20"></span>

                    <button class="rounded-lg border border-[var(--color-deep-mocha)]/20 bg-white px-4 py-2 transition hover:bg-[var(--color-bone)]"
                        type="button" title="Alinear a l'esquerra">
                        ☰
                    </button>

                    <button class="rounded-lg border border-[var(--color-deep-mocha)]/20 bg-white px-4 py-2 transition hover:bg-[var(--color-bone)]"
                        type="button" title="Llista">
                        ☷
                    </button>

                    <span class="mx-1 h-7 w-px bg-[var(--color-deep-mocha)]/20"></span>

                    <button class="rounded-lg border border-[var(--color-deep-mocha)]/20 bg-white px-4 py-2 transition hover:bg-[var(--color-bone)]"
                        type="button" title="Desfer">
                        ↶
                    </button>

                    <button class="rounded-lg border border-[var(--color-deep-mocha)]/20 bg-white px-4 py-2 transition hover:bg-[var(--color-bone)]"
                        type="button" title="Refer">
                        ↷
                    </button>

                </div>

                <!-- Zona d'escriptura -->
                <div class="bg-[var(--color-bone)]/50 p-4 sm:p-8">

                    <textarea
                        class="mx-auto block min-h-[550px] w-full max-w-4xl resize-y bg-white p-8 text-base leading-8 text-[var(--color-deep-mocha)] shadow-sm outline-none sm:p-12"
                        name="contingut"
                        placeholder="Comença a escriure aquí..."
                        aria-label="Contingut del document"
                    >El meu primer document

Aquest és un exemple de com es veurà l'àrea d'escriptura del teu editor.

Pots escriure aquí el contingut dels teus documents i utilitzar la barra d'eines superior per a les accions d'edició.</textarea>

                </div>

                <!-- Informació -->
                <div class="flex justify-between gap-4 border-t border-[var(--color-deep-mocha)]/15 px-5 py-3 text-xs opacity-60">

                    <span>Document de text</span>

                    <span>Sense desar</span>

                </div>

            </section>

        </div>

    </main>

    <footer>
        WinDocs · Editor de text
    </footer>

</body>
</html>