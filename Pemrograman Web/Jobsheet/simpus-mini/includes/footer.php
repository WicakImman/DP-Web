</main>

<footer class="site-footer">
    <p>&copy;  SIMPUS-Mini 2026</p>
    <p>&copy;  Arkninght Endfield</p>
</footer>
<script src="<?php echo $base; ?>assets/js/app.js"></script>
<?php if (!empty($extra_scripts)): foreach ($extra_scripts as $src): ?>
<script src="<?php echo e($src); ?>"></script>
<?php endforeach; endif; ?>
</body>
</html>
