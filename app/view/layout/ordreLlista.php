<?php
/** @var array  $ordres  ['recent' => 'Més recents', ...] */
/** @var string $ordreSelect   l'opció actual */
?>
<label for="ordre" class="text-sm text-[var(--color-parchment)] opacity-85">
    Ordenar:
</label>

<div class="relative">
    <select id="ordre" name="ordre" onchange="this.form.submit()"
        class="h-9 cursor-pointer appearance-none rounded-[10px] bg-[var(--color-parchment)] pl-3 pr-8 font-medium text-[var(--color-deep-mocha)] outline-none transition hover:bg-[var(--color-bone)] focus:outline-2 focus:outline-[var(--color-bone)]">
        <?php foreach (ORDRES as $valor => $text): ?>
            <option value="<?php echo $valor ?>" <?php echo $ordreSelect === $valor ? 'selected' : '' ?>><?php echo $text ?></option>
        <?php endforeach; ?>
    </select>

    <svg class="pointer-events-none absolute right-2.5 top-1/2 h-3 w-3 -translate-y-1/2 text-[var(--color-deep-mocha)]"
        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 12 8" fill="none"
        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M1 1.5l5 5 5-5" />
    </svg>
</div>