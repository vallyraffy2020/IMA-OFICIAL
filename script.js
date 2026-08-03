/* =======================================================
   INTERNATIONAL MASTERCHEF ACADEMY
   script.js
======================================================= */

document.addEventListener("DOMContentLoaded", () => {

    console.log("International Masterchef Academy loaded.");

    // Evidențiază pagina activă
    const currentPage = window.location.pathname.split("/").pop();

    document.querySelectorAll(".nav a").forEach(link => {

        const href = link.getAttribute("href");

        if (href === currentPage) {
            link.classList.add("active");
        }

    });

});