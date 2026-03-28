<footer class="main-footer">
    <div class="container footer-grid">
        <!-- Колонка 1: Лого и текст -->
        <div class="footer-brand">
            <img src="assets/img/Leaf.svg" alt="Trail Bliss" class="footer-logo">
            <p>Our mission is to make your travel dreams come true with unique and unforgettable experiences.</p>
            <div class="social-links">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
            </div>
        </div>

        <!-- Колонка 2: Quick Links -->
        <div class="footer-links">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#">About Us</a></li>
                <li><a href="#">Tour</a></li>
                <li><a href="#">Blog</a></li>
            </ul>
        </div>

        <!-- Колонка 3: Resources -->
        <div class="footer-links">
            <h4>Resources</h4>
            <ul>
                <li><a href="#">Community</a></li>
                <li><a href="#">Destinations</a></li>
                <li><a href="#">Booking</a></li>
                <li><a href="#">FAQs</a></li>
            </ul>
        </div>

        <!-- Колонка 4: Newsletter -->
        <div class="footer-newsletter">
            <h4>Join Our Newsletter</h4>
            <p>Get the latest news and offers directly in your inbox.</p>
            <form class="subscribe-form">
                <input type="email" placeholder="Your Email">
                <button type="submit">Subscribe</button>
            </form>
        </div>
    </div>

    <div class="container footer-bottom">
        <hr>
        <p>&copy; <?= date('Y') ?> Trail Bliss. All Rights Reserved.</p>
    </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Инициализация ПЕРВОГО слайдера
    const eventsSwiper = new Swiper('.eventsSwiper', {
    // Настройки по умолчанию (для ПК)
    slidesPerView: 2,
    spaceBetween: 30,
    
    // Настройки для разных экранов
    breakpoints: {
        320: {
            slidesPerView: 1, // Один слайд на весь экран
            spaceBetween: 10
        },
        1024: {
            slidesPerView: 2,
            spaceBetween: 30
        }
    },
    navigation: {
        nextEl: '.btn-next-events',
        prevEl: '.btn-prev-events',
    }
});


    // Инициализация ВТОРОГО слайдера
    const swiperTesti = new Swiper('.testimonialSwiper', {
    // Настройки для разных экранов
    breakpoints: {
        320: {
            slidesPerView: 1, // Один отзыв на весь экран
            spaceBetween: 10
        },
        1024: {
            slidesPerView: 2, // На десктопе — два
            spaceBetween: 30
        }
    },
    navigation: {
        nextEl: '.btn-next-testi',
        prevEl: '.btn-prev-testi',
    }
});

    console.log("Второй слайдер (Testimonials) готов!");
});

function toggleFaq(index) {
    const items = document.querySelectorAll('.faq-item');
    items[index].classList.toggle('active');
}

window.addEventListener('DOMContentLoaded', function() {
    // Используем querySelector, чтобы наверняка найти по ID
    const btn = document.querySelector('#burger-btn');
    const menu = document.querySelector('#mobile-nav');

    if (btn && menu) {
        btn.onclick = function() {
            btn.classList.toggle('active');
            menu.classList.toggle('active');
            // Блокируем скролл страницы при открытом меню
            document.body.style.overflow = menu.classList.contains('active') ? 'hidden' : 'auto';
            console.log("Меню переключено!");
        };
    } else {
        console.error("Кнопка или меню не найдены! Проверь ID в header.php");
    }
});

// 1. Уменьшаем хедер при скролле
window.addEventListener('scroll', () => {
    const header = document.querySelector('.main-header');
    header.classList.toggle('scrolled', window.scrollY > 50);
});

// 2. Анимация появления секций (Intersection Observer)
const observerOptions = { threshold: 0.1 };
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

// Применяем ко всем секциям
document.querySelectorAll('section').forEach(section => {
    section.style.opacity = '0';
    section.style.transform = 'translateY(30px)';
    section.style.transition = 'all 0.8s ease-out';
    observer.observe(section);
});
</script>