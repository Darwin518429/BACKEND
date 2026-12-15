<!-- Menú MISSATGES / NOTIFICACIONS (disseny nou, de moment estàtic) -->
<div class="desplegable">
    <button class="botonestil" type="button" aria-label="Missatges"
        aria-expanded="false" aria-controls="menuMissatges">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
            stroke="#4A3B32" stroke-width="1.5" aria-hidden="true" focusable="false">
            <path d="M6 8a6 6 0 0 1 12 0c0 7 2 9 2 9H4s2-2 2-9"></path>
            <path d="M10 3a2 2 0 0 1 4 0"></path>
            <path d="M9 18a3 3 0 0 0 6 0"></path>
        </svg>
        <?php include __DIR__ . "/fletxa.php"; ?>
    </button>
    <ul class="menu" id="menuMissatges">
        <li><button type="button">Missatge 1</button></li>
        <li><button type="button">Missatge 2</button></li>
        <li><button type="button">Missatge 3</button></li>
    </ul>
</div>
