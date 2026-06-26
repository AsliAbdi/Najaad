// INLAPMS Main JavaScript Helper

document.addEventListener("DOMContentLoaded", function() {
    // Automatically dismiss alert notifications after 8 seconds
    setTimeout(function() {
        var alerts = document.querySelectorAll('.alert-dismissible');
        alerts.forEach(function(alert) {
            try {
                var bsAlert = bootstrap.Alert.getInstance(alert) || new bootstrap.Alert(alert);
                bsAlert.close();
            } catch(e) {
                // Fail-safe if bootstrap object is missing
                alert.style.display = 'none';
            }
        });
    }, 8000);
});
