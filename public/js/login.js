document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.getElementById('togglePasswordBtn');
    const passInput = document.getElementById('loginPassword');
    const eyeOpen = document.getElementById('eyeOpenIcon');
    const eyeOff = document.getElementById('eyeOffIcon');

    if (toggleBtn && passInput) {
        toggleBtn.addEventListener('click', () => {
            const isHidden = passInput.type === 'password';
            passInput.type = isHidden ? 'text' : 'password';
            if (eyeOpen) eyeOpen.style.display = isHidden ? 'none' : 'block';
            if (eyeOff) eyeOff.style.display = isHidden ? 'block' : 'none';
        });
    }

    const loginForm = document.getElementById('loginForm');
    const submitBtn = document.getElementById('loginSubmitBtn');
    if (loginForm && submitBtn) {
        loginForm.addEventListener('submit', () => {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Memproses masuk…';
        });
    }
});
