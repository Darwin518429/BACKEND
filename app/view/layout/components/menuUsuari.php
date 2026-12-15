<!-- Menú USUARI (disseny nou) -->
<div class="desplegable">
    <button class="botonestil" type="button" aria-label="Usuari"
        aria-expanded="false" aria-controls="menuUsuari">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
            aria-hidden="true" focusable="false">
            <circle cx="253.5" cy="124.5" r="123.5" fill="#4A3B32" />
            <path fill="#4A3B32"
                d="M43 414C43 330 85 260 134 250c16-3 26-3 35 2 21 13 46 34 84 34s62-18 89-33c10-6 18-6 27-5 71 10 101 92 101 166 0 61-30 99-75 99H115C73 513 43 475 43 414Z" />
        </svg>
        <?php include __DIR__ . "/fletxa.php"; ?>
    </button>
    <ul class="menu" id="menuUsuari">
        <!-- [BACKEND] Perfil i Tancar sessió (igual que abans) -->
        <li><a href="/Practicas/Backend/pt04_Darwin_Biag/app/controller/perfil.php">Perfil</a></li>
        <li>
            <form action="/Practicas/Backend/pt04_Darwin_Biag/app/controller/logout.php" method="POST">
                <button name="btn-logout" type="submit">Tancar</button>
            </form>
        </li>
        <!-- [/BACKEND] -->
    </ul>
</div>
