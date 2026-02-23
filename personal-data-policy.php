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
                <span class="badge">Privacy & Security</span>
                <h1 class="section-title">Политика обработки персональных данных</h1>
            </div>

            <div class="legal-content" data-aos="fade-up" data-aos-delay="100">
                <div class="legal-block">
                    <h2>1. Общие положения</h2>
                    <p>
                        Настоящая политика обработки персональных данных определяет порядок и условия обработки данных, 
                        предпринимаемые платформой <strong><?= $domainTitle ?></strong> (далее — «Оператор»), 
                        и устанавливает меры по обеспечению безопасности этих данных.
                    </p>
                    <div class="policy-points">
                        <div class="policy-point">
                            <strong>1.1.</strong> Оператор считает соблюдение прав и свобод человека при обработке данных своим приоритетом, включая защиту прав на неприкосновенность частной жизни.
                        </div>
                        <div class="policy-point">
                            <strong>1.2.</strong> Настоящая Политика применяется ко всей информации, которую Оператор получает о посетителях веб-сайта <strong><?= $fullDomain ?></strong>.
                        </div>
                    </div>
                </div>

                <div class="legal-block">
                    <h2>2. Основные понятия</h2>
                    <div class="terminology-grid">
                        <div class="term-item">
                            <strong>Веб-сайт</strong>
                            <span>Совокупность графических и информационных материалов <?= $fullDomain ?>.</span>
                        </div>
                        <div class="term-item">
                            <strong>Пользователь</strong>
                            <span>Любой посетитель веб-сайта.</span>
                        </div>
                        <div class="term-item">
                            <strong>Персональные данные</strong>
                            <span>Любая информация, относящаяся прямо или косвенно к Пользователю.</span>
                        </div>
                    </div>
                </div>

                <div class="legal-block">
                    <h2>3. Данные, которые мы обрабатываем</h2>
                    <div class="data-processed-grid">
                        <div class="data-card">
                            <i data-lucide="user-check"></i>
                            <div>
                                <strong>Личные данные</strong>
                                <p>ФИО, Email, номер телефона для связи.</p>
                            </div>
                        </div>
                        <div class="data-card">
                            <i data-lucide="shield-ellipsis"></i>
                            <div>
                                <strong>Технические данные</strong>
                                <p>Cookies, IP-адрес, данные браузера и логи доступа.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="legal-block">
                    <h2>4. Цели обработки данных</h2>
                    <ul class="legal-list check-list">
                        <li><i data-lucide="check"></i> Идентификация Пользователя для доступа к платформе и блогу.</li>
                        <li><i data-lucide="check"></i> Установление обратной связи и оперативная обработка заявок.</li>
                        <li><i data-lucide="check"></i> Исполнение условий сотрудничества и техническая поддержка.</li>
                        <li><i data-lucide="check"></i> Улучшение работы AI-инструментов и пользовательского опыта.</li>
                    </ul>
                </div>

                <div class="legal-block">
                    <div class="info-banner">
                        <i data-lucide="gavel"></i>
                        <p>
                            <strong>Правовые основания:</strong> Оператор обрабатывает данные только при наличии добровольного согласия или если сохранение файлов «cookie» разрешено в настройках вашего браузера.
                        </p>
                    </div>
                </div>

                <div class="contact-info-block" data-aos="zoom-in">
                    <div class="contact-info-block__content">
                        <h2>6. Вопросы и отзывы</h2>
                        <p>Если у вас возникли вопросы по обработке данных на платформе <strong><?= $domainTitle ?></strong>, вы можете направить письмо:</p>
                        <ul class="contact-data">
                            <li>
                                <i data-lucide="mail"></i>
                                <strong>Email:</strong> <a href="mailto:hello@<?= $fullDomain ?>" class="policy-mail">hello@<?= $fullDomain ?></a>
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