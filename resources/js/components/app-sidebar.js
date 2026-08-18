/**
 * RESPONSIVE SIDEBAR CONTROLLER
 */

document.addEventListener("DOMContentLoaded", () => {
    const sidebar = document.getElementById("electroSidebar");
    const toggleButton = document.getElementById("electroSidebarToggle");
    const overlay = document.getElementById("electroSidebarOverlay");

    if (!sidebar || !toggleButton || !overlay) {
        return;
    }

    const openSidebar = () => {
        sidebar.classList.add("is-open");
        overlay.classList.add("is-active");
        document.body.style.overflow = "hidden";
    };

    const closeSidebar = () => {
        sidebar.classList.remove("is-open");
        overlay.classList.remove("is-active");
        document.body.style.overflow = "";
    };

    toggleButton.addEventListener("click", () => {
        if (sidebar.classList.contains("is-open")) {
            closeSidebar();
        } else {
            openSidebar();
        }
    });

    overlay.addEventListener("click", closeSidebar);

    // Cerrar automáticamente al volver a desktop
    window.addEventListener("resize", () => {
        if (window.innerWidth >= 1024) {
            closeSidebar();
        }
    });
});
