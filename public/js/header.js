document.addEventListener("DOMContentLoaded", () => {
    const btn = document.getElementById("hamburgerBtn");
    const menu = document.getElementById("navMenu");
    const overlay = document.getElementById("overlay");

    function toggleMenu() {
        btn.classList.toggle("active");
        menu.classList.toggle("active");
        overlay.classList.toggle("active");
        document.body.style.overflow = menu.classList.contains("active") ? "hidden" : "";
    }

    btn.addEventListener("click", toggleMenu);
    overlay.addEventListener("click", toggleMenu);

    menu.querySelectorAll("a").forEach(link => {
        link.addEventListener("click", () => {
            if (window.innerWidth <= 768) {
                toggleMenu();
            }
        });
    });

    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape" && menu.classList.contains("active")) {
            toggleMenu();
        }
    });
});