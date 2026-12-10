<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil</title>
    <link href="/Practicas/Backend/pt04_Darwin_Biag/public/css/global.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>

    <?php include __DIR__ . "/../layout/header.php"; ?>

    <main class="mx-auto w-full max-w-2xl px-6 py-10 text-[var(--color-deep-mocha)]">

        <!-- Títol -->
        <section class="mb-8 flex items-center justify-between gap-4">
            <div>
                <h1 class="mb-1 text-3xl font-semibold">Perfil</h1>
                <p class="opacity-70">Canvia les teves dades i la teva contrasenya.</p>
            </div>

            <a href="/Practicas/Backend/pt04_Darwin_Biag/app/controller/homeLogin.php"
                class="rounded-[30px] border border-[var(--color-deep-mocha)]/30 px-5 py-2 transition hover:bg-[var(--color-bone)]">
                ← Tornar
            </a>
        </section>

        <!-- Targeta: DADES PERSONALS -->
        <section class="overflow-hidden rounded-[30px] border-2 border-[var(--color-bone)] bg-[var(--color-parchment)] shadow-sm">

            <!-- Capçalera de la targeta (mateix color que la barra del home) -->
            <header class="flex items-center gap-4 bg-[var(--color-deep-mocha)] px-6 py-5 text-[var(--color-parchment)]">
                <!-- Avatar amb la inicial -->
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-[var(--color-parchment)] text-2xl font-semibold text-[var(--color-deep-mocha)]">
                    D
                </div>
                <div>
                    <p class="text-lg font-semibold">Darwin Biag</p>
                    <p class="text-sm opacity-80">darwin@mail.com</p>
                </div>
            </header>

            <!-- Formulari -->
            <form method="post" action="" class="flex flex-col gap-5 p-6">

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <!-- Nom -->
                    <div class="flex flex-col gap-1.5">
                        <label for="nom" class="text-sm font-medium">Nom</label>
                        <input id="nom" name="nom" type="text" value="Darwin"
                            class="w-full rounded-[30px] border border-[var(--color-deep-mocha)]/15 bg-[var(--color-bone)] px-4 py-3 text-left outline-none transition focus:border-[var(--color-deep-mocha)] focus:bg-white">
                    </div>

                    <!-- Cognom -->
                    <div class="flex flex-col gap-1.5">
                        <label for="cognom" class="text-sm font-medium">Cognom</label>
                        <input id="cognom" name="cognom" type="text" value="Biag"
                            class="w-full rounded-[30px] border border-[var(--color-deep-mocha)]/15 bg-[var(--color-bone)] px-4 py-3 text-left outline-none transition focus:border-[var(--color-deep-mocha)] focus:bg-white">
                    </div>
                </div>

                <!-- Correu -->
                <div class="flex flex-col gap-1.5">
                    <label for="email" class="text-sm font-medium">Correu electrònic</label>
                    <input id="email" name="email" type="email" value="darwin@mail.com"
                        class="w-full rounded-[30px] border border-[var(--color-deep-mocha)]/15 bg-[var(--color-bone)] px-4 py-3 text-left outline-none transition focus:border-[var(--color-deep-mocha)] focus:bg-white">
                    <!-- Exemple de missatge d'error sota el camp -->
                    <p class="hidden px-4 text-sm text-red-600">L'email no és vàlid</p>
                </div>

                <!-- Botons -->
                <div class="mt-2 flex justify-end gap-2">
                    <a href="/Practicas/Backend/pt04_Darwin_Biag/app/controller/homeLogin.php"
                        class="rounded-[30px] bg-[var(--color-bone)] px-5 py-2 text-[var(--color-deep-mocha)] transition hover:opacity-80">
                        Cancel·lar
                    </a>
                    <button type="submit" name="btn-perfil"
                        class="cursor-pointer rounded-[30px] bg-[var(--color-deep-mocha)] px-5 py-2 text-[var(--color-parchment)] transition hover:opacity-80">
                        Desar canvis
                    </button>
                </div>

            </form>
        </section>


        <!-- Targeta: CONTRASENYA -->
        <section class="mt-8 overflow-hidden rounded-[30px] border-2 border-[var(--color-bone)] bg-[var(--color-parchment)] shadow-sm">

            <!-- Capçalera de la targeta -->
            <header class="flex items-center gap-4 bg-[var(--color-deep-mocha)] px-6 py-5 text-[var(--color-parchment)]">
                <!-- Icona de cadenat -->
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-[var(--color-parchment)] text-[var(--color-deep-mocha)]">
                    <svg class="h-7 w-7" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="11" width="16" height="10" rx="2" />
                        <path d="M8 11V7a4 4 0 0 1 8 0v4" />
                    </svg>
                </div>
                <div>
                    <p class="text-lg font-semibold">Contrasenya</p>
                    <p class="text-sm opacity-80">Mínim 8 caràcters</p>
                </div>
            </header>

            <!-- Formulari -->
            <form method="post" action="" class="flex flex-col gap-5 p-6">

                <!-- Contrasenya actual -->
                <div class="flex flex-col gap-1.5">
                    <label for="pass_actual" class="text-sm font-medium">Contrasenya actual</label>
                    <input id="pass_actual" name="pass_actual" type="password" autocomplete="current-password"
                        class="w-full rounded-[30px] border border-[var(--color-deep-mocha)]/15 bg-[var(--color-bone)] px-4 py-3 text-left outline-none transition focus:border-[var(--color-deep-mocha)] focus:bg-white">
                    <!-- Exemple d'error -->
                    <p class="hidden px-4 text-sm text-red-600">La contrasenya actual no és correcta</p>
                </div>

                <!-- Separador -->
                <hr class="border-[var(--color-deep-mocha)]/10">

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <!-- Nova contrasenya -->
                    <div class="flex flex-col gap-1.5">
                        <label for="pass_nova" class="text-sm font-medium">Nova contrasenya</label>
                        <input id="pass_nova" name="pass_nova" type="password" autocomplete="new-password"
                            class="w-full rounded-[30px] border border-[var(--color-deep-mocha)]/15 bg-[var(--color-bone)] px-4 py-3 text-left outline-none transition focus:border-[var(--color-deep-mocha)] focus:bg-white">
                        <p class="hidden px-4 text-sm text-red-600">Mínim 8 caràcters</p>
                    </div>

                    <!-- Repetir nova contrasenya -->
                    <div class="flex flex-col gap-1.5">
                        <label for="pass_nova_2" class="text-sm font-medium">Repetir nova contrasenya</label>
                        <input id="pass_nova_2" name="pass_nova_2" type="password" autocomplete="new-password"
                            class="w-full rounded-[30px] border border-[var(--color-deep-mocha)]/15 bg-[var(--color-bone)] px-4 py-3 text-left outline-none transition focus:border-[var(--color-deep-mocha)] focus:bg-white">
                        <p class="hidden px-4 text-sm text-red-600">No són la mateixa contrasenya</p>
                    </div>
                </div>

                <!-- Botons -->
                <div class="mt-2 flex justify-end gap-2">
                    <a href="/Practicas/Backend/pt04_Darwin_Biag/app/controller/homeLogin.php"
                        class="rounded-[30px] bg-[var(--color-bone)] px-5 py-2 text-[var(--color-deep-mocha)] transition hover:opacity-80">
                        Cancel·lar
                    </a>
                    <button type="submit" name="btn-pass"
                        class="cursor-pointer rounded-[30px] bg-[var(--color-deep-mocha)] px-5 py-2 text-[var(--color-parchment)] transition hover:opacity-80">
                        Canviar contrasenya
                    </button>
                </div>

            </form>
        </section>

    </main>

    <footer>
        <p>© 2026 WinDocs · Privacitat · Contacte</p>
    </footer>

</body>
</html>