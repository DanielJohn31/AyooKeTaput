"use strict";

// === PRELOADER ===
window.addEventListener("load", () => {
    const preloader = document.getElementById("preloader");
    const content = document.getElementById("content");
    document.body.classList.remove("no-scroll");

    if (preloader) {
        preloader.style.opacity = "0";
        preloader.style.visibility = "hidden";
    }
    if (content) content.style.display = "block";
});

// === NAVBAR & LOGO (gabung jadi satu scroll event) ===
window.addEventListener("scroll", () => {
    const nav = document.querySelector("nav.navbar-scroll");
    const logo = document.getElementById("logo");
    const scrolled = window.scrollY > 80;

    if (nav) {
        nav.classList.toggle("scrolled", scrolled);
    }
    if (logo) {
        logo.src = scrolled ? "assets/logo(1).png" : "assets/logo(2).png";
    }
});

// === HAMBURGER MENU (Mobile) ===
const hamburger = document.getElementById('hamburger');
const navbar = document.getElementById('navbar');
const overlay = document.getElementById('overlay');

if (hamburger && navbar && overlay) {
    hamburger.addEventListener('click', () => {
        navbar.classList.toggle('active');
        overlay.style.display = navbar.classList.contains('active') ? 'block' : 'none';

        const icon = hamburger.querySelector("i");
        icon.classList.toggle("fa-bars");
        icon.classList.toggle("fa-xmark");
    });

    overlay.addEventListener('click', () => {
        navbar.classList.remove('active');
        overlay.style.display = 'none';
        const icon = hamburger.querySelector("i");
        icon.classList.add("fa-bars");
        icon.classList.remove("fa-xmark");
    });
}

// === ICON INTERAKTIF ===
function addIconActions() {
    const searchIcons = document.querySelectorAll('.fa-magnifying-glass');
    const bookmarkIcons = document.querySelectorAll('.fa-bookmark');
    const userIcons = document.querySelectorAll('.fa-user');

    searchIcons.forEach(icon => {
        icon.addEventListener('click', () => {
            const isMobile = window.innerWidth <= 768;
            let searchBox;

            if (isMobile) {
                searchBox = document.querySelector('.mobile-search');
                if (searchBox) {
                    searchBox.remove();
                } else {
                    const searchDiv = document.createElement('div');
                    searchDiv.classList.add('mobile-search');
                    searchDiv.innerHTML = `
                        <input type="text" placeholder="Cari destinasi atau berita..." autofocus>
                        <button><i class="fa-solid fa-search"></i></button>`;
                    document.querySelector('.navbar').appendChild(searchDiv);
                }
            } else {
                searchBox = document.querySelector('.search-box');
                if (!searchBox) {
                    searchBox = document.createElement('div');
                    searchBox.classList.add('search-box');
                    searchBox.innerHTML = `
                        <input type="text" placeholder="Cari destinasi atau berita..." autofocus>
                        <button><i class="fa-solid fa-search"></i></button>`;
                    document.body.appendChild(searchBox);

                    document.addEventListener('click', (e) => {
                        if (!searchBox.contains(e.target) && e.target !== icon) {
                            searchBox.remove();
                        }
                    });
                }
            }
        });
    });

    bookmarkIcons.forEach(icon => icon.addEventListener('click', () => window.location.href = "favorites.php"));
    userIcons.forEach(icon => icon.addEventListener('click', () => window.location.href = "login.php"));
}
addIconActions();

// === ANIMASI DENGAN 1 OBSERVER SAJA ===
document.addEventListener("DOMContentLoaded", () => {
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) entry.target.classList.add('show');
            else entry.target.classList.remove('show');
        });
    }, {
        threshold: 0.25
    });

    document.querySelectorAll('.fade-in, .fade-side, .slide-blur, .fade-zoom, .gallery-card')
        .forEach(el => observer.observe(el));
});

// === NAVBAR BERUBAH SAAT MASUK GALLERY ===
document.addEventListener("DOMContentLoaded", () => {
    const navbar = document.querySelector("nav.navbar-scroll");
    const gallerySection = document.querySelector("#gallery-section");
    if (!navbar || !gallerySection) return;

    const galleryObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            navbar.classList.toggle("gallery-active", entry.isIntersecting);
        });
    }, {
        threshold: 0.4
    });

    galleryObserver.observe(gallerySection);
});