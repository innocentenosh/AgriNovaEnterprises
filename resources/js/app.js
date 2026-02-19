import Alpine from 'alpinejs';
import './select-enhancer.js';

document.addEventListener('alpine:init', () => {

    Alpine.data('navbar', () => ({
        mobileOpen: false,
        scrolled: false,
        isDark: document.documentElement.classList.contains('dark'),

        toggleDark() {
            this.isDark = !this.isDark;
            if (this.isDark) {
                document.documentElement.classList.add('dark');
                localStorage.setItem('darkMode', 'true');
            } else {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('darkMode', 'false');
            }
        }
    }));

    Alpine.data('siteApp', () => ({
        darkMode: document.documentElement.classList.contains('dark'),
        toggleDark() {
            this.darkMode = !this.darkMode;
            if (this.darkMode) {
                document.documentElement.classList.add('dark');
                localStorage.setItem('darkMode', 'true');
            } else {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('darkMode', 'false');
            }
        }
    }));

});

window.Alpine = Alpine;
Alpine.start();