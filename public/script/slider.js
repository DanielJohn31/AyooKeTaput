document.addEventListener("DOMContentLoaded", () => {
    // Ganti gambar sesuai perangkat
    const isMobile = window.innerWidth <= 768;
    const slides = document.querySelectorAll(".slide img");

    slides.forEach((img) => {
        const src = img.getAttribute("src");
        if (isMobile && src.includes("-desktop")) {
            img.setAttribute("src", src.replace("-desktop", "-mobile"));
        }
    });

    // Slider logic
    let slideIndex = 0;
    const allSlides = document.querySelectorAll('.slide');

    function moveSlide(n) {
        allSlides[slideIndex].classList.remove('actives');
        slideIndex = (slideIndex + n + allSlides.length) % allSlides.length;
        allSlides[slideIndex].classList.add('actives');
    }

    function showSlides() {
        allSlides.forEach(s => s.classList.remove('actives'));
        slideIndex = (slideIndex + 1) % allSlides.length;
        allSlides[slideIndex].classList.add('actives');
        setTimeout(showSlides, 4200);
    }

    showSlides();
    window.moveSlide = moveSlide;
});