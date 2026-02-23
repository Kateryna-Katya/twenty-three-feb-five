<?php

$fullDomain = strtolower($_SERVER['HTTP_HOST'] ?? '');
$fullDomain = explode(':', $fullDomain)[0];

$parts = explode('.', $fullDomain);
$domainSlug = count($parts) >= 2
        ? $parts[count($parts) - 2]
        : $fullDomain;

$domainTitle = ucwords(str_replace('-', ' ', $domainSlug));

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $domainTitle ?> — Будущее AI-ботов</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%230B0118'/%3E%3Ccircle cx='16' cy='16' r='6' stroke='%23DB2777' stroke-width='2' fill='none'/%3E%3Cpath d='M16 6v4M16 22v4M6 16h4M22 16h26' stroke='%237C3AED' stroke-width='2' stroke-linecap='round'/%3E%3Ccircle cx='16' cy='16' r='2' fill='%23DB2777'/%3E%3C/svg%3E">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
    
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />   
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="header">
        <div class="container">
            <nav class="nav">
                <a href="./#about" class="logo">
                    <span class="logo__dot"></span>
                    <?= $domainTitle ?>
                </a>
                
                <ul class="nav__list">
                    <li><a href="./#tech" class="nav__link">Технологии</a></li>
                    <li><a href="./#blog" class="nav__link">Блог</a></li>
                    <li><a href="./#services" class="nav__link">Услуги</a></li>
                    <li><a href="./#about" class="nav__link">Об эксперте</a></li>
                </ul>

                <a href="./#contact" class="btn btn--primary">
                    <span>Связаться</span>
                    <i data-lucide="arrow-right"></i>
                </a>

                <button class="burger" aria-label="Menu">
                    <span></span>
                </button>
            </nav>
        </div>
    </header>
    <main class="legal-page">
    <section class="pages">
        <div class="container">
            <div class="section-head text-left" data-aos="fade-up">
                <span class="badge">Legal Documents</span>
                <h1 class="section-title">Политика использования файлов cookie</h1>
            </div>

            <div class="legal-content" data-aos="fade-up" data-aos-delay="100">
                <p class="lead-text">
                    Добро пожаловать на <strong><?= $domainTitle ?></strong>! Чтобы улучшить ваш опыт
                    взаимодействия с нашим сайтом, обеспечить его корректную работу и
                    анализировать активность пользователей, мы используем файлы cookie и
                    схожие технологии.
                </p>

                <div class="legal-block">
                    <h2>Что такое файлы cookie?</h2>
                    <p>
                        Файл cookie — это небольшой фрагмент данных (текстовый файл),
                        который веб-сайт сохраняет на вашем устройстве, когда вы его посещаете. 
                        Это позволяет платформе <strong><?= $domainTitle ?></strong> "помнить" ваши действия 
                        и предпочтения в течение определенного времени.
                    </p>
                </div>

                <div class="legal-block">
                    <h2>Какие типы файлов cookie мы используем?</h2>
                    <p>
                        Мы классифицируем файлы cookie, используемые на сайте <strong><?= $fullDomain ?></strong>:
                    </p>
                    <ul class="legal-list">
                        <li>
                            <i data-lucide="shield-check"></i>
                            <div><strong>Строго необходимые:</strong> Критически важны для функционирования систем <strong><?= $domainTitle ?></strong>.</div>
                        </li>
                        <li>
                            <i data-lucide="bar-chart-3"></i>
                            <div><strong>Аналитические:</strong> Сбор анонимной информации о взаимодействии с AI-интерфейсами.</div>
                        </li>
                        <li>
                            <i data-lucide="settings"></i>
                            <div><strong>Функциональные:</strong> Запоминание вашего выбора для персонализированного опыта.</div>
                        </li>
                        <li>
                            <i data-lucide="target"></i>
                            <div><strong>Маркетинговые:</strong> Доставка релевантных технологических предложений.</div>
                        </li>
                    </ul>
                </div>

                <div class="legal-block">
                    <h2>Зачем мы используем файлы cookie?</h2>
                    <ul class="legal-list check-list">
                        <li><i data-lucide="check"></i> Обеспечение стабильной и безопасной работы платформы.</li>
                        <li><i data-lucide="check"></i> Анализ пользовательского поведения для оптимизации AI-алгоритмов.</li>
                        <li><i data-lucide="check"></i> Персонализация контента для пользователей в Европе.</li>
                        <li><i data-lucide="check"></i> Предоставление релевантных маркетинговых материалов.</li>
                    </ul>
                </div>

                <div class="legal-block">
                    <h2>Ваш выбор и управление</h2>
                    <p>
                        Вы имеете полный контроль. Вы можете в любой момент изменить настройки в браузере. 
                        Однако отключение строго необходимых cookie может ограничить доступ к некоторым функциям <strong><?= $domainTitle ?></strong>.
                    </p>
                </div>

                <div class="contact-info-block" data-aos="zoom-in">
                    <div class="contact-info-block__content">
                        <h2>Контактная информация</h2>
                        <p>Если у вас возникли вопросы касательно политики, свяжитесь с нами:</p>
                        <ul class="contact-data">
                            <li>
                                <i data-lucide="mail"></i>
                                <strong>Email:</strong> <a href="mailto:support@<?= $fullDomain ?>">support@<?= $fullDomain ?></a>
                            </li>
                            <li>
                                <i data-lucide="phone"></i>
                                <strong>Телефон:</strong> <a href="tel:+4930185060553">+49 301 850 605 53</a>
                            </li>
                            <li>
                                <i data-lucide="map-pin"></i>
                                <strong>Адрес:</strong> Friedrichstraße 176, 10117 Berlin, Germany
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>


    <footer class="footer">
        <div class="container">
            <div class="footer__grid">
                <div class="footer__col">
                    <a href="./#about" class="logo footer__logo">
                        <span class="logo__dot"></span>
                        <?= $domainTitle ?>
                    </a>
                    <p class="footer__text">
                        Создаем интеллектуальные решения, которые меняют правила игры. Платформа года в сфере автоматизации.
                    </p>
                </div>

                <div class="footer__col">
                    <h4 class="footer__title">Навигация</h4>
                    <ul class="footer__links">
                        <li><a href="./#tech">Технологии</a></li>
                        <li><a href="./#blog">Блог</a></li>
                        <li><a href="./#services">Услуги</a></li>
                        <li><a href="./#about">Об эксперте</a></li>
                    </ul>
                </div>

                <div class="footer__col">
                    <h4 class="footer__title">Юридическая информация</h4>
                    <ul class="footer__links">
                        <li><a href="./privacy.php">Privacy Policy</a></li>
                        <li><a href="./cookies.php">Cookie Policy</a></li>
                        <li><a href="./terms.php">Terms of Service</a></li>
                        <li><a href="./return.php">Return Policy</a></li>
                        <li><a href="./disclaimer.php">Disclaimer</a></li>
                        <li><a href="./contact.php">Contact Us</a></li>
                        <li><a href="./personal-data-policy.php">Data Policy</a></li>
                    </ul>
                </div>

                <div class="footer__col">
                    <h4 class="footer__title">Контакты</h4>
                    <ul class="footer__contact">
                        <li>
                            <i data-lucide="phone"></i>
                            <a href="tel:+4930185060553">+49 301 850 605 53</a>
                        </li>
                        <li>
                            <i data-lucide="mail"></i>
                            <a href="mailto:hello@<?= $fullDomain ?>">hello@<?= $fullDomain ?></a>
                        </li>
                        <li>
                            <i data-lucide="map-pin"></i>
                            <span>Friedrichstraße 176, 10117 Berlin, Germany</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="footer__bottom">
                <p>&copy; 2026 <?= $domainTitle ?>. Все права защищены. Предложение активно в странах ЕС.</p>
            </div>
        </div>
    </footer>
    <div id="cookiePopup" class="cookie-popup">
        <div class="cookie-popup__content">
            <p>Этот сайт использует cookies для улучшения работы. Подробнее — в нашей <a href="./cookies.php">Cookie политике</a>.</p>
            <button id="acceptCookies" class="btn btn--primary btn--sm">Принять</button>
        </div>
    </div>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script src="script.js"></script>
</body>
</html>