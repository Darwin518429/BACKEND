<?php

/** @var Document $doc */
/** @var string|null $error */
?>
<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editor de documents</title>

    <!-- Tailwind CSS 4 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="/Practicas/Backend/pt04_Darwin_Biag/public/js/editor.js"></script>
    <!-- CSS global -->
    <link href="/Practicas/Backend/pt04_Darwin_Biag/public/css/global.css" rel="stylesheet" />
        <script defer  src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>

<body>

    <?php
    $components = ['notificacions', 'idioma', 'usuari'];
    include __DIR__ . "/../layout/headerOriginal.php";
    ?>
    
      <?php
    
    include __DIR__ . "/../layout/notificacions.php";
    ?>
    <main class="mx-auto w-full max-w-7xl px-6 py-8">

        <?php if (!empty($error)): ?>
            <p class="mb-6 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
                <?php echo  htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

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
        <div class="grid grid-cols-1 gap-6">


            <!-- Editor: TOT dins del form perquè s'enviï títol, contingut i id -->
            <form id="form-doc" method="POST" action=""
                class="min-w-0 overflow-hidden rounded-2xl border border-[var(--color-deep-mocha)]/15 bg-white shadow-sm">

                <!-- Id del document (per saber quin actualitzar) -->
                <input type="hidden" name="id" value="<?php echo $doc->getIdDocument() ?>">

                <!-- Camp ocult per al contingut: més endavant el JS hi copiarà l'HTML del div -->
                <input type="hidden" name="textEdit" id="textEdit">

                <!-- Capçalera -->
                <div class="flex flex-col gap-4 border-b border-[var(--color-deep-mocha)]/15 p-5 sm:flex-row sm:items-center sm:justify-between">

                    <input
                        class="min-w-0 flex-1 rounded-lg border border-transparent bg-transparent px-3 py-2 text-xl font-semibold outline-none transition focus:border-[var(--color-deep-mocha)]/30 focus:bg-[var(--color-parchment)]"
                        type="text"
                        name="nom"
                        value="<?php echo  htmlspecialchars($doc->getTitol()) ?>"
                        aria-label="Nom del document"
                        required
                        placeholder="Titol">

                    <div class="flex flex-wrap gap-2">

                        <!-- Tornar al home -->
                        <a href="/Practicas/Backend/pt04_Darwin_Biag/app/controller/homeLogin.php"
                            class="rounded-xl border border-[var(--color-deep-mocha)]/30 px-4 py-2 transition hover:bg-[var(--color-parchment)]">
                            ← Sortir
                        </a>

                        <button
                            class="rounded-xl bg-[var(--color-deep-mocha)] px-5 py-2 text-[var(--color-parchment)] transition hover:opacity-80"
                            type="submit" name="btn-esborrar">
                            Esborrar
                        </button>
                        <button
                            class="rounded-xl bg-[var(--color-deep-mocha)] px-5 py-2 text-[var(--color-parchment)] transition hover:opacity-80"
                            type="submit" name="btn-desar">
                            Desar
                        </button>

                        <label class="flex cursor-pointer items-center gap-3 select-none">
                            <input type="checkbox" name="public" value="1" class="peer sr-only"
                                <?php echo $doc->isPrivat() ? '' : 'checked' ?>>

                            <!-- Interruptor -->
                            <span class="relative h-6 w-11 rounded-full bg-[var(--color-deep-mocha)]/25 transition
                 peer-checked:bg-[var(--color-deep-mocha)]
                 after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow after:transition
                 peer-checked:after:translate-x-5"></span>

                            <!-- Text que canvia segons l'estat -->
                            <span class="text-sm font-medium peer-checked:hidden"> Privat</span>
                            <span class="hidden text-sm font-medium peer-checked:inline"> Públic</span>
                        </label>
                    </div>

                </div>


                <!-- Barra d'eines (data-cmd: ordre que aplicarà el JS més endavant) -->
                <div class="flex flex-wrap items-center gap-2 border-b border-[var(--color-deep-mocha)]/15 bg-[var(--color-parchment)] p-3"
                    aria-label="Barra d'eines">

                    <button class="rounded-lg border border-[var(--color-deep-mocha)]/20 bg-white px-4 py-2 transition hover:bg-[var(--color-bone)]"
                        type="button" title="Negreta" data-cmd="bold">
                        <strong>N</strong>
                    </button>

                    <button class="rounded-lg border border-[var(--color-deep-mocha)]/20 bg-white px-4 py-2 transition hover:bg-[var(--color-bone)]"
                        type="button" title="Cursiva" data-cmd="italic">
                        <em>C</em>
                    </button>

                    <button class="rounded-lg border border-[var(--color-deep-mocha)]/20 bg-white px-4 py-2 transition hover:bg-[var(--color-bone)]"
                        type="button" title="Subratllat" data-cmd="underline">
                        <u>S</u>
                    </button>

                    <span class="mx-1 h-7 w-px bg-[var(--color-deep-mocha)]/20"></span>


                    <button type="button" data-cmd="justifyLeft" title="Esquerra" class="rounded-lg border border-[var(--color-deep-mocha)]/20 bg-white px-4 py-2 hover:bg-[var(--color-bone)]">Esq</button>
                    <button type="button" data-cmd="justifyCenter" title="Centre" class="rounded-lg border border-[var(--color-deep-mocha)]/20 bg-white px-4 py-2 hover:bg-[var(--color-bone)]">Cen</button>
                    <button type="button" data-cmd="justifyRight" title="Dreta" class="rounded-lg border border-[var(--color-deep-mocha)]/20 bg-white px-4 py-2 hover:bg-[var(--color-bone)]">Dre</button>

                    <span class="mx-1 h-7 w-px bg-[var(--color-deep-mocha)]/20"></span>

                    <button class="rounded-lg border border-[var(--color-deep-mocha)]/20 bg-white px-4 py-2 transition hover:bg-[var(--color-bone)]"
                        type="button" title="Desfer" data-cmd="undo">
                        ↶
                    </button>

                    <button class="rounded-lg border border-[var(--color-deep-mocha)]/20 bg-white px-4 py-2 transition hover:bg-[var(--color-bone)]"
                        type="button" title="Refer" data-cmd="redo">
                        ↷
                    </button>

                </div>

                <!-- Zona d'escriptura -->
                <div class="bg-[var(--color-bone)]/50 p-4 sm:p-8">
                    <div id="editor" contenteditable="true"
                        data-placeholder="Comença a escriure aquí..."
                        class="mx-auto block min-h-[550px] w-full max-w-4xl bg-white p-8 text-base leading-8 text-[var(--color-deep-mocha)] shadow-sm outline-none sm:p-12"><?php echo $doc->getContingut() ?></div>
                </div>

                <!-- Informació -->
                <div class="flex justify-between gap-4 border-t border-[var(--color-deep-mocha)]/15 px-5 py-3 text-xs opacity-60">
                    <span>Document de text</span>
                    <span>Document</span>
                </div>

            </form>

        </div>

    </main>

    <footer>
        WinDocs · Editor de text
    </footer>


</body>

</html>