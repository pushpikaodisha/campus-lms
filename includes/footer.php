<?php
$prefix = function_exists('rootPrefix') ? rootPrefix() : '';
?>
</main>
<footer class="bg-white border-top py-3 mt-auto">
    <div class="container text-center text-muted small">
        &copy; <?php echo date('Y'); ?> <?php echo e(APP_NAME); ?>. All rights reserved.
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo e($prefix); ?>assets/js/script.js"></script>
</body>
</html>
