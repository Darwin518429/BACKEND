<?php
/* 
   COMPONENT NOTIFICACIÓ
   Mostra els avisos a dalt de la pàgina. Tres tipus:
     - $missatge → CORRECTE (verd)    ex: "Document desat"
     - $error    → ERROR (vermell)    ex: "El títol és obligatori"
     - $avis     → AVÍS (groc)        ex: "La sessió ha caducat"

   Com fer-lo servir:
     1. Al CONTROLADOR, posa el text a $missatge, $error o $avis
     2. A la VISTA, just després del header:
        <?php include __DIR__ . "/../layout/components/notificacio.php"; ?>

   Si no hi ha cap d'aquestes variables, no es mostra res.
   Es tanca amb la ✕ sense JS (form method="dialog").
 */

// Llista de notificacions a mostrar (0, 1, 2 o 3)
$notificacions = [];

if (!empty($missatge)) {
    $notificacions[] = ['tipus' => 'correcte', 'text' => $missatge];
}
if (!empty($avis)) {
    $notificacions[] = ['tipus' => 'avis', 'text' => $avis];
}
if (!empty($error)) {
    $notificacions[] = ['tipus' => 'error', 'text' => $error];
}

// Com és cada tipus: títol, color de la vora, color de la icona i role
$estils = [
    'correcte' => ['titol' => 'Fet!',                   'vora' => 'border-green-300', 'icona' => 'text-green-600', 'role' => 'status'],
    'avis'     => ['titol' => 'Atenció',                'vora' => 'border-amber-300', 'icona' => 'text-amber-600', 'role' => 'status'],
    'error'    => ['titol' => "S'ha produït un error",  'vora' => 'border-red-300',   'icona' => 'text-red-600',   'role' => 'alert'],
];
?>

<?php if (!empty($notificacions)): ?>
    <!-- Contenidor fix a dalt i centrat: si n'hi ha més d'una, una sota l'altra.
         pointer-events-none: els costats buits no tapen els clics del header -->
    <div class="pointer-events-none fixed inset-x-0 top-6 z-50 flex flex-col items-center gap-3 px-4">

        <?php foreach ($notificacions as $n): ?>
            <?php $e = $estils[$n['tipus']]; ?>

            <!-- role="alert" (error): el lector de pantalla l'anuncia de seguida
                 role="status" (correcte i avís): l'anuncia sense interrompre -->
            <dialog open role="<?php echo $e['role'] ?>"
                class="pointer-events-auto static m-0 w-full max-w-md rounded-[20px] border-2 bg-[var(--color-parchment)] p-5 text-[var(--color-deep-mocha)] shadow-lg <?php echo $e['vora'] ?>">

                <div class="flex items-start gap-4">

                    <!-- Icona segons el tipus -->
                    <svg class="mt-0.5 h-6 w-6 shrink-0 <?php echo $e['icona'] ?>" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <?php if ($n['tipus'] === 'correcte'): ?>
                            <!-- cercle amb ✓ -->
                            <circle cx="12" cy="12" r="10" />
                            <path d="m8 12 3 3 5-6" />
                        <?php elseif ($n['tipus'] === 'avis'): ?>
                            <!-- rellotge (sessió caducada, avisos de temps...) -->
                            <circle cx="12" cy="12" r="10" />
                            <path d="M12 7v5l3 2" />
                        <?php else: ?>
                            <!-- cercle amb ! -->
                            <circle cx="12" cy="12" r="10" />
                            <path d="M12 8v4M12 16h.01" />
                        <?php endif; ?>
                    </svg>

                    <div class="flex-1">
                        <h2 class="mb-1 font-semibold"><?php echo $e['titol'] ?></h2>
                        <p class="text-sm opacity-80"><?php echo htmlspecialchars($n['text']) ?></p>
                    </div>

                    <!-- Tancar (sense JS) -->
                    <form method="dialog">
                        <button type="submit" aria-label="Tancar"
                            class="cursor-pointer rounded-lg px-2 py-1 text-lg leading-none transition hover:bg-[var(--color-bone)]">✕</button>
                    </form>
                </div>
            </dialog>

        <?php endforeach; ?>
    </div>
<?php endif; ?>