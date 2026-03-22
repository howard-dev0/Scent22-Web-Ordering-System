// Toggle between Login and Register Forms
function toggleAuth(target) {
    const loginForm = document.getElementById('form-login');
    const registerForm = document.getElementById('form-register');
    const tabLogin = document.getElementById('tab-login');
    const tabRegister = document.getElementById('tab-register');

    if (target === 'register') {
        // Show Register
        loginForm.classList.add('d-none');
        registerForm.classList.remove('d-none');
        registerForm.classList.add('fade-in');
        
        // Update Tab Styling
        tabRegister.classList.add('active-tab', 'text-dark', 'fw-bold');
        tabRegister.classList.remove('text-muted');
        tabLogin.classList.remove('active-tab', 'text-dark', 'fw-bold');
        tabLogin.classList.add('text-muted');
    } else {
        // Show Login
        registerForm.classList.add('d-none');
        loginForm.classList.remove('d-none');
        loginForm.classList.add('fade-in');
        
        // Update Tab Styling
        tabLogin.classList.add('active-tab', 'text-dark', 'fw-bold');
        tabLogin.classList.remove('text-muted');
        tabRegister.classList.remove('active-tab', 'text-dark', 'fw-bold');
        tabRegister.classList.add('text-muted');
    }
}