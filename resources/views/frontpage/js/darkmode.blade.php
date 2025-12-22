<script>
    const html = document.documentElement;

    const themeToggleDesktop = document.getElementById("theme-toggle");
    const iconMoon = document.getElementById("theme-icon-moon");
    const iconSun = document.getElementById("theme-icon-sun");

    const themeToggleMobile = document.getElementById("theme-toggle-mobile");
    const iconMoonMobile = document.getElementById("theme-icon-mobile");
    const themeTextMobile = document.getElementById("theme-text-mobile");

    const menuToggle = document.getElementById("menu-toggle");
    const mobileMenu = document.getElementById("mobile-menu");

    function updateIcons() {
        const isDark = html.classList.contains('dark');

        if (iconMoon && iconSun) {
            iconMoon.classList.toggle("hidden", isDark);
            iconSun.classList.toggle("hidden", !isDark);
        }

        if (iconMoonMobile) {
            iconMoonMobile.name = isDark ? "sunny-outline" : "moon-outline";
        }

        if (themeTextMobile) {
            themeTextMobile.textContent = isDark ? "Mode Terang" : "Mode Gelap";
        }
    }

    if (localStorage.theme === 'dark' ||
        (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        html.classList.add('dark');
    }
    updateIcons();

    themeToggleDesktop?.addEventListener("click", () => {
        html.classList.toggle("dark");
        localStorage.theme = html.classList.contains("dark") ? "dark" : "light";
        updateIcons();
    });

    themeToggleMobile?.addEventListener("click", () => {
        html.classList.toggle("dark");
        localStorage.theme = html.classList.contains("dark") ? "dark" : "light";
        updateIcons();
    });

    menuToggle?.addEventListener("click", () => {
        const icon = menuToggle.querySelector("ion-icon");

        mobileMenu.classList.toggle("hidden");
        const isOpen = !mobileMenu.classList.contains("hidden");

        icon.name = isOpen ? "close-outline" : "menu-outline";
    });

    document.querySelectorAll('#mobile-menu a').forEach(link => {
        link.addEventListener('click', () => {
            mobileMenu.classList.add("hidden");
            const icon = menuToggle.querySelector("ion-icon");
            if (icon) icon.name = "menu-outline";
        });
    });
</script>
