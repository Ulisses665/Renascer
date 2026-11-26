import './bootstrap';

const themeKey = 'renascers-menu-theme';
const themeButtons = document.querySelectorAll('[data-theme-toggle]');

function updateThemeButton(isDark) {
    themeButtons.forEach((button) => {
        button.textContent = isDark ? 'Tema claro' : 'Tema escuro';
        button.setAttribute('aria-pressed', String(isDark));
        button.setAttribute('aria-label', isDark ? 'Ativar tema claro' : 'Ativar tema escuro');
    });
}

const isDark = document.documentElement.classList.contains('dark');
updateThemeButton(isDark);

themeButtons.forEach((button) => {
    button.addEventListener('click', () => {
        const nextIsDark = !document.documentElement.classList.contains('dark');
        document.documentElement.classList.toggle('dark', nextIsDark);
        localStorage.setItem(themeKey, nextIsDark ? 'dark' : 'light');
        updateThemeButton(nextIsDark);
    });
});

document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.passwordToggle);
        if (!input) return;

        const isVisible = input.type === 'text';
        input.type = isVisible ? 'password' : 'text';
        button.textContent = isVisible ? 'Mostrar' : 'Ocultar';
        button.setAttribute('aria-label', isVisible ? 'Mostrar senha' : 'Ocultar senha');
        button.setAttribute('aria-pressed', String(!isVisible));
    });
});
