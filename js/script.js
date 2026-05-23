document.addEventListener('DOMContentLoaded', () => {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = "opacity 0.5s ease"; alert.style.opacity = "0";
            setTimeout(() => alert.remove(), 500);
        }, 4000);
    });
    const dangerousActions = document.querySelectorAll('.btn-danger, .delete-action');
    dangerousActions.forEach(element => {
        element.addEventListener('click', (e) => {
            if(!confirm('Are you absolutely sure you want to perform this action?')) { e.preventDefault(); }
        });
    });
});
