/**
 * Project: <?= $domainTitle ?>
 * Version: 1.0.0
 * Description: Vanilla JS logic including Neural Background, Form Validation and UI effects.
 */

document.addEventListener('DOMContentLoaded', () => {
    
    // 1. ИНИЦИАЛИЗАЦИЯ ВНЕШНИХ БИБЛИОТЕК
    // ---------------------------------------------------------
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 1000,
            easing: 'ease-out-cubic',
            once: true,
            offset: 50
        });
    }

    // 2. МОБИЛЬНОЕ МЕНЮ И СКРОЛЛ
    // ---------------------------------------------------------
    const burger = document.querySelector('.burger');
    const navList = document.querySelector('.nav__list');
    const header = document.querySelector('.header');
    const navLinks = document.querySelectorAll('.nav__link');

    const toggleMenu = () => {
        burger.classList.toggle('active');
        navList.classList.toggle('active');
        document.body.style.overflow = navList.classList.contains('active') ? 'hidden' : '';
    };

    burger.addEventListener('click', toggleMenu);

    // Закрытие меню при клике на ссылку (для мобильных)
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (navList.classList.contains('active')) toggleMenu();
        });
    });

    // Изменение хедера при скролле
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.style.padding = '12px 0';
            header.style.background = 'rgba(11, 1, 24, 0.95)';
            header.style.boxShadow = '0 10px 30px rgba(0,0,0,0.3)';
        } else {
            header.style.padding = '20px 0';
            header.style.background = 'rgba(11, 1, 24, 0.8)';
            header.style.boxShadow = 'none';
        }
    });

    // 3. АНИМАЦИЯ ФОНА HERO (Neural Circuit Traces)
    // ---------------------------------------------------------
    const canvas = document.getElementById('heroCanvas');
    if (canvas) {
        const ctx = canvas.getContext('2d');
        let w, h;
        let tracers = [];
        const tracerCount = 40;
        const colorPrimary = '#DB2777'; 
        const colorSecondary = '#7C3AED';

        const resize = () => {
            w = canvas.width = window.innerWidth;
            h = canvas.height = window.innerHeight;
        };
        window.addEventListener('resize', resize);
        resize();

        class Tracer {
            constructor() {
                this.reset();
                this.x = Math.floor(Math.random() * w / 20) * 20;
                this.y = Math.floor(Math.random() * h / 20) * 20;
            }

            reset() {
                this.vx = Math.random() > 0.5 ? (Math.random() > 0.5 ? 2 : -2) : 0;
                this.vy = this.vx === 0 ? (Math.random() > 0.5 ? 2 : -2) : 0;
                this.life = Math.random() * 150 + 50;
                this.history = [];
                this.width = Math.random() * 2 + 0.5;
            }

            update() {
                this.life--;
                if (this.life <= 0) {
                    this.reset();
                    if(Math.random() > 0.7) {
                        this.x = Math.floor(Math.random() * w / 20) * 20;
                        this.y = Math.floor(Math.random() * h / 20) * 20;
                    }
                }

                this.history.push({ x: this.x, y: this.y });
                if (this.history.length > 30) this.history.shift();

                this.x += this.vx;
                this.y += this.vy;

                // Сетка (повороты под 90 градусов)
                if (Math.random() < 0.03) {
                    if (this.vx !== 0) {
                        this.vx = 0;
                        this.vy = Math.random() > 0.5 ? 2 : -2;
                    } else {
                        this.vy = 0;
                        this.vx = Math.random() > 0.5 ? 2 : -2;
                    }
                }

                if (this.x < 0 || this.x > w) this.vx *= -1;
                if (this.y < 0 || this.y > h) this.vy *= -1;
            }

            draw() {
                if (this.history.length < 2) return;
                ctx.beginPath();
                ctx.moveTo(this.history[0].x, this.history[0].y);
                for (let i = 1; i < this.history.length; i++) {
                    ctx.lineTo(this.history[i].x, this.history[i].y);
                }
                
                const grad = ctx.createLinearGradient(this.x, this.y, this.history[0].x, this.history[0].y);
                grad.addColorStop(0, colorPrimary);
                grad.addColorStop(1, 'transparent');

                ctx.strokeStyle = grad;
                ctx.lineWidth = this.width;
                ctx.lineCap = 'round';
                ctx.stroke();

                // Головной импульс
                ctx.fillStyle = '#FFF';
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.width * 1.2, 0, Math.PI * 2);
                ctx.fill();
            }
        }

        for (let i = 0; i < tracerCount; i++) tracers.push(new Tracer());

        const animate = () => {
            ctx.fillStyle = 'rgba(11, 1, 24, 0.15)';
            ctx.fillRect(0, 0, w, h);
            tracers.forEach(t => { t.update(); t.draw(); });
            requestAnimationFrame(animate);
        };
        animate();
    }

    // 4. ЛОГИКА ФОРМЫ (Валидация + Капча)
    // ---------------------------------------------------------
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        const phoneInput = document.getElementById('phoneInput');
        const captchaLabel = document.getElementById('captchaQuestion');
        const status = document.getElementById('formStatus');
        
        // Генерация капчи
        const n1 = Math.floor(Math.random() * 10) + 1;
        const n2 = Math.floor(Math.random() * 5) + 1;
        const result = n1 + n2;
        if (captchaLabel) captchaLabel.textContent = `${n1} + ${n2}`;

        // Валидация телефона
        phoneInput.addEventListener('input', (e) => {
            e.target.value = e.target.value.replace(/\D/g, '');
        });

        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const userCaptcha = parseInt(document.getElementById('captchaAnswer').value);

            if (userCaptcha !== result) {
                status.textContent = 'Неверный ответ на защитный вопрос.';
                status.className = 'form__status error';
                return;
            }

            status.textContent = 'Обработка данных...';
            status.className = 'form__status success';

            // Имитация отправки
            setTimeout(() => {
                status.textContent = 'Спасибо! Мы свяжемся с вами в ближайшее время.';
                contactForm.reset();
            }, 2000);
        });
    }

    // 5. COOKIE POPUP
    // ---------------------------------------------------------
    const cookiePopup = document.getElementById('cookiePopup');
    const acceptBtn = document.getElementById('acceptCookies');

    if (cookiePopup && !localStorage.getItem('cookies_consent')) {
        setTimeout(() => cookiePopup.classList.add('active'), 3000);
    }

    if (acceptBtn) {
        acceptBtn.addEventListener('click', () => {
            localStorage.setItem('cookies_consent', 'true');
            cookiePopup.classList.remove('active');
        });
    }
});