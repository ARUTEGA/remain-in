const swiper = new Swiper('.swiper-container.swiper-case', {
    // Tùy chọn Swiper
    slidesPerView: 'auto', // Hiển thị số lượng slide phụ thuộc vào chiều rộng
    spaceBetween: 20, // Khoảng cách giữa các slide
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
    },
    pagination: {
        el: '.swiper-pagination',
        clickable: true,
    },
});


$('.open-modal').click(function () {
    let id = $(this).attr('data-bs-target')
    console.log(id)
    $(id).modal('show')
})

const swiperHeader1 = new Swiper('#header-slider1 .swiper', {
    loop: true,
    loopAdditionalSlides: 1,
    slidesPerView: 1,
    spaceBetween: 0,
    speed: 12000,
    allowTouchMove: false,
    autoplay: {
        delay: 1,
        disableOnInteraction: false
    },
});
const swiperHeader2 = new Swiper('#header-slider2 .swiper', {
    loop: true,
    loopAdditionalSlides: 1,
    slidesPerView: 1,
    spaceBetween: 0,
    speed: 8000,
    allowTouchMove: false,
    autoplay: {
        delay: 1,
        disableOnInteraction: false
    },
});

// const swiperHeader2 = new Swiper('#header-slider2 .swiper', {
//     loop: true,
//     loopAdditionalSlides: 1,
//     slidesPerView: 'auto',
//     spaceBetween: 100,
//     speed: 8000,
//     allowTouchMove: false,
//     autoplay: { delay: 0, disableOnInteraction: false },
//     breakpoints: {
//         1024: {
//             speed: 16000
//         }
//     }
// })