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
                <span class="badge">Payment & Refunds</span>
                <h1 class="section-title">Политика возврата средств</h1>
            </div>
            
            <div class="legal-content" data-aos="fade-up" data-aos-delay="100">
                <div class="policy-hero-card refund-accent">
                    <p>
                        Мы стремимся к максимальной прозрачности во взаимоотношениях с нашими клиентами. 
                        В <strong><?= $domainTitle ?></strong> предусмотрена четкая процедура возврата средств, 
                        основанная на качестве предоставляемых услуг и защите прав потребителей.
                    </p>
                </div>

                <h2>Условия для оформления возврата</h2>
                <div class="refund-grid">
                    <div class="refund-card" data-aos="zoom-in" data-aos-delay="200">
                        <i data-lucide="file-warning"></i>
                        <h3>Несоответствие программе</h3>
                        <p>Если содержание материалов существенно отличается от заявленного на платформе <strong><?= $domainTitle ?></strong>.</p>
                    </div>
                    <div class="refund-card" data-aos="zoom-in" data-aos-delay="300">
                        <i data-lucide="settings-2"></i>
                        <h3>Технические проблемы</h3>
                        <p>Критические ошибки на <strong><?= $fullDomain ?></strong>, которые не были устранены поддержкой в течение 72 часов.</p>
                    </div>
                    <div class="refund-card" data-aos="zoom-in" data-aos-delay="400">
                        <i data-lucide="timer"></i>
                        <h3>Период охлаждения</h3>
                        <p>Отказ в течение 14 дней с момента оплаты при условии минимального использования материалов программы.</p>
                    </div>
                </div>

                <div class="procedure-block" data-aos="fade-up">
                    <h2>Процедура запроса на возврат</h2>
                    <p>Чтобы инициировать процедуру на платформе <strong><?= $domainTitle ?></strong>, выполните следующие шаги:</p>
                    <div class="steps-mini">
                        <div class="step-mini">
                            <span class="step-num">1</span>
                            <p>Отправьте письмо на <a href="mailto:hello@<?= $fullDomain ?>">hello@<?= $fullDomain ?></a></p>
                        </div>
                        <div class="step-mini">
                            <span class="step-num">2</span>
                            <p>Укажите тему: <strong>«Запрос на возврат средств»</strong></p>
                        </div>
                        <div class="step-mini">
                            <span class="step-num">3</span>
                            <p>Приложите данные: ФИО, Email и название программы</p>
                        </div>
                        <div class="step-mini">
                            <span class="step-num">4</span>
                            <p>Опишите причину запроса для улучшения нашего сервиса</p>
                        </div>
                    </div>
                </div>

                <div class="legal-block">
                    <h2>Сроки и способ возврата</h2>
                    <p>
                        После одобрения вашего запроса, возврат денежных средств будет
                        произведен в течение <strong>7–14 рабочих дней</strong>. Средства возвращаются
                        тем же способом, которым была совершена оплата. Обратите внимание, что фактический срок зачисления
                        зависит от регламента вашего банка в Германии или стране вашего пребывания.
                    </p>
                </div>

                <div class="warning-box" data-aos="fade-up">
                    <div class="warning-box__header">
                        <i data-lucide="shield-alert"></i>
                        <h3>Исключения и ограничения</h3>
                    </div>
                    <ul class="legal-list check-list">
                        <li><i data-lucide="x-circle"></i> Запрос подан по истечении 14 календарных дней с момента оплаты.</li>
                        <li><i data-lucide="x-circle"></i> Вы уже просмотрели или скачали более 50% материалов программы.</li>
                        <li><i data-lucide="x-circle"></i> Технические проблемы на стороне пользователя (софт, соединение).</li>
                        <li><i data-lucide="x-circle"></i> Нарушение условий Пользовательского соглашения <strong><?= $domainTitle ?></strong>.</li>
                    </ul>
                </div>

                <div class="rights-block" data-aos="zoom-in">
                    <h2>Свяжитесь с нами</h2>
                    <p>По всем вопросам, связанным с финансами и возвратами, обращайтесь в нашу службу поддержки:</p>
                    <a href="mailto:hello@<?= $fullDomain ?>" class="btn btn--primary">
                        <i data-lucide="help-circle"></i>
                        <span>Центр поддержки</span>
                    </a>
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