<script>
    const swiper = new Swiper(".mySwiper", {
        loop: true,
        grabCursor: true,
        centeredSlides: true,

        autoplay: {
            delay: 3500,
            disableOnInteraction: false,
        },

        slidesPerView: 1,
        spaceBetween: 20,

        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },

        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },

        breakpoints: {
            640: {
                slidesPerView: 1.3
            },
            768: {
                slidesPerView: 2
            },
            1024: {
                slidesPerView: 3
            },
        },
    });
    // HERO SLIDER - Premium Smooth Transition
new Swiper(".heroSwiper", {
    loop: true,
    effect: "fade",
    speed: 1500, // durasi transisi lebih halus
    fadeEffect: {
        crossFade: true
    },

    autoplay: {
        delay: 6000,
        disableOnInteraction: false,
        pauseOnMouseEnter: true, // berhenti ketika hover
    },

    pagination: {
        el: ".swiper-pagination",
        clickable: true,
        dynamicBullets: true, // bullet animasi
    },

    lazy: {
        loadPrevNext: true, // load gambar **sebelum** muncul
    },

    grabCursor: true,
    parallax: true,
    loopAdditionalSlides: 2, // perpindahan tidak patah
});
/* ===========================
   SWIPER TESTIMONI
=========================== */
new Swiper(".testiSwiper", {
    loop: true,
    grabCursor: true,
    
    autoplay: {
        delay: 4500,
        disableOnInteraction: false,
    },

    effect: "fade",
    fadeEffect: { crossFade: true },

    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    },
});
// App Showcase Slider
new Swiper(".appSwiper", {
    loop: true,
    spaceBetween: 30,
    grabCursor: true,
    autoplay: {
        delay: 3000,
        disableOnInteraction: false,
    },
    slidesPerView: 1,
    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    },
});


</script>