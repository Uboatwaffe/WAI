document.addEventListener('DOMContentLoaded', function () {
    const registerForm = document.querySelector(
        'form[action="index.php?page=register"]'
    );

    if (!registerForm) {
        return;
    }

    registerForm.addEventListener('submit', function (event) {
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirm_password').value;

        if (password !== confirmPassword) {
            event.preventDefault();
            alert('Hasła nie są identyczne!');
        }
    });
});