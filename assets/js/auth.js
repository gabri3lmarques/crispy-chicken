/**
 * Crispy Chicken - Auth Controller (Login & Register) - English
 */
document.addEventListener('DOMContentLoaded', () => {
    // 1. Password Visibility Toggle
    const togglePasswordBtns = document.querySelectorAll('[data-toggle-password]');
    togglePasswordBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const input = btn.parentElement.querySelector('input');
            const icon = btn.querySelector('.material-symbols-outlined');
            if (input) {
                if (input.type === 'password') {
                    input.type = 'text';
                    if (icon) icon.textContent = 'visibility_off';
                } else {
                    input.type = 'password';
                    if (icon) icon.textContent = 'visibility';
                }
            }
        });
    });

    // 2. AJAX Login Form
    const loginForm = document.getElementById('crispy-login-form');
    if (loginForm) {
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const feedback = document.getElementById('login-feedback');
            const submitBtn = loginForm.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.innerHTML;

            // Clear previous feedback
            if (feedback) {
                feedback.classList.add('hidden');
                feedback.textContent = '';
            }

            // Loading state
            submitBtn.disabled = true;
            submitBtn.innerHTML = `
                <span class="inline-block animate-spin mr-2">⏳</span>
                <span>Signing In...</span>
            `;

            const formData = new FormData(loginForm);
            formData.append('action', 'crispy_login');
            formData.append('nonce', typeof crispyAuth !== 'undefined' ? crispyAuth.nonce : '');

            try {
                const response = await fetch(typeof crispyAuth !== 'undefined' ? crispyAuth.ajaxUrl : '/wp-admin/admin-ajax.php', {
                    method: 'POST',
                    body: formData,
                });
                const data = await response.json();

                if (data.success) {
                    if (feedback) {
                        feedback.className = 'p-3 rounded-lg bg-green-100 text-green-800 text-sm font-label-bold text-center block mb-4';
                        feedback.textContent = data.data.message;
                    }
                    setTimeout(() => {
                        window.location.href = data.data.redirect_url;
                    }, 800);
                } else {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnText;
                    if (feedback) {
                        feedback.className = 'p-3 rounded-lg bg-red-100 text-red-800 text-sm font-label-bold text-center block mb-4';
                        feedback.textContent = data.data.message || 'Error signing in. Please check your credentials.';
                    }
                }
            } catch (err) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnText;
                if (feedback) {
                    feedback.className = 'p-3 rounded-lg bg-red-100 text-red-800 text-sm font-label-bold text-center block mb-4';
                    feedback.textContent = 'Connection error with the server.';
                }
            }
        });
    }

    // 3. AJAX Register Form
    const registerForm = document.getElementById('crispy-register-form');
    if (registerForm) {
        registerForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const feedback = document.getElementById('register-feedback');
            const submitBtn = registerForm.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.innerHTML;

            if (feedback) {
                feedback.classList.add('hidden');
                feedback.textContent = '';
            }

            submitBtn.disabled = true;
            submitBtn.innerHTML = `
                <span class="inline-block animate-spin mr-2">⏳</span>
                <span>Creating Account...</span>
            `;

            const formData = new FormData(registerForm);
            formData.append('action', 'crispy_register');
            formData.append('nonce', typeof crispyAuth !== 'undefined' ? crispyAuth.nonce : '');

            try {
                const response = await fetch(typeof crispyAuth !== 'undefined' ? crispyAuth.ajaxUrl : '/wp-admin/admin-ajax.php', {
                    method: 'POST',
                    body: formData,
                });
                const data = await response.json();

                if (data.success) {
                    if (feedback) {
                        feedback.className = 'p-3 rounded-lg bg-green-100 text-green-800 text-sm font-label-bold text-center block mb-4';
                        feedback.textContent = data.data.message;
                    }
                    setTimeout(() => {
                        window.location.href = data.data.redirect_url;
                    }, 800);
                } else {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnText;
                    if (feedback) {
                        feedback.className = 'p-3 rounded-lg bg-red-100 text-red-800 text-sm font-label-bold text-center block mb-4';
                        feedback.textContent = data.data.message || 'Error creating account.';
                    }
                }
            } catch (err) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnText;
                if (feedback) {
                    feedback.className = 'p-3 rounded-lg bg-red-100 text-red-800 text-sm font-label-bold text-center block mb-4';
                    feedback.textContent = 'Connection error with the server.';
                }
            }
        });
    }
});
