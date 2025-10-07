// script.js - MysticBrush Studio

document.addEventListener("DOMContentLoaded", () => {
    console.log("MysticBrush Studio is ready! 🎨");

    // 1. Highlight the active navigation link based on current page
    const currentPage = window.location.pathname.split("/").pop() || "index.html";
    const navLinks = document.querySelectorAll("nav ul li a, nav a");

    navLinks.forEach(link => {
        // Compare only the filename part of the href
        const linkPage = link.getAttribute("href") ? link.getAttribute("href").split("/").pop() : "";
        if (linkPage === currentPage) {
            link.style.background = "linear-gradient(90deg, #ff69b4 80%, #000 100%)";
            link.style.color = "#fff";
        }
    });

    // 2. Banner image click event - show welcome message
    // Looks for an image inside a banner or header, fallback to first image
    let bannerImg = document.querySelector(".banner img, header img");
    if (!bannerImg) bannerImg = document.querySelector("div img");
    if (!bannerImg) bannerImg = document.querySelector("img");
    if (bannerImg) {
        bannerImg.addEventListener("click", () => {
            alert("🎨 Welcome to MysticBrush Studio! Let your creativity flow.");
        });
    }

    // 3. Smooth scrolling for same-page anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener("click", function (e) {
            const target = document.querySelector(this.getAttribute("href"));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: "smooth", block: "start" });
            }
        });
    });

    // 4. Footer auto-update year
    // Looks for <footer>, or <p align="center">, or last <p> in body
    let footer = document.querySelector("footer");
    if (!footer) footer = document.querySelector("p[align='center']");
    if (!footer) {
        const ps = document.querySelectorAll("body > p");
        if (ps.length) footer = ps[ps.length - 1];
    }
    if (footer) {
        const year = new Date().getFullYear();
        footer.innerHTML += `<br><small>Updated in ${year}</small>`;
    }
});
