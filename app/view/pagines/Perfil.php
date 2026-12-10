<?php

/** @var Usuari $usuari */
/** @var array $errors */
/** @var string|null $missatge */
/** @var string|null $error */
/** @var string $url */
?>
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

    <?php
    $components = ['notificacions', 'idioma', 'usuari'];
    include __DIR__ . "/../layout/headerOriginal.php";
    ?>

    <!-- Avís d'èxit -->
    <?php if (!empty($missatge)): ?>
        <dialog open
            class="fixed inset-x-0 top-6 z-50 mx-auto w-fit max-w-md rounded-[20px] border-2 border-green-300 bg-[var(--color-parchment)] p-5 text-[var(--color-deep-mocha)] shadow-lg">
            <div class="flex items-center gap-4">
                <p class="flex-1 text-sm"><?php echo htmlspecialchars($missatge) ?></p>
                <form method="dialog">
                    <button type="submit" aria-label="Tancar"
                        class="cursor-pointer rounded-lg px-2 py-1 text-lg leading-none transition hover:bg-[var(--color-bone)]">✕</button>
                </form>
            </div>
        </dialog>
    <?php endif; ?>

    <!-- Avís d'error general -->
    <?php if (!empty($error)): ?>
        <dialog open
            class="fixed inset-x-0 top-6 z-50 mx-auto w-fit max-w-md rounded-[20px] border-2 border-red-300 bg-[var(--color-parchment)] p-5 text-[var(--color-deep-mocha)] shadow-lg">
            <div class="flex items-start gap-4">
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
                    <?php echo htmlspecialchars(mb_strtoupper(mb_substr($usuari->getNom(), 0, 1))) ?>
                </div>
                <div>
                    <p class="text-lg font-semibold"><?php echo htmlspecialchars($usuari->getNom() . ' ' . $usuari->getCognom()) ?></p>
                    <p class="text-sm opacity-80"><?php echo htmlspecialchars($usuari->getEmail()) ?></p>
                </div>
            </header>

            <!-- Formulari -->
            <form method="post" action="<?php echo $url ?>" class="flex flex-col gap-5 p-6">

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <!-- Nom -->
                    <div class="flex flex-col gap-1.5">
                        <label for="nom" class="text-sm font-medium">Nom</label>
                        <input id="nom" name="nom" type="text" value="<?php echo htmlspecialchars($_POST['nom'] ?? $usuari->getNom()) ?>"
                            class="w-full rounded-[30px] border border-[var(--color-deep-mocha)]/15 bg-[var(--color-bone)] px-4 py-3 text-left outline-none transition focus:border-[var(--color-deep-mocha)] focus:bg-white">
                        <?php if (isset($errors['nom'])): ?>
                            <p class="px-4 text-sm text-red-600"><?php echo htmlspecialchars($errors['nom']) ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Cognom -->
                    <div class="flex flex-col gap-1.5">
                        <label for="cognom" class="text-sm font-medium">Cognom</label>
                        <input id="cognom" name="cognom" type="text" value="<?php echo htmlspecialchars($_POST['cognom'] ?? $usuari->getCognom()) ?>"
                            class="w-full rounded-[30px] border border-[var(--color-deep-mocha)]/15 bg-[var(--color-bone)] px-4 py-3 text-left outline-none transition focus:border-[var(--color-deep-mocha)] focus:bg-white">
                        <?php if (isset($errors['cognom'])): ?>
                            <p class="px-4 text-sm text-red-600"><?php echo htmlspecialchars($errors['cognom']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Correu -->
                <div class="flex flex-col gap-1.5">
                    <label for="email" class="text-sm font-medium">Correu electrònic</label>
                    <input id="email" name="email" type="email" value="<?php echo htmlspecialchars($_POST['email'] ?? $usuari->getEmail()) ?>"
                        class="w-full rounded-[30px] border border-[var(--color-deep-mocha)]/15 bg-[var(--color-bone)] px-4 py-3 text-left outline-none transition focus:border-[var(--color-deep-mocha)] focus:bg-white">
                    <?php if (isset($errors['email'])): ?>
                        <p class="px-4 text-sm text-red-600"><?php echo htmlspecialchars($errors['email']) ?></p>
                    <?php endif; ?>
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
            <form method="post" action="<?php echo $url ?>" class="flex flex-col gap-5 p-6">

                <!-- Contrasenya actual -->
                <div class="flex flex-col gap-1.5">
                    <label for="pass_actual" class="text-sm font-medium">Contrasenya actual</label>
                    <input id="pass_actual" name="pass_actual" type="password" autocomplete="current-password"
                        class="w-full rounded-[30px] border border-[var(--color-deep-mocha)]/15 bg-[var(--color-bone)] px-4 py-3 text-left outline-none transition focus:border-[var(--color-deep-mocha)] focus:bg-white">
                    <?php if (isset($errors['pass_actual'])): ?>
                        <p class="px-4 text-sm text-red-600"><?php echo htmlspecialchars($errors['pass_actual']) ?></p>
                    <?php endif; ?>
                </div>

                <!-- Separador -->
                <hr class="border-[var(--color-deep-mocha)]/10">

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <!-- Nova contrasenya -->
                    <div class="flex flex-col gap-1.5">
                        <label for="pass_nova" class="text-sm font-medium">Nova contrasenya</label>
                        <input id="pass_nova" name="pass_nova" type="password" autocomplete="new-password"
                            class="w-full rounded-[30px] border border-[var(--color-deep-mocha)]/15 bg-[var(--color-bone)] px-4 py-3 text-left outline-none transition focus:border-[var(--color-deep-mocha)] focus:bg-white">
                        <?php if (isset($errors['pass_nova'])): ?>
                            <p class="px-4 text-sm text-red-600"><?php echo htmlspecialchars($errors['pass_nova']) ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Repetir nova contrasenya -->
                    <div class="flex flex-col gap-1.5">
                        <label for="pass_nova_2" class="text-sm font-medium">Repetir nova contrasenya</label>
                        <input id="pass_nova_2" name="pass_nova_2" type="password" autocomplete="new-password"
                            class="w-full rounded-[30px] border border-[var(--color-deep-mocha)]/15 bg-[var(--color-bone)] px-4 py-3 text-left outline-none transition focus:border-[var(--color-deep-mocha)] focus:bg-white">
                        <?php if (isset($errors['pass_nova_2'])): ?>
                            <p class="px-4 text-sm text-red-600"><?php echo htmlspecialchars($errors['pass_nova_2']) ?></p>
                        <?php endif; ?>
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