<?php
/** @var array  $docs             documents de la pàgina (objectes Document) */
/** @var int    $desde           pàgina actual */
/** @var int    $fins            pàgina actual */
/** @var int    $npage            pàgina actual */
/** @var int    $nPages           total de pàgines */
/** @var int    $quantitatPagina  documents per pàgina */
/** @var array  $numeros          opcions de quantitat [5, 10, 50] */
/** @var string $ordreSelect      ordre actual ('recent', 'az'...) */
/** @var string $extra       missatge d'error */
?>
<nav class="paginacio" aria-label="Paginació">
                <ul>
                    <!-- [BACKEND] Anterior: enllaç si n'hi ha, botó desactivat si no -->
                    <li>
                        <?php if ($npage > 1): ?>
                            <a href="<?php echo $base ?>?numPag=<?php echo $npage - 1 ?><?php echo $extra ?>" class="btnPagina" aria-label="Pàgina anterior">&lsaquo;</a>
                        <?php else: ?>
                            <button type="button" class="btnPagina" aria-label="Pàgina anterior" disabled>&lsaquo;</button>
                        <?php endif; ?>
                    </li>

                    <!-- [BACKEND] Números de pàgina -->
                    <?php for ($i = $desde; $i <= $fins; $i++): ?>
                        <li>
                            <a href="<?php echo $base ?>?numPag=<?php echo $i ?><?php echo $extra ?>" class="btnPagina"
                                <?php echo $i === (int)$npage ? 'aria-current="page"' : '' ?>
                                aria-label="Pàgina <?php echo $i ?>"><?php echo $i ?></a>
                        </li>
                    <?php endfor; ?>

                    <!-- [BACKEND] Següent -->
                    <li>
                        <?php if ($npage < $nPages): ?>
                            <a href="<?php echo $base ?>?numPag=<?php echo $npage + 1 ?><?php echo $extra ?>" class="btnPagina" aria-label="Pàgina següent">&rsaquo;</a>
                        <?php else: ?>
                            <button type="button" class="btnPagina" aria-label="Pàgina següent" disabled>&rsaquo;</button>
                        <?php endif; ?>
                    </li>
                    <!-- [/BACKEND] -->
                </ul>
            </nav>