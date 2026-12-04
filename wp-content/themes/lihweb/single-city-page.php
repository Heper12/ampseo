<?php
/**
 * Шаблон страницы города
 * Путь: /wp-content/themes/lihweb/single-city-page.php
 */

// Данные города
$post_id  = get_the_ID();
$city     = get_post_meta($post_id, 'city_name', true)     ?: get_the_title();
$city_in  = get_post_meta($post_id, 'city_name_in', true)  ?: $city;
$city_gen = get_post_meta($post_id, 'city_name_gen', true) ?: $city;

// Крошки Yoast — вешаем фильтр ДО get_header(), иначе уже отрендерено
add_filter('wpseo_breadcrumb_links', function() use ($city) {
    return [
        ['url' => home_url('/'), 'text' => 'Главная'],
        ['url' => '',            'text' => 'SEO продвижение ' . $city],
    ];
});

// CSS в <head> — только для страниц городов
add_action('wp_head', function() {
    if (!is_singular('city-page')) return;
    echo '<style>
.city-banner-desc{font-size:17px;opacity:.8;max-width:560px;margin:0 0 24px;line-height:1.6}
.city-seo-text .seo-text-wrapper{position:relative;overflow:hidden;max-height:260px;transition:max-height .4s ease}
.city-seo-text .seo-text-wrapper.expanded{max-height:none}
.city-seo-text .seo-text-wrapper:not(.expanded)::after{content:"";position:absolute;bottom:0;left:0;right:0;height:80px;background:linear-gradient(transparent,#fff)}
.city-read-more-btn{display:block;margin:12px auto 0;cursor:pointer;background:none;border:none;font-size:15px;color:#e63214;font-weight:600;text-decoration:underline;text-underline-offset:3px}
.city-links-grid{display:flex;flex-wrap:wrap;gap:8px;margin-top:16px}
.city-link-tag{background:#f0f7ff;border:1px solid #cce0ff;color:#0070c9;padding:6px 14px;border-radius:20px;font-size:13px;text-decoration:none;transition:background .15s,color .15s}
.city-link-tag:hover{background:#0070c9;color:#fff;border-color:#0070c9}
</style>';
}, 20);

get_header();
?>

<main id="primary" class="site-main">

    <!-- ═══ BANNER (идентично главной) ═══ -->
    <div class="main-banner">
        <div class="container">
            <div class="banner-main-content">

                <div class="banner-subtitle">Работа с кодом сайта, внутренняя оптимизация и контент</div>

                <h1 class="banner-title">
                    Продвижение сайта <span>SEO</span> <?php echo esc_html($city_in); ?>
                </h1>

                <div class="banner-text-count">
                    Выводим сайты в <span class="top-rank" aria-live="polite">ТОП-10</span> поисковых систем
                </div>

                <p class="city-banner-desc">
                    Работаем с бизнесом <?php echo esc_html($city_gen); ?> удалённо —
                    результат как будто мы в вашем офисе. Бесплатный аудит за 24 часа.
                </p>

                <div class="banner-btns-wrapper">
                    <a class="banner-btn red-btn">Получить аудит бесплатно</a>
                    <a href="#city-services" class="banner-btn green-btn">Смотреть услуги</a>
                </div>

                <div class="banner-values">
                    <div class="value">
                        <div class="value-num">140+</div>
                        <div class="value-text">Клиентов</div>
                    </div>
                    <div class="value">
                        <div class="value-num">320+</div>
                        <div class="value-text">Сайтов в ТОПе</div>
                    </div>
                    <div class="value">
                        <div class="value-num">15 лет</div>
                        <div class="value-text">На рынке</div>
                    </div>
                </div>

                <div class="slide-down">
                    <div class="slide-down-text">Прокрутите вниз</div>
                    <div class="img-wrapper">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-down">
                            <path d="M12 5v14"/><path d="m19 12-7 7-7-7"/>
                        </svg>
                    </div>
                </div>

            </div>
        </div>

        <div class="banner-back-item-circle red-krug"></div>
        <div class="banner-back-item-circle red-krug"></div>
        <div class="banner-back-item-circle yellow-krug"></div>
        <div class="banner-back-item-circle yellow-krug"></div>
        <div class="banner-back-item-circle green-krug"></div>
        <div class="banner-back-item-circle green-krug"></div>
        <div class="banner-back-item-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search">
                <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
            </svg>
        </div>
        <div class="banner-back-item-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trending-up">
                <polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/>
            </svg>
        </div>
        <div class="banner-back-item-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chart-no-axes-column">
                <line x1="18" x2="18" y1="20" y2="10"/>
                <line x1="12" x2="12" y1="20" y2="4"/>
                <line x1="6" x2="6" y1="20" y2="14"/>
            </svg>
        </div>
    </div>

    <!-- ═══ УСЛУГИ — данные из Carbon Fields, как на главной ═══ -->
    <section class="our-services" id="city-services">
        <div class="container">
            <div class="our-services-wrapper">
                <div class="our-services-subtitle">Что мы делаем</div>
                <div class="our-services-title">
                    SEO-продвижение <?php echo esc_html($city_in); ?>: наши услуги
                </div>
                <div class="our-services-paragraph">
                    Полный цикл SEO-продвижения: от технического аудита до контента и аналитики
                </div>
                <div class="our-services-cards">
                    <?php
                    // Тянем те же данные из Carbon Fields, что и на главной
                    $services = function_exists('carbon_get_theme_option')
                        ? carbon_get_theme_option('lw-uslugi')
                        : [];

                    if (!empty($services)):
                        foreach ($services as $serv):
                            $sname    = $serv['name'];
                            $img      = $serv['icon'];
                            $subtitle = $serv['subtitle'];
                            $descr    = $serv['description'];
                    ?>
                        <div class="our-services-card">
                            <div class="our-services-card-top">
                                <div class="our-services-icon">
                                    <?php echo wp_get_attachment_image($img, 'full', false, ['alt' => esc_attr($sname) . ' иконка']); ?>
                                </div>
                                <div class="our-servicec-galka">
                                    <img src="/wp-content/themes/lihweb/images/icons/arrow-acc.svg" alt="Стрелка иконка" title="Раскрыть">
                                </div>
                            </div>
                            <div class="our-services-card-title"><?php echo esc_html($sname); ?></div>
                            <div class="our-services-card-subtitle"><?php echo esc_html($subtitle); ?></div>
                            <div class="our-services-descr"><?php echo wp_kses_post($descr); ?></div>
                        </div>
                    <?php
                        endforeach;
                    endif;
                    ?>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══ ЭТАПЫ РАБОТЫ — из Carbon Fields, как на главной ═══ -->
    <section class="stages">
        <div class="container">
            <div class="stages-wrapper">
                <div class="stages-subtitle">Как мы работаем</div>
                <div class="stages-title">6 шагов до результата</div>
                <div class="stages-text">Прозрачный процесс без лишних слов. Вы знаете, что происходит на каждом этапе.</div>
                <div class="stages-line"></div>
                <div class="stages-list">
                    <?php
                    $stages = function_exists('carbon_get_theme_option')
                        ? carbon_get_theme_option('lw-stages')
                        : [];

                    $color_map = ['red-circle', 'green-circle', 'yellow-circle'];
                    $iter = 0;

                    if (!empty($stages)):
                        foreach ($stages as $el):
                            $sname = $el['title'];
                            $sdesc = $el['description'];
                            $simg  = $el['icon'];
                            $color = $color_map[$iter % 3];
                            $iter++;
                    ?>
                        <div class="stages-item <?php echo $color; ?>">
                            <div class="stages-item-icon">
                                <?php echo wp_get_attachment_image($simg, 'full', false, ['alt' => esc_attr($sname) . ' иконка', 'title' => esc_attr($sname)]); ?>
                                <?php echo str_pad($iter, 2, '0', STR_PAD_LEFT); ?>
                            </div>
                            <div class="stages-item-title"><?php echo esc_html($sname); ?></div>
                            <div class="stages-item-desc"><?php echo esc_html($sdesc); ?></div>
                        </div>
                    <?php
                        endforeach;
                    endif;
                    ?>
                </div>
                <div class="stages-desc">Начните уже сегодня — первый шаг бесплатный</div>
                <div class="stages-button">Заказать бесплатный аудит</div>
            </div>
        </div>
    </section>

    <!-- ═══ ПЛЮСЫ — из Carbon Fields, как на главной ═══ -->
    <section class="pluses">
        <div class="container">
            <div class="pluses-wrapper">
                <div class="pluses-subtitle">Почему нас выбирают</div>
                <div class="pluses-title">6 причин работать с Амплитудой</div>
                <div class="pluses-cards">
                    <?php
                    $pluses = function_exists('carbon_get_theme_option')
                        ? carbon_get_theme_option('lw-pluses')
                        : [];

                    if (!empty($pluses)):
                        foreach ($pluses as $plus):
                            $pname = $plus['name'];
                            $pimg  = $plus['icon'];
                            $pdesc = $plus['description'];
                    ?>
                        <div class="pluses-card">
                            <div class="pluses-icon">
                                <?php echo wp_get_attachment_image($pimg, 'full', false, ['alt' => esc_attr($pname) . ' иконка']); ?>
                            </div>
                            <div class="pluses-card-title"><?php echo esc_html($pname); ?></div>
                            <div class="pluses-description"><?php echo esc_html($pdesc); ?></div>
                        </div>
                    <?php
                        endforeach;
                    endif;
                    ?>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══ КВИЗ — как на главной ═══ -->
    <section class="quiz-section">
        <div class="quiz-container">
            <div class="quiz-badge">Квиз + бесплатный аудит сайта</div>
            <div class="quiz-main-title">Подберём тариф за 2 минуты</div>
            <p class="quiz-subtitle">Ответьте на 5 вопросов и получите персональное предложение + бесплатный аудит</p>
            <div class="quiz-box" id="quizBoxContainer">
                <div class="quiz-screen active" data-screen="0">
                    <div class="quiz-emoji">🎯</div>
                    <div class="quiz-title">Узнайте стоимость продвижения вашего сайта <?php echo esc_html($city_in); ?></div>
                    <p class="quiz-descr">Пройдите короткий квиз из 5 вопросов. Мы подберём оптимальный тариф и пришлём персональное предложение.</p>
                    <div class="quiz-features">
                        <div class="q-feature">
                            <img src="/wp-content/themes/lihweb/images/icons/icon-list-item-g.svg" alt="icon">
                            <span>5 вопросов</span>
                        </div>
                        <div class="q-feature">
                            <img src="/wp-content/themes/lihweb/images/icons/icon-list-item-g.svg" alt="icon">
                            <span>2 минуты</span>
                        </div>
                        <div class="q-feature">
                            <img src="/wp-content/themes/lihweb/images/icons/icon-list-item-g.svg" alt="icon">
                            <span>Бесплатный аудит в подарок</span>
                        </div>
                    </div>
                    <button type="button" class="quiz-btn-start" id="startQuiz">
                        Начать квиз
                        <img src="/wp-content/themes/lihweb/images/icons/arrow-right.svg" alt="Стрелка иконка" title="Начать квиз" width="18" height="18">
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══ ОТЗЫВЫ — из Carbon Fields, как на главной ═══ -->
    <section class="otzyvy" id="otzyvy">
        <div class="container">
            <div class="otzyvy-wrapper">
                <div class="otzyvy-subtitle">Отзывы клиентов</div>
                <div class="otzyvy-title">Что говорят наши клиенты</div>
                <div class="otzyvy-paragraph">Реальные отзывы от реальных компаний</div>
                <div class="otzyvy-slider-wrapper">
                    <div class="otzyvy-slider">
                        <?php
                        $otzyvy = function_exists('carbon_get_theme_option')
                            ? carbon_get_theme_option('lw-otzyvy')
                            : [];

                        if (!empty($otzyvy)):
                            foreach ($otzyvy as $el):
                                $oname   = $el['name'];
                                $odate   = $el['datetext'];
                                $oavatar = $el['avatar'];
                                $otext   = $el['textotz'];
                                $oclass  = $el['dopclass'];
                        ?>
                            <div class="otzyv-slide <?php echo esc_attr($oclass); ?>">
                                <div class="otzyv-top-block">
                                    <div class="otzyv-user">
                                        <div class="otzyv-user-img">
                                            <?php echo wp_get_attachment_image($oavatar, 'full', false, ['alt' => esc_attr($oname) . ' аватар']); ?>
                                        </div>
                                        <div class="otzyv-user-info">
                                            <div class="otzyv-user-name"><?php echo esc_html($oname); ?></div>
                                            <div class="otzyv-user-date"><?php echo esc_html($odate); ?></div>
                                        </div>
                                    </div>
                                    <div class="otzyv-stars">
                                        <?php for ($s = 0; $s < 5; $s++): ?>
                                        <img src="/wp-content/themes/lihweb/images/icons/star-icon.svg" title="Звезда" alt="Звезда иконка">
                                        <?php endfor; ?>
                                    </div>
                                </div>
                                <div class="otzyv-main-block">
                                    <div class="otzyv-main-block-top">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-quote mb-2 opacity-20" style="color:rgb(255,77,0)">
                                            <path d="M16 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"/>
                                            <path d="M5 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"/>
                                        </svg>
                                    </div>
                                    <div class="otzyv-main-block-bottom"><?php echo wp_kses_post($otext); ?></div>
                                </div>
                            </div>
                        <?php
                            endforeach;
                        endif;
                        ?>
                    </div>
                    <div class="otzyvy-rezults-controls">
                        <div class="otzyvy-rezults-left"><img src="/wp-content/themes/lihweb/images/icons/arrow.svg" alt="Стрелка влево иконка" title="Назад"></div>
                        <div class="otzyvy-rezults-pagination"></div>
                        <div class="otzyvy-rezults-right"><img src="/wp-content/themes/lihweb/images/icons/arrow.svg" alt="Стрелка вправо иконка" title="Вперёд"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══ CTA — как form-audit на главной ═══ -->
    <section class="form-audit">
        <div class="container">
            <div class="form-audit-wrapper">
                <div class="form-audit-title">
                    Бесплатный аудит сайта за 24 часа
                </div>
                <div class="form-audit-text">
                    Покажем точки роста, ошибки, которые мешают выйти в ТОП,
                    и составим персональную стратегию для бизнеса <?php echo esc_html($city_gen); ?>
                </div>
                <div class="form-audit-btn"><a>Получить аудит бесплатно</a></div>
            </div>
        </div>
    </section>

    <!-- ═══ SEO-ТЕКСТ с кнопкой «Развернуть» — как на главной ═══ -->
    <section class="seo-text city-seo-text">
        <div class="container">
            <div class="seo-text-wrapper">
                <?php the_content(); ?>

                <?php
                // Блок перелинковки на другие города — внутри seo-text
                $other_cities = get_posts([
                    'post_type'      => 'city-page',
                    'posts_per_page' => 30,
                    'post__not_in'   => [$post_id],
                    'orderby'        => 'title',
                    'order'          => 'ASC',
                    'fields'         => 'ids',
                ]);

                if (!empty($other_cities)): ?>
                    <h2>SEO-продвижение в других городах</h2>
                    <div class="city-links-grid">
                        <?php foreach ($other_cities as $oid):
                            $oname = get_post_meta($oid, 'city_name', true);
                            $oin   = get_post_meta($oid, 'city_name_in', true) ?: $oname;
                        ?>
                            <a href="<?php echo esc_url(get_permalink($oid)); ?>" class="city-link-tag">
                                SEO <?php echo esc_html($oin); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <a class="read-more-btn city-read-more-btn">Развернуть</a>
        </div>
    </section>

</main>

<script>
// Кнопка «Развернуть» — аналогично главной
(function() {
    var btn     = document.querySelector('.city-read-more-btn');
    var wrapper = document.querySelector('.city-seo-text .seo-text-wrapper');
    if (!btn || !wrapper) return;
    btn.addEventListener('click', function() {
        var expanded = wrapper.classList.toggle('expanded');
        btn.textContent = expanded ? 'Свернуть' : 'Развернуть';
    });
})();
</script>

<?php get_footer(); ?>
