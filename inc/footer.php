</div> <!-- end container -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const toastAlert = document.querySelector('.toast-notification .alert');
    if (toastAlert) {
        setTimeout(() => {
            if (window.bootstrap && bootstrap.Alert) {
                new bootstrap.Alert(toastAlert).close();
            } else {
                toastAlert.classList.remove('show');
                toastAlert.classList.add('fade');
                toastAlert.remove();
            }
        }, 4000);
    }
});
</script>
</body>
</html>