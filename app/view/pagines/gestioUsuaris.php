<?php
/* ============================================================
   VISTA GESTIONAR USUARIS (només admin)
   - El controlador (gestioUsuaris.php) ja ha comprovat que és admin.
   - La taula surt BUIDA: la omple el JS (public/js/gestioUsuaris.js)
     demanant els usuaris a l'API amb fetch.
   ============================================================ */
?>
<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar usuaris</title>
    <link href="/Practicas/Backend/pt04_Darwin_Biag/public/css/global.css" rel="stylesheet">
    <!-- Tailwind per a les classes d'aquesta pàgina (com a les altres pàgines del backend) -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <!-- Omple la taula i esborra usuaris -->
    <!-- 1r: jQuery (sense això, $ no existeix) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- 2n: el teu JS (fa servir $) -->
    <script defer src="/Practicas/Backend/pt04_Darwin_Biag/public/js/gestioUsuaris.js"></script>
</head>

<body>
    <?php
    $components = ['notificacions', 'idioma', 'usuari'];
    include __DIR__ . "/../layout/headerOriginal.php";
    ?>

    <main id="contingut" tabindex="-1" class="mx-auto w-full max-w-5xl p-4">

        <!-- Títol + tornar -->
        <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-[var(--color-deep-mocha)]">Gestionar usuaris</h1>
                <p class="mt-1 text-sm opacity-70">Consulta i esborra els usuaris de WinDocs.</p>
            </div>
            <a href="/Practicas/Backend/pt04_Darwin_Biag/app/controller/homeLogin.php"
                class="rounded-full border border-[var(--color-deep-mocha)]/30 px-5 py-2 text-sm transition hover:bg-[var(--color-bone)]">
                ← Tornar
            </a>
        </div>

        <!-- Missatges (usuari esborrat, errors...). El JS hi escriu -->
        <p id="missatgeAdmin" aria-live="polite" class="mb-4 hidden rounded-[10px] px-4 py-3 text-sm"></p>

        <!-- Targeta amb la taula (mateix estil que el home: barra marró + fons bone) -->
        <section class="overflow-hidden rounded-[20px] bg-[var(--color-bone)]" aria-labelledby="titolTaula">
            <header class="flex items-center justify-between bg-[var(--color-deep-mocha)] px-6 py-5 text-[var(--color-parchment)]">
                <h2 id="titolTaula" class="text-xl font-bold">Usuaris</h2>
                <!-- El JS hi posa el total -->
                <span id="totalUsuaris" class="text-sm opacity-80"></span>
            </header>

            <!-- overflow-x-auto: en mòbil la taula fa scroll de costat en lloc de sortir de la pantalla -->
            <div class="overflow-x-auto p-4 sm:p-6">
                <table class="w-full min-w-[560px] border-separate border-spacing-y-2 text-left">
                    <thead>
                        <tr class="text-sm text-[var(--color-deep-mocha)]/70">
                            <th scope="col" class="px-4 py-2 font-semibold">Usuari</th>
                            <th scope="col" class="px-4 py-2 font-semibold">Email</th>
                            <th scope="col" class="px-4 py-2 font-semibold">Rol</th>
                            <th scope="col" class="px-4 py-2 text-right font-semibold">Accions</th>
                        </tr>
                    </thead>
                    <!-- BUIT: el JS hi crea una fila per usuari -->
                    <tbody id="taulaUsuaris">
                        <tr>
                            <td colspan="4" class="rounded-[12px] bg-white px-4 py-6 text-center opacity-70">Carregant usuaris...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <footer>
        <p>© 2026 WinDocs · Privacitat · Contacte</p>
    </footer>
</body>

</html>