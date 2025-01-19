// بارگذاری نوار ناوبری
fetch('./phpcode/navbar.php')
    .then(response => response.text())
    .then(data => {
        document.getElementById('navbar').innerHTML = data;
        // پس از بارگذاری نوار ناوبری، کد کاروسل را اجرا کنید
        initializeCarousel();
    })
    .catch(error => {
        console.error('خطا در بارگذاری نوار ناوبری:', error);
    });


// پر کردن کارت باکس تور ها


document.addEventListener('DOMContentLoaded', function () {
    const carouselInner = document.querySelector('.carousel-inner');
    const prevButton = document.querySelector('.carousel-control.prev');
    const nextButton = document.querySelector('.carousel-control.next');
    let currentIndex = 0;

    // دریافت داده‌ها از فایل JSON
    fetch('data.json') // فایل JSON شما
        .then(response => response.json())
        .then(data => {
            const cards = data.cards; // فرض کنید داده‌ها در یک آرایه به نام cards قرار دارند

            // ایجاد کارت‌ها و افزودن به کاروسل
            cards.forEach(card => {
                const cardElement = document.createElement('div');
                cardElement.classList.add('card');
                cardElement.innerHTML = `
                    <img src="${card.image}" alt="تصویر کارت">
                    <h2>${card.title}</h2>
                    <p>${card.description}</p>
                    <button onclick="window.location.href='${card.link}'">اطلاعات بیشتر</button>
                `;
                carouselInner.appendChild(cardElement);
            });

            // نمایش کارت فعلی
            function showCard(index) {
                const offset = -index * 100; // هر کارت 100% عرض کاروسل را می‌گیرد
                carouselInner.style.transform = `translateX(${offset}%)`;
            }

            // رفتن به کارت قبلی
            prevButton.addEventListener('click', () => {
                currentIndex = (currentIndex > 0) ? currentIndex - 1 : cards.length - 1;
                showCard(currentIndex);
            });

            // رفتن به کارت بعدی
            nextButton.addEventListener('click', () => {
                currentIndex = (currentIndex < cards.length - 1) ? currentIndex + 1 : 0;
                showCard(currentIndex);
            });

            // نمایش اولیه
            showCard(currentIndex);
        })
        .catch(error => console.error('خطا در دریافت اطلاعات:', error));
});