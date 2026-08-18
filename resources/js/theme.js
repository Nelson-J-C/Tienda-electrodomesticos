/**
 * =========================================================
 * ELECTROSTORE THEME MANAGER
 * =========================================================
 */

(function () {
    "use strict";

    const STORAGE_KEY = "electrostore-theme";

    const rootElement = document.documentElement;

    const themeSwitcherButtons = document.querySelectorAll(
        ".electro-theme-switcher",
    );

    /**
     * Apply selected theme
     */
    function applyTheme(theme) {
        rootElement.setAttribute("data-theme", theme);
    }

    /**
     * Get initial theme
     */
    function getInitialTheme() {
        const storedTheme = localStorage.getItem(STORAGE_KEY);

        if (storedTheme === "light" || storedTheme === "dark") {
            return storedTheme;
        }

        return window.matchMedia("(prefers-color-scheme: dark)").matches
            ? "dark"
            : "light";
    }

    /**
     * Toggle between light and dark
     */
    function toggleTheme() {
        const currentTheme = rootElement.getAttribute("data-theme") || "light";

        const nextTheme = currentTheme === "dark" ? "light" : "dark";

        applyTheme(nextTheme);

        localStorage.setItem(STORAGE_KEY, nextTheme);
    }

    // Initialize theme immediately
    applyTheme(getInitialTheme());

    // Bind events
    themeSwitcherButtons.forEach((button) => {
        button.addEventListener("click", toggleTheme);
    });
})();
