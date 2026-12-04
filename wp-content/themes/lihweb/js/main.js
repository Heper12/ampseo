'use strict'

document.addEventListener('DOMContentLoaded', () => {
    const burgerBtn = document.querySelector('.header-burger-btn');
    const headerMobile = document.querySelector('.header-mobile-btns-block');
    burgerBtn.addEventListener('click', () => {
        const isActive = headerMobile.classList.toggle('active');
        burgerBtn.classList.toggle('active', isActive);
    })
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1200 && headerMobile.classList.contains('active')) {
            headerMobile.classList.remove('active');
            burgerBtn.classList.remove('active');
        }
    })

})


document.addEventListener('DOMContentLoaded', function () {
    const topRankEl = document.querySelector('.top-rank');
    if (!topRankEl) return;

    const variants = ['ТОП-10', 'ТОП-5', 'ТОП-3'];
    let currentIndex = 0;
    const interval = 2000;

    function changeText() {
        topRankEl.classList.remove('animate');
        void topRankEl.offsetWidth;
        currentIndex = (currentIndex + 1) % variants.length;
        topRankEl.textContent = variants[currentIndex];
        topRankEl.classList.add('animate');
    }
    setInterval(changeText, interval);
});



document.addEventListener('DOMContentLoaded', function () {
    const track = document.getElementById('track');
    if (!track) return;

    const originalItems = Array.from(track.children);
    for (let i = 0; i < 3; i++) {
        originalItems.forEach(item => {
            track.appendChild(item.cloneNode(true));
        });
    }
});
jQuery(function ($) {
    $('.real-rezults-slider').slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        infinite: false,
        arrows: true,
        dots: true,
        adaptiveHeight: true,
        prevArrow: '.real-rezults-left',
        nextArrow: '.real-rezults-right',
        appendDots: '.real-rezults-pagination'
    });
});



document.addEventListener('DOMContentLoaded', () => {
    const accordeons = document.querySelectorAll('.our-services-card');
    accordeons.forEach(el => {
        el.addEventListener('click', () => {
            el.classList.toggle('active');
        })
    })
})


jQuery(function ($) {
    $('.otzyvy-slider').slick({
        slidesToShow: 3,
        centerMode: true,
        slidesToScroll: 1,
        infinite: true,
        arrows: true,
        dots: true,
        adaptiveHeight: true,
        prevArrow: '.otzyvy-rezults-left',
        nextArrow: '.otzyvy-rezults-right',
        appendDots: '.otzyvy-rezults-pagination',
        responsive: [
            {
                breakpoint: 840,
                settings: {
                    slidesToShow: 2,
                    cenrterMode: false
                },
            },
            {
                breakpoint: 575,
                settings: {
                    slidesToShow: 1,
                    cenrterMode: false
                }
            }
        ]
    })
})

document.addEventListener('DOMContentLoaded', () => {
    const priceButtons = document.querySelectorAll('.price-discount-tab');
    const priceValues = document.querySelectorAll('.price-val');

    priceButtons.forEach((el) => {
        el.addEventListener('click', () => {
            priceButtons.forEach((priceBtn) => {
                priceBtn.classList.remove('active');
            });
            el.classList.add('active');


            const discountDiv = el.querySelector('.price-discount-val');
            const discount = discountDiv ? parseInt(discountDiv.textContent.replace('-', '')) : 0;

            priceValues.forEach((priceBlock) => {
                const basePrice = parseInt(priceBlock.getAttribute('data-base-price'));
                const newPrice = Math.round(basePrice * (1 - discount / 100));

                const oldPriceFormatted = basePrice.toLocaleString('ru-RU');
                const newPriceFormatted = newPrice.toLocaleString('ru-RU');

                if (discount > 0) {

                    priceBlock.innerHTML = `
                        ${newPriceFormatted} <span>₽/мес</span>
                    `;
                } else {
                    priceBlock.innerHTML = `${newPriceFormatted} <span>₽/мес</span>`;
                }
            });
        });
    });
});







document.addEventListener('DOMContentLoaded', function () {
    const startBtn = document.getElementById('startQuiz');
    const quizBox = document.getElementById('quizBoxContainer');
    if (quizBox) {
        let nextBtn, backBtn, progressContainer, progressLine, navHeader, footer, currentQuestionNumNum, dots;
        let currentStep = 0;
        const totalQuestions = 5;
        let isQuizLoaded = false;

        if (startBtn) {
            startBtn.addEventListener('click', () => {
                if (isQuizLoaded) {
                    goToStep(1);
                    return;
                }


                startBtn.disabled = true;
                const originalText = startBtn.innerHTML;
                startBtn.innerHTML = 'Загрузка...';


                const params = new URLSearchParams();
                params.append('action', 'load_quiz_steps');

                fetch('/wp-admin/admin-ajax.php', {
                    method: 'POST',
                    header: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: params
                })
                    .then(res => res.text())
                    .then(html => {
                        if (html.trim() !== '') {
                            quizBox.insertAdjacentHTML('beforeend', html);
                            isQuizLoaded = true;


                            initDynamicElements();
                            goToStep(1);
                        }
                    })
                    .catch(err => {
                        console.error('Ошибка загрузки квиза:', err);
                        startBtn.disabled = false;
                        startBtn.innerHTML = originalText;
                    });
            });
        }

        function initDynamicElements() {
            nextBtn = document.getElementById('quizNextBtn');
            backBtn = document.getElementById('quizBackBtn');
            progressContainer = document.getElementById('quizProgress');
            progressLine = document.querySelector('.quiz-progress-line');
            navHeader = document.querySelector('.quiz-nav-header');
            footer = document.querySelector('.quiz-footer');
            currentQuestionNumNum = document.getElementById('currentQuestionNum');
            dots = document.querySelectorAll('.q-dot');

            nextBtn.addEventListener('click', () => {
                if (currentStep < totalQuestions) {
                    goToStep(currentStep + 1);
                } else if (currentStep === totalQuestions) {
                    goToStep(6);
                    progressContainer.style.display = 'none';
                    navHeader.style.display = 'none';
                    footer.style.display = 'none';
                }
            });

            backBtn.addEventListener('click', () => {
                if (currentStep > 1) {
                    goToStep(currentStep - 1);
                }
            });

            quizBox.addEventListener('submit', function (e) {
                if (e.target && e.target.id === 'quizLeadForm') {
                    e.preventDefault();
                    const form = e.target;
                    const formData = new FormData(form);
                    formData.append('action', 'submit_quiz_action');

                    for (let i = 1; i <= 5; i++) {
                        const checkedOpt = document.querySelector(`input[name="q${i}"]:checked`);
                        if (checkedOpt) {
                            formData.append(`question_${i}`, checkedOpt.value);
                        }
                    }

                    fetch('/wp-admin/admin-ajax.php', {
                        method: 'POST',
                        body: formData
                    })
                        .then(res => res.text())
                        .then(data => {
                            alert('Спасибо! Ваша заявка успешно отправлена.');
                            form.reset();
                        })
                        .catch(err => console.error(err));
                }
            });
        }

        quizBox.addEventListener('change', function (e) {
            if (e.target && e.target.matches('.quiz-option input[type="radio"]')) {
                if (nextBtn) nextBtn.disabled = false;
            }
        });

        function goToStep(step) {
            const currentScreen = document.querySelector('.quiz-screen.active');
            const isStarting = currentScreen && currentScreen.getAttribute('data-screen') === '0';

            if (currentScreen) {
                currentScreen.style.opacity = '0';
                currentScreen.style.transform = 'translateX(-30px)';

                setTimeout(() => {
                    currentScreen.classList.remove('active');
                    currentScreen.style.opacity = '';
                    currentScreen.style.transform = '';

                    if (isStarting && step === 1) {
                        progressContainer.style.display = 'block';
                        navHeader.style.display = 'flex';
                        footer.style.display = 'flex';
                    }

                    const nextScreen = document.querySelector(`.quiz-screen[data-screen="${step}"]`);
                    if (nextScreen) {
                        nextScreen.style.opacity = '0';
                        nextScreen.style.transform = 'translateX(30px)';
                        nextScreen.classList.add('active');

                        requestAnimationFrame(() => {
                            setTimeout(() => {
                                nextScreen.style.opacity = '1';
                                nextScreen.style.transform = 'translateX(0)';
                            }, 20);
                        });
                    }
                }, 350);
            }

            currentStep = step;

            if (step === 6) {
                progressContainer.style.display = 'none';
                navHeader.style.display = 'none';
                footer.style.display = 'none';
                calculateQuizResult();
                return;
            }

            if (step >= 1 && step <= 5) {
                if (!currentQuestionNumNum) return; // На всякий случай
                currentQuestionNumNum.textContent = step;
                const progressPercent = (step / totalQuestions) * 100;
                progressLine.style.width = `${progressPercent}%`;

                dots.forEach((dot, index) => {
                    if (index < step) { dot.classList.add('active'); }
                    else { dot.classList.remove('active'); }
                });

                backBtn.style.visibility = step > 1 ? 'visible' : 'hidden';
                nextBtn.textContent = step === 5 ? 'Получить результат' : 'Далее';

                const hasChecked = document.querySelector(`.quiz-screen[data-screen="${step}"] input:checked`);
                nextBtn.disabled = !hasChecked;
            }
        }

        function calculateQuizResult() {
            let score = 0;
            const q1 = document.querySelector('input[name="q1"]:checked')?.value || '';
            const q3 = document.querySelector('input[name="q3"]:checked')?.value || '';
            const q5 = document.querySelector('input[name="q5"]:checked')?.value || '';

            if (q1 === 'Интернет-магазин' || q1 === 'Информационный портал') score += 3;
            else if (q1 === 'Корпоративный сайт / услуги') score += 2;

            if (q3 === 'более 2000 чел/мес') score += 3;
            else if (q3 === '500-2000чел/мес') score += 2;
            else if (q3 === '100-500чел/мес') score += 1;

            if (q5 === 'более 60 000 рублей/месяц' || q5 === '30000-60000 рублей/мес') score += 3;
            else if (q5 === '20000-30000 рублей/месяц') score += 1;

            document.getElementById('tariff-start').style.display = 'none';
            document.getElementById('tariff-garant').style.display = 'none';

            let recommendedTariffName = '';
            if (score >= 5) {
                document.getElementById('tariff-garant').style.display = 'block';
                recommendedTariffName = 'Тариф Гарантия';
            } else {
                document.getElementById('tariff-start').style.display = 'block';
                recommendedTariffName = 'Тариф Старт';
            }
            document.getElementById('hiddenTariffInput').value = recommendedTariffName;
        }
    }

});


document.addEventListener('DOMContentLoaded', () => {
    const modal = document.createElement('div');
    modal.id = 'modal-overlay';
    modal.className = 'modal-overlay';
    modal.style.display = 'none';
    document.body.appendChild(modal);

    // Маска (делегирование работает для всех форм)
    document.addEventListener('input', (e) => {
        if (e.target.name === 'phone' || e.target.name === 'quiz_phone') {
            let val = e.target.value.replace(/\D/g, '');
            if (val.length > 11) val = val.substring(0, 11);
            if (val.length > 0) {
                if (val[0] !== '7') val = '7' + val.substring(0, 10);
                let formatted = '+7 (';
                for (let i = 1; i < val.length; i++) {
                    if (i == 4) formatted += ') ';
                    if (i == 7) formatted += '-';
                    if (i == 9) formatted += '-';
                    formatted += val[i];
                }
                e.target.value = formatted;
            } else {
                e.target.value = '';
            }
        }
    });

    document.addEventListener('click', (e) => {
        const targetBtn = e.target.closest('.red-btn, .stages-button, .prizyv-button, .price-list-item, .form-audit-btn a');
        if (targetBtn) {
            e.preventDefault();
            let data = new FormData();
            data.append('action', 'get_modal_form');
            data.append('type', 'Заявка с сайта');
            if (targetBtn.classList.contains('price-list-item')) {
                data.append('tariff', targetBtn.querySelector('.price-list-item-name').innerText);
                data.append('price', targetBtn.querySelector('.price-val').getAttribute('data-base-price'));
            }
            fetch('/wp-admin/admin-ajax.php', { method: 'POST', body: data })
                .then(res => res.text())
                .then(html => {
                    modal.innerHTML = html;
                    modal.style.display = 'flex';
                });
        }
        if (e.target.classList.contains('close-modal') || e.target.id === 'modal-overlay') {
            modal.style.display = 'none';
        }
    });

    // ОБРАБОТКА ВСЕХ ФОРМ (включая модальную)
    document.addEventListener('submit', (e) => {
        const targetForm = e.target;
        // Проверяем ID или класс любой из наших форм
        if (targetForm.id === 'ajax-form' || targetForm.id === 'quizLeadForm' || targetForm.classList.contains('footer-contact-form')) {
            e.preventDefault();

            const formData = new FormData(targetForm);
            // Если форма не содержит 'action', добавляем его (для квиза и футера)
            if (!formData.has('action')) {
                formData.append('action', 'send_site_form');
            }

            const btn = targetForm.querySelector('button');
            btn.innerText = 'Отправка...';
            btn.disabled = true;

            fetch('/wp-admin/admin-ajax.php', { method: 'POST', body: formData })
                .then(res => res.json())
                .then(data => {
                    targetForm.innerHTML = `<div style="text-align:center; padding: 20px;"><h3>Спасибо!</h3><p>${data.data}</p></div>`;
                });
        }
    });
});



document.addEventListener("DOMContentLoaded", function () {
    const cookieBox = document.getElementById("cookie-notice");
    const acceptBtn = document.getElementById("accept-cookies");
    if (!document.cookie.includes("cookies_accepted=true")) {
        cookieBox.style.display = "block";
    }

    acceptBtn.addEventListener("click", function () {
        const date = new Date();
        date.setTime(date.getTime() + (30 * 24 * 60 * 60 * 1000));
        document.cookie = "cookies_accepted=true; expires=" + date.toUTCString() + "; path=/";

        cookieBox.style.display = "none";
    });
});


document.addEventListener("DOMContentLoaded", () => {
    const textBlock = document.querySelector('.seo-text-wrapper');
    const textBlockBtn = document.querySelector('.read-more-btn');
    textBlockBtn.addEventListener('click', () => {
        textBlock.classList.add('is-expanded');
        textBlockBtn.classList.add('dispnone');
    })
})
jQuery(document).ready(function ($) {
    function fixSlickAccessibility(slider) {
        $(slider).find('.slick-slide[aria-hidden="true"]').attr('tabindex', '-1');
        $(slider).find('.slick-slide[aria-hidden="false"]').attr('tabindex', '0');
    }
    $('.otzyv-slide').parent().on('init reInit afterChange', function (event, slick, currentSlide) {
        fixSlickAccessibility(this);
    });
    setTimeout(function () {
        $('.slick-slide[aria-hidden="true"]').attr('tabindex', '-1');
    }, 1000);
});


(function () {
    var widget = document.getElementById('msgWidget');
    var btn = widget.querySelector('.msg-widget__btn');
    var links = widget.querySelectorAll('.msg-widget__item');

    function setOpen(open) {
      widget.classList.toggle('is-open', open);
      btn.setAttribute('aria-expanded', open);
      btn.setAttribute('aria-label', open ? 'Закрыть' : 'Написать нам');
      links.forEach(function (a) { a.tabIndex = open ? 0 : -1; });
    }

    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      setOpen(!widget.classList.contains('is-open'));
    });

    document.addEventListener('click', function (e) {
      if (!widget.contains(e.target)) setOpen(false);
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') setOpen(false);
    });
    links.forEach(function (a) {
      a.addEventListener('click', function () { setOpen(false); });
    });
  })();