  <script>const initialState = <?= json_encode($state, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>;</script>
  <?php foreach (array_merge(['data', 'storage', 'store', 'progress', 'layout'], $scripts) as $script): ?>
    <script src="assets/js/<?= e($script) ?>.js"></script>
  <?php endforeach; ?>
</body>
</html>
