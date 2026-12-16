<?php
/**
 * Selo de estado: SEMPRE ícone + texto + cor (nunca só a cor).
 * Variável recebida: $selo array com texto, icone e classe (ver Trajeto::ESTADOS e STATUS_RECURSO).
 */
?>
<span class="selo <?= e($selo['classe']) ?>"><?= icone($selo['icone']) ?><span><?= e($selo['texto']) ?></span></span>