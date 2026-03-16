document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.querySelector('.login');
    const registerForm = document.querySelector('.register');
    const switchButtons = document.querySelectorAll('.switch-form-btn');

    switchButtons.forEach(button => {
        button.addEventListener('click', () => {
            const target = button.getAttribute('data-target');

            if (target === 'register') {
                loginForm.classList.add('hidden');
                registerForm.classList.remove('hidden');
            } else if (target === 'login') {
                registerForm.classList.add('hidden');
                loginForm.classList.remove('hidden');
            }
        });
    });
});