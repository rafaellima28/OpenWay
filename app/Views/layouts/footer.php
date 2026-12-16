</main>
<?php if (!empty($layoutApp)): ?>
<script src="<?= BASE_URL ?>/assets/js/navegacao-transicao.js" defer></script>
<?php endif; ?>

<?php foreach (($js ?? []) as $arquivoJs): ?>
<script src="<?= BASE_URL ?>/assets/js/<?= e($arquivoJs) ?>" defer></script>
<?php endforeach; ?>
</body>
</html>
