// nav.js
document.addEventListener("DOMContentLoaded", () => {
    const hamburger = document.getElementById("hamburger");
    const navOverlay = document.getElementById("navOverlay");
    const closeBtn = document.getElementById("closeBtn");

    // Open menu
    hamburger.addEventListener("click", () => {
        navOverlay.classList.add("active");
    });

    // Close menu
    closeBtn.addEventListener("click", () => {
        navOverlay.classList.remove("active");
    });

    // Optional: Close menu when clicking a link
    navOverlay.querySelectorAll("a").forEach(link => {
        link.addEventListener("click", () => {
            navOverlay.classList.remove("active");
        });
    });
});
