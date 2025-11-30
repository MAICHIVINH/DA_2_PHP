<script>
    toastr.options = {
        "closeButton": true,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "timeOut": "5000",
        "extendedTimeOut": "1000",
        "preventDuplicates": true
    };

    <?php if (isset($_SESSION['success'])): ?>
        toastr.success("<?= htmlspecialchars($_SESSION['success']) ?>");
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['warning'])): ?>
        toastr.warning("<?= htmlspecialchars($_SESSION['warning']) ?>");
        <?php unset($_SESSION['warning']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        toastr.error("<?= htmlspecialchars($_SESSION['error']) ?>");
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
</script>