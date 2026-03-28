<?php 
require_once 'data.php'; 
include_once 'includes/header.php'; 
?>

<main>
    <!-- Первый экран из макета -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <!-- Левая часть: Заголовок -->
                <div class="hero-left">
                    <h1>Discover Your Next Great Adventure with Trail Bliss</h1>
                </div>

                <!-- Правая часть: Текст и кнопка -->
                <div class="hero-right">
                    <p>Unforgettable moments with unique events. Start your journey with us today and explore the beauty
                        of the world.</p>
                    <button class="btn-main">Start Exploring</button>
                </div>
            </div>

            <!-- Большая картинка под текстом -->
            <div class="hero-image">
                <img src="assets/img/banner.png" alt="Adventure scene">
            </div>
        </div>
    </section>


    <!-- Секция с турами (Unforgettable Moments) -->
    <section class="tours">
        <div class="container">
            <h2>Unforgettable Moments</h2>
            <div class="tour-grid">
                <?php foreach ($tours as $tour): ?>
                <div class="tour-card">
                    <!-- Обертка для картинки, чтобы задать ей фиксированную высоту и скругления -->
                    <div class="tour-image">
                        <img src="<?= $tour['image'] ?>" alt="<?= $tour['title'] ?>">
                    </div>

                    <div class="tour-info">
                        <!-- Категория часто выделяется оранжевым или капсом -->
                        <span class="category"><?= mb_strtoupper($tour['category']) ?></span>

                        <div class="tour-header">
                            <h3><?= $tour['title'] ?></h3>
                            <!-- Цена справа, как на макете -->
                            <p class="price">$<?= number_format($tour['price'], 0, '.', ',') ?></p>
                        </div>

                        <!-- Можно добавить описание, если оно есть в массиве -->
                        <?php if (isset($tour['description'])): ?>
                        <p class="description"><?= $tour['description'] ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        </div>
    </section>

    <section class="trusted-companion">
        <div class="container companion-container">
            <!-- Левая часть: Текст -->
            <div class="companion-content">
                <h2>Your trusted companion <br> in discovering the world’s <br> hidden gems</h2>
                <p>We believe that every journey has a story, and every traveler deserves an unforgettable experience.
                    Founded with a passion for exploration and a commitment to excellence</p>
                <a href="#" class="btn-outline-white">
                    Start Exploring
                    <span class="arrow">→</span>
                </a>
            </div>

            <!-- Правая часть: Изображение -->
            <div class="companion-image">
                <img src="assets/img/trusted.png" alt="Hidden gems">
            </div>
        </div>
    </section>


    <section class="events">
        <div class="container">
            <div class="events-header">
                <h2>Unforgettable Moments <br> with Unique Events.</h2>
                <div class="slider-nav">
                    <div class="slider-nav">
                        <div class="btn-prev-events">←</div> <!-- Уникальный класс -->
                        <div class="btn-next-events">→</div>
                    </div>

                </div>
            </div>

            <div class="swiper eventsSwiper">
                <div class="swiper-wrapper">
                    <?php foreach ($events as $event): ?>
                    <div class="swiper-slide">
                        <div class="event-card">
                            <!-- Исправлено: добавлен ключ -->
                            <img src="<?= $event['image'] ?>" alt="<?= $event['title'] ?>" class="event-img">

                            <div class="event-body">
                                <span class="event-month"><?= $event['month'] ?></span>
                                <div class="event-main">
                                    <div class="event-left">
                                        <h3><?= $event['title'] ?></h3>
                                        <!-- Исправлено: добавлен ключ -->
                                        <p><?= $event ?></p>
                                    </div>
                                    <div class="event-right">
                                        <span>Starts from</span>
                                        <strong>$<?= $event['price'] ?></strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>

                </div>
            </div>
        </div>
    </section>

    <section class="simplify-travel">
        <div class="container simplify-container">
            <!-- Левая часть: Изображение -->
            <div class="simplify-image">
                <img src="assets/img/travel.jpg" alt="Travel planning">
            </div>

            <!-- Правая часть: Контент -->
            <div class="simplify-content">
                <h2>Simplify travel planning, and ensure that every step of your journey</h2>
                <p>We offer a comprehensive range of travel solutions designed to make your adventures seamless and
                    unforgettable</p>
                <a href="#" class="btn-outline">
                    Start Exploring
                    <span class="arrow">→</span>
                </a>
            </div>
        </div>
    </section>

    <section class="testimonials">
        <div class="container testimonial-grid">
            <!-- Левая колонка -->
            <div class="testimonial-info">
                <h2>Your trusted <br> travel partner</h2>
                <p>We offer a comprehensive range of travel solutions designed to make your adventures seamless and
                    unforgettable</p>

                <!-- Оставляем кнопки ТУТ -->
                <div class="testimonial-nav">
                    <div class="btn-prev-testi">←</div> <!-- Уникальный класс -->
                    <div class="btn-next-testi">→</div>
                </div>
            </div>

            <!-- Правая колонка: Слайдер -->
            <div class="swiper testimonialSwiper">
                <div class="swiper-wrapper">
                    <?php foreach ($reviews as $review): ?>
                    <div class="swiper-slide">
                        <div class="review-card">
                            <div class="quote-icon">“</div>
                            <p class="review-text"><?= $review['text'] ?></p>
                            <div class="user-info">
                                <img src="<?= $review['avatar'] ?>" alt="<?= $review['name'] ?>">
                                <div class="user-meta">
                                    <strong><?= $review['name'] ?></strong>
                                    <span><?= $review['location'] ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div> <!-- Конец wrapper -->
                <div class="swiper-pagination"></div> <!-- Опционально: точки внизу -->
            </div> <!-- ВОТ ЭТОТ DIV БЫЛ ПРОПУЩЕН -->

        </div>
    </section>

    <section class="faq-section">
        <div class="container">
            <h2 class="faq-title">Unforgettable Moments <br> with unique Events</h2>

            <div class="faq-grid">
                <!-- Левая колонка: Картинка -->
                <div class="faq-image">
                    <img src="assets/img/trusted.png" alt="Beach umbrellas">
                </div>

                <!-- Правая колонка: Аккордеон -->
                <div class="faq-list">
                    <?php foreach ($faqs as $index => $faq): ?>
                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFaq(<?= $index ?>)">
                            <span><?= $faq['question'] ?></span>
                            <span class="faq-icon">+</span>
                        </div>
                        <div class="faq-answer" id="faq-ans-<?= $index ?>">
                            <p><?= $faq['answer'] ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>








</main>

<?php include_once 'includes/footer.php'; ?>