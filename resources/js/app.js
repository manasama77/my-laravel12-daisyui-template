/**
 * DaisyUI Theme Management with FluxUI Integration
 * Handles theme switching using data-theme attribute for DaisyUI
 * and class-based approach for FluxUI compatibility
 */

// Initialize theme on page load
document.addEventListener('DOMContentLoaded', function () {
    initializeTheme();
});

// Re-initialize theme after Livewire navigation
document.addEventListener('livewire:navigated', function () {
    initializeTheme();
});

function initializeTheme() {
    const htmlElement = document.documentElement;
    const savedTheme = localStorage.getItem('theme') || 'system';

    applyTheme(savedTheme);

    // Listen for theme changes (only add listener once)
    if (!window.themeListenerAdded) {
        window.addEventListener('theme-changed', function (event) {
            const theme = event.detail.theme;
            localStorage.setItem('theme', theme);
            applyTheme(theme);
        });
        window.themeListenerAdded = true;
    }

    // Listen for system theme changes (only add listener once)
    if (!window.systemThemeListenerAdded) {
        const darkModeMediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
        darkModeMediaQuery.addEventListener('change', function (e) {
            const currentTheme = localStorage.getItem('theme') || 'system';
            if (currentTheme === 'system') {
                applyTheme('system');
            }
        });
        window.systemThemeListenerAdded = true;
    }
}

function applyTheme(theme) {
    const htmlElement = document.documentElement;
    let effectiveTheme = theme;

    // Determine effective theme for system preference
    if (theme === 'system') {
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        effectiveTheme = prefersDark ? 'dark' : 'light';
    }

    // Apply DaisyUI theme using data-theme attribute
    if (effectiveTheme === 'dark') {
        htmlElement.setAttribute('data-theme', 'black'); // DaisyUI dark theme
        htmlElement.classList.add('dark'); // FluxUI dark class
    } else {
        htmlElement.setAttribute('data-theme', 'lofi'); // DaisyUI light theme
        htmlElement.classList.remove('dark'); // Remove FluxUI dark class
    }
}

// Export for use in Alpine components
window.getStoredTheme = function () {
    return localStorage.getItem('theme') || 'system';
};

window.setTheme = function (theme) {
    localStorage.setItem('theme', theme);
    applyTheme(theme);
    window.dispatchEvent(new CustomEvent('theme-changed', { detail: { theme } }));
};
