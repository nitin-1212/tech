document.addEventListener("DOMContentLoaded", () => {
    var swiper = new Swiper(".gallery-visual-diary", {
        effect: "coverflow",
        grabCursor: false, // Disable default grab cursor to show ours
        centeredSlides: true,
        slidesPerView: "auto",
        initialSlide: 1,
        coverflowEffect: {
            rotate: 0,
            stretch: 0,
            depth: 100,
            modifier: 2.5,
            slideShadows: true,
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        loop: true,
        // autoplay: {
        //     delay: 3000,
        //     disableOnInteraction: false,
        // },
    });

    // Custom Cursor Logic
    const galleryContainer = document.querySelector('.gallery-visual-diary');
    const cursorDrag = document.getElementById('cursorDrag');

    if (galleryContainer && cursorDrag) {
        // Move cursor with mouse
        document.addEventListener('mousemove', (e) => {
            cursorDrag.style.left = e.clientX + 'px';
            cursorDrag.style.top = e.clientY + 'px';
        });

        // Show cursor when inside gallery
        galleryContainer.addEventListener('mouseenter', () => {
            cursorDrag.classList.add('active');
        });

        // Hide cursor when leaving gallery
        galleryContainer.addEventListener('mouseleave', () => {
            cursorDrag.classList.remove('active');
        });
    }
});
