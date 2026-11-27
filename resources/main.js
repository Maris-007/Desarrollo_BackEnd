document.addEventListener('DOMContentLoaded', () => {
    // Ocultar alertas automáticamente después de 4 segundos
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.classList.remove('show');
            setTimeout(() => alert.remove(), 300);
        }, 4000);
    });

    // Enfocar automáticamente el primer input visible de un formulario
    const firstInput = document.querySelector('form input:not([type="hidden"])');
    if (firstInput) {
        firstInput.focus();
    }
});