(() => {
    const loginTab = document.querySelector('.login-tab');
    const signupTab = document.querySelector('.signup-tab');
    const loginForm = document.querySelector('.login-form');
    const signupForm = document.querySelector('.signup-form');

    if (!loginTab || !signupTab || !loginForm || !signupForm) {
        return;
    }

    const activateTab = (mode) => {
        const isLogin = mode === 'login';

        loginForm.classList.toggle('active-form', isLogin);
        signupForm.classList.toggle('active-form', !isLogin);
        loginForm.hidden = !isLogin;
        signupForm.hidden = isLogin;

        loginTab.classList.toggle('active-tab', isLogin);
        signupTab.classList.toggle('active-tab', !isLogin);
        loginTab.setAttribute('aria-selected', String(isLogin));
        signupTab.setAttribute('aria-selected', String(!isLogin));
    };

    loginTab.addEventListener('click', () => activateTab('login'));
    signupTab.addEventListener('click', () => activateTab('signup'));
})();
