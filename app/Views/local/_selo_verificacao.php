<?php
/**
 * Selo "Verificação antiga": aparece quando a última verificação de um recurso passou de
 * DIAS_VERIFICACAO_ANTIGA dias (config/config.php). Sempre ícone + texto + cor.
 * Variável recebida: $verificadoEm (valor de recursos.verificado_em).
 * Recurso nunca verificado não mostra nada aqui: ele já aparece como "Não verificado".
 */
if (Local::verificacaoVencida($verificadoEm ?? null)): ?>
<span class="selo selo--antiga"><?= icone('relogio') ?><span>Verificação antiga</span></span>
<?php endif; ?>