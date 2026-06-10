document.addEventListener('DOMContentLoaded', function () {
    const filterForm = document.getElementById('filters-form');
    if (filterForm) {
        filterForm.addEventListener('change', function () {
            this.submit();
        });
    }

    const mainImage = document.querySelector('.product-main-image');
    const thumbs = document.querySelectorAll('.thumb');
    thumbs.forEach((thumb) => {
        thumb.addEventListener('click', function () {
            if (mainImage) {
                const image = this.style.backgroundImage;
                mainImage.style.backgroundImage = image;
                thumbs.forEach((item) => item.classList.remove('active'));
                this.classList.add('active');
            }
        });
    });

    const menuToggle = document.querySelector('.menu-toggle');
    const mainNav = document.querySelector('.main-nav');
    if (menuToggle && mainNav) {
        menuToggle.addEventListener('click', function () {
            mainNav.classList.toggle('open');
            this.classList.toggle('open');
        });
    }
});
