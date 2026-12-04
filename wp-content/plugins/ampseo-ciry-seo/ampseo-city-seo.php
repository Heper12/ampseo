<?php
/**
 * Plugin Name: AmpSEO City Pages Generator
 * Description: Автогенерация SEO-страниц под города через Claude API
 * Version: 1.0.0
 * Author: AmpSEO
 */

if (!defined('ABSPATH')) exit;

// ============================================================
// 1. РЕГИСТРАЦИЯ CUSTOM POST TYPE "city-page"
// ============================================================
add_action('init', function () {
    register_post_type('city-page', [
        'labels' => [
            'name'          => 'Города',
            'singular_name' => 'Страница города',
            'add_new_item'  => 'Добавить город',
            'edit_item'     => 'Редактировать страницу города',
        ],
        'public'       => true,
        'has_archive'  => false,
        // rewrite отключаем — URL строим кастомными правилами ниже
        'rewrite'      => false,
        'supports'     => ['title', 'editor', 'thumbnail', 'custom-fields'],
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-location',
    ]);

    // Кастомное rewrite-правило:
    // /prodvizhenie-moskva/ → city-page с post_name=prodvizhenie-moskva
    add_rewrite_rule(
        '^(prodvizhenie-[^/]+)/?$',
        'index.php?city-page=$matches[1]',
        'top'
    );

    // Таксономия "регион"
    register_taxonomy('city-region', 'city-page', [
        'label'        => 'Регион',
        'hierarchical' => true,
        'rewrite'      => ['slug' => 'region'],
        'show_in_rest' => true,
    ]);
});

// query var для нашего CPT
add_filter('query_vars', function($vars) {
    $vars[] = 'city-page';
    return $vars;
});

// Permalink = плоский: ampseo.ru/prodvizhenie-moskva/
add_filter('post_type_link', function($url, $post) {
    if ($post->post_type !== 'city-page') return $url;
    return home_url('/' . $post->post_name . '/');
}, 10, 2);

// При активации плагина сбрасываем rewrite rules
// ВАЖНО: после смены slug всегда деактивируй/активируй плагин
// ИЛИ зайди в Настройки → Постоянные ссылки и нажми Сохранить
register_activation_hook(__FILE__, function() {
    // Регистрируем CPT и правила ещё раз чтобы они были в памяти
    add_rewrite_rule(
        '^(prodvizhenie-[^/]+)/?$',
        'index.php?city-page=$matches[1]',
        'top'
    );
    flush_rewrite_rules();
});

register_deactivation_hook(__FILE__, function() {
    flush_rewrite_rules();
});

// ============================================================
// 2. КАСТОМНЫЕ ПОЛЯ ДЛЯ ГОРОДА (через метабоксы)
// ============================================================
add_action('add_meta_boxes', function () {
    add_meta_box(
        'city_seo_data',
        'Данные города для SEO',
        'ampseo_city_meta_box_html',
        'city-page',
        'normal',
        'high'
    );
});

function ampseo_city_meta_box_html($post) {
    $fields = [
        'city_name'       => ['label' => 'Название города (им. пад.)', 'placeholder' => 'Москва'],
        'city_name_in'    => ['label' => 'Название города (предл. пад.)', 'placeholder' => 'в Москве'],
        'city_name_gen'   => ['label' => 'Название города (род. пад.)', 'placeholder' => 'Москвы'],
        'city_population' => ['label' => 'Население (млн)', 'placeholder' => '12.6'],
        'city_facts'      => ['label' => 'Факты о городе (для уникализации)', 'placeholder' => 'Столица России, крупнейший деловой центр...'],
        'city_lat'        => ['label' => 'Широта', 'placeholder' => '55.7558'],
        'city_lon'        => ['label' => 'Долгота', 'placeholder' => '37.6176'],
        'ai_generated'    => ['label' => 'Контент сгенерирован ИИ (не редактировать)', 'placeholder' => ''],
    ];

    wp_nonce_field('ampseo_city_meta', 'ampseo_nonce');
    echo '<table class="form-table">';
    foreach ($fields as $key => $field) {
        $value = get_post_meta($post->ID, $key, true);
        echo '<tr>';
        echo '<th><label for="' . $key . '">' . esc_html($field['label']) . '</label></th>';
        echo '<td>';
        if ($key === 'city_facts') {
            echo '<textarea id="' . $key . '" name="' . $key . '" rows="3" class="large-text">' . esc_textarea($value) . '</textarea>';
        } elseif ($key === 'ai_generated') {
            echo '<input type="checkbox" id="' . $key . '" name="' . $key . '" value="1" ' . checked($value, '1', false) . '>';
        } else {
            echo '<input type="text" id="' . $key . '" name="' . $key . '" value="' . esc_attr($value) . '" class="regular-text" placeholder="' . esc_attr($field['placeholder']) . '">';
        }
        echo '</td></tr>';
    }
    echo '</table>';
}

add_action('save_post_city-page', function ($post_id) {
    if (!isset($_POST['ampseo_nonce']) || !wp_verify_nonce($_POST['ampseo_nonce'], 'ampseo_city_meta')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

    $fields = ['city_name', 'city_name_in', 'city_name_gen', 'city_population', 'city_facts', 'city_lat', 'city_lon', 'ai_generated'];
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
        }
    }
});

// ============================================================
// 3. ADMIN-СТРАНИЦА С ПАКЕТНЫМ СОЗДАНИЕМ ГОРОДОВ
// ============================================================
add_action('admin_menu', function () {
    add_submenu_page(
        'edit.php?post_type=city-page',
        'Генератор страниц',
        '🤖 Генератор',
        'manage_options',
        'ampseo-generator',
        'ampseo_generator_page'
    );
});

function ampseo_generator_page() {
    $api_key = get_option('ampseo_claude_api_key', '');
    $message = '';

    // Сохранение API ключа
    if (isset($_POST['save_api_key'])) {
        update_option('ampseo_claude_api_key', sanitize_text_field($_POST['claude_api_key']));
        $api_key = sanitize_text_field($_POST['claude_api_key']);
        $message = '<div class="notice notice-success"><p>API ключ сохранён.</p></div>';
    }

    // Пакетная генерация
    if (isset($_POST['generate_cities']) && !empty($_POST['cities_list'])) {
        $cities_raw = explode("\n", trim($_POST['cities_list']));
        $generated = 0;
        foreach ($cities_raw as $line) {
            $line = trim($line);
            if (empty($line)) continue;
            $parts = array_map('trim', explode('|', $line));
            $city      = $parts[0] ?? '';
            $city_in   = $parts[1] ?? $city;
            $city_gen  = $parts[2] ?? $city;
            $facts     = $parts[3] ?? '';
            if (empty($city)) continue;

            $result = ampseo_create_city_page($city, $city_in, $city_gen, $facts, $api_key);
            if ($result) $generated++;
        }
        $message = '<div class="notice notice-success"><p>Создано страниц: <strong>' . $generated . '</strong></p></div>';
    }

    ?>
    <div class="wrap">
        <h1>🤖 Генератор SEO-страниц по городам</h1>
        <?php echo $message; ?>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-top:20px">

        <div class="postbox" style="padding:20px">
            <h2 style="margin-top:0">⚙️ Настройки</h2>
            <form method="post">
                <table class="form-table">
                    <tr>
                        <th>Claude API Key</th>
                        <td>
                            <input type="password" name="claude_api_key" value="<?php echo esc_attr($api_key); ?>" class="regular-text">
                            <p class="description">Получите на <a href="https://console.anthropic.com" target="_blank">console.anthropic.com</a></p>
                        </td>
                    </tr>
                </table>
                <p><button type="submit" name="save_api_key" class="button button-primary">Сохранить ключ</button></p>
            </form>
        </div>

        <div class="postbox" style="padding:20px">
            <h2 style="margin-top:0">📊 Статистика</h2>
            <?php
            $total = wp_count_posts('city-page');
            $published = $total->publish ?? 0;
            $drafts    = $total->draft ?? 0;
            ?>
            <p>✅ Опубликовано страниц: <strong><?php echo $published; ?></strong></p>
            <p>📝 Черновиков: <strong><?php echo $drafts; ?></strong></p>
            <p>🔗 Пример URL: <code><?php echo home_url('/prodvizhenie-moskva/'); ?></code></p>
        </div>

        </div>

        <div class="postbox" style="padding:20px;margin-top:20px">
            <h2 style="margin-top:0">🏙️ Пакетное создание страниц</h2>
            <p>Формат: <code>Город | в Городе | Города | Факты о городе</code> (одна строка = один город)</p>
            <form method="post">
                <textarea name="cities_list" rows="12" class="large-text" placeholder="Москва | в Москве | Москвы | Крупнейший деловой и финансовый центр России, 12+ млн жителей
Санкт-Петербург | в Санкт-Петербурге | Санкт-Петербурга | Культурная столица России, 5+ млн жителей
Новосибирск | в Новосибирске | Новосибирска | Крупнейший город Сибири, важный научный центр
Екатеринбург | в Екатеринбурге | Екатеринбурга | Четвёртый город России, промышленный и деловой центр Урала
Казань | в Казани | Казани | Столица Татарстана, крупный IT-хаб и туристический центр"></textarea>
                <p>
                    <button type="submit" name="generate_cities" class="button button-primary button-large">
                        🚀 Создать страницы (через Claude AI)
                    </button>
                    &nbsp;
                    <span class="description">Каждый город = 1 запрос к API (~$0.003)</span>
                </p>
            </form>
        </div>

        <div class="postbox" style="padding:20px;margin-top:20px">
            <h2 style="margin-top:0">📋 Быстрый список городов-миллионников России</h2>
            <pre style="background:#f5f5f5;padding:12px;font-size:12px;overflow-x:auto">Москва | в Москве | Москвы | Крупнейший деловой и финансовый центр России, 12+ млн жителей
Санкт-Петербург | в Санкт-Петербурге | Санкт-Петербурга | Культурная столица России, 5+ млн жителей
Новосибирск | в Новосибирске | Новосибирска | Крупнейший город Сибири, научный центр
Екатеринбург | в Екатеринбурге | Екатеринбурга | Деловой и промышленный центр Урала
Казань | в Казани | Казани | Столица Татарстана, IT-хаб и туристический центр
Нижний Новгород | в Нижнем Новгороде | Нижнего Новгорода | Пятый город России, IT-кластер
Челябинск | в Челябинске | Челябинска | Промышленный центр Южного Урала
Самара | в Самаре | Самары | Крупный промышленный и культурный центр Поволжья
Уфа | в Уфе | Уфы | Столица Башкортостана, нефтехимический центр
Ростов-на-Дону | в Ростове-на-Дону | Ростова-на-Дону | Ворота Кавказа, деловой центр Юга России
Красноярск | в Красноярске | Красноярска | Крупнейший город Восточной Сибири
Воронеж | в Воронеже | Воронежа | Центр Черноземья, быстроразвивающийся IT-рынок
Пермь | в Перми | Перми | Культурная столица Пермского края
Волгоград | в Волгограде | Волгограда | Исторический город-герой, центр Нижнего Поволжья
Краснодар | в Краснодаре | Краснодара | Самый быстрорастущий город России, деловой центр Юга</pre>
        </div>
    </div>
    <?php
}

// ============================================================
// 4. ФУНКЦИЯ СОЗДАНИЯ СТРАНИЦЫ С AI-КОНТЕНТОМ
// ============================================================
function ampseo_create_city_page($city, $city_in, $city_gen, $facts, $api_key) {
    // Проверка: страница уже есть?
    $existing = get_posts([
        'post_type'   => 'city-page',
        'meta_key'    => 'city_name',
        'meta_value'  => $city,
        'numberposts' => 1,
    ]);
    if ($existing) return false;

    // Генерируем контент через Claude
    $content = ampseo_generate_content_via_claude($city, $city_in, $city_gen, $facts, $api_key);
    if (!$content) {
        // Фолбэк: шаблонный контент без AI
        $content = ampseo_fallback_template($city, $city_in, $city_gen);
    }

    // Транслитерация города для slug
    $translitMap = [
        'а'=>'a','б'=>'b','в'=>'v','г'=>'g','д'=>'d','е'=>'e','ё'=>'yo','ж'=>'zh',
        'з'=>'z','и'=>'i','й'=>'j','к'=>'k','л'=>'l','м'=>'m','н'=>'n','о'=>'o',
        'п'=>'p','р'=>'r','с'=>'s','т'=>'t','у'=>'u','ф'=>'f','х'=>'h','ц'=>'ts',
        'ч'=>'ch','ш'=>'sh','щ'=>'sch','ъ'=>'','ы'=>'y','ь'=>'','э'=>'e','ю'=>'yu','я'=>'ya',
        ' '=>'-','-'=>'-',
    ];
    $city_slug = mb_strtolower($city);
    $city_slug = strtr($city_slug, $translitMap);
    $city_slug = preg_replace('/[^a-z0-9\-]/', '', $city_slug);
    $city_slug = trim($city_slug, '-');

    // slug = prodvizhenie-moskva → URL: ampseo.ru/prodvizhenie-moskva/
    $slug = 'prodvizhenie-' . $city_slug;

    // Создаём пост
    $post_id = wp_insert_post([
        'post_title'   => 'SEO продвижение сайта ' . $city_in,
        'post_content' => $content,
        'post_status'  => 'publish',
        'post_type'    => 'city-page',
        'post_name'    => $slug,
    ]);

    if (is_wp_error($post_id)) return false;

    // Сохраняем мета-данные
    update_post_meta($post_id, 'city_name',    $city);
    update_post_meta($post_id, 'city_name_in', $city_in);
    update_post_meta($post_id, 'city_name_gen',$city_gen);
    update_post_meta($post_id, 'city_facts',   $facts);
    update_post_meta($post_id, 'ai_generated', '1');

    // SEO мета (Yoast/RankMath через их API если установлены)
    ampseo_set_seo_meta($post_id, $city, $city_in, $city_gen);

    return $post_id;
}

// ============================================================
// 5. ЗАПРОС К CLAUDE API
// ============================================================
function ampseo_generate_content_via_claude($city, $city_in, $city_gen, $facts, $api_key) {
    if (empty($api_key)) return false;

    $prompt = "Ты контент-менеджер SEO-агентства «Амплитуда» из Екатеринбурга. Напиши уникальный HTML-контент для страницы сайта «SEO продвижение сайта {$city_in}».

Данные:
- Город: {$city}
- В городе: {$city_in}
- Факты: {$facts}

Требования к контенту:
1. H2: «Почему бизнес {$city_gen} выбирает SEO?»
2. Абзац 150-200 слов о специфике интернет-рынка этого города
3. H2: «Наши услуги SEO-продвижения {$city_in}»
4. Маркированный список из 6 услуг (каждый пункт 1-2 предложения, без тегов <li>/<ul>, просто строки с •)
5. H2: «Как мы работаем с клиентами {$city_gen}»
6. Абзац 100-150 слов про процесс работы
7. H2: «Результаты SEO-продвижения в {$city}»
8. Цифры и факты (выдумай реалистичные, но правдоподобные: рост трафика, позиции)
9. H2: «Часто задаваемые вопросы»
10. 3 вопроса-ответа в формате <strong>Вопрос?</strong> — ответ

Пиши только HTML-теги <h2>, <p>, <ul><li>, <strong>. Никаких <html>, <head>, <body>.
Текст должен быть уникальным — упоминай специфику именно этого города.
Общий объём: 600-900 слов.";

    $response = wp_remote_post('https://api.anthropic.com/v1/messages', [
        'timeout' => 60,
        'headers' => [
            'Content-Type'      => 'application/json',
            'x-api-key'         => $api_key,
            'anthropic-version' => '2023-06-01',
        ],
        'body' => json_encode([
            'model'      => 'claude-sonnet-4-6',
            'max_tokens' => 2000,
            'messages'   => [
                ['role' => 'user', 'content' => $prompt],
            ],
        ]),
    ]);

    if (is_wp_error($response)) return false;

    $body = json_decode(wp_remote_retrieve_body($response), true);
    return $body['content'][0]['text'] ?? false;
}

// ============================================================
// 6. ШАБЛОННЫЙ КОНТЕНТ (фолбэк без API)
// ============================================================
function ampseo_fallback_template($city, $city_in, $city_gen) {
    return "
<h2>SEO-продвижение сайта {$city_in}: почему это работает?</h2>
<p>Интернет-рынок {$city_gen} активно развивается. Всё больше компаний переводят продажи в онлайн, а значит конкуренция в поиске растёт. SEO-продвижение позволяет вашему бизнесу занять топовые позиции в Яндексе и Google именно для пользователей, ищущих услуги {$city_in}.</p>

<h2>Наши услуги SEO {$city_in}</h2>
<ul>
<li><strong>Технический аудит сайта</strong> — анализ скорости, ошибок, структуры</li>
<li><strong>Сбор семантического ядра</strong> — подбор ключевых запросов для {$city_gen}</li>
<li><strong>Оптимизация страниц</strong> — мета-теги, заголовки, контент</li>
<li><strong>Работа с поведенческими факторами</strong> — улучшение юзабилити</li>
<li><strong>Наращивание ссылочной массы</strong> — качественные ссылки с авторитетных сайтов</li>
<li><strong>Ежемесячные отчёты</strong> — прозрачная аналитика позиций и трафика</li>
</ul>

<h2>Как мы продвигаем сайты {$city_in}</h2>
<p>Работа начинается с детального анализа вашего сайта и конкурентов {$city_gen}. Мы составляем индивидуальную стратегию, согласовываем с вами и приступаем к реализации. Ежемесячно вы получаете отчёт с позициями по ключевым запросам, динамикой трафика и конкретными выполненными работами.</p>

<h2>Часто задаваемые вопросы</h2>
<p><strong>Сколько стоит SEO-продвижение {$city_in}?</strong><br>Стоимость зависит от конкурентности ниши и целей. Средний бюджет для бизнеса {$city_gen} — от 15 000 рублей в месяц.</p>
<p><strong>Когда появятся первые результаты {$city_in}?</strong><br>Первые улучшения позиций видны через 2-3 месяца. Устойчивый рост трафика — через 4-6 месяцев.</p>
<p><strong>Работаете ли вы удалённо с бизнесом {$city_gen}?</strong><br>Да, мы работаем с клиентами по всей России. Для {$city_gen} у нас уже есть успешные кейсы.</p>
";
}

// ============================================================
// 7. SEO МЕТА-ТЕГИ (совместимость с Yoast и RankMath)
// ============================================================
function ampseo_set_seo_meta($post_id, $city, $city_in, $city_gen) {
    $title       = "SEO продвижение сайта {$city_in} — Агентство Амплитуда | от 15 000 руб/мес";
    $description = "SEO-продвижение сайта {$city_in} от агентства Амплитуда. Вывод в ТОП-10 Яндекса и Google, рост органического трафика. Кейсы, цены, бесплатный аудит.";

    // Yoast SEO
    if (defined('WPSEO_VERSION')) {
        update_post_meta($post_id, '_yoast_wpseo_title',    $title);
        update_post_meta($post_id, '_yoast_wpseo_metadesc', $description);
        update_post_meta($post_id, '_yoast_wpseo_focuskw',  "SEO продвижение {$city_in}");
    }

    // RankMath
    if (class_exists('RankMath')) {
        update_post_meta($post_id, 'rank_math_title',            $title);
        update_post_meta($post_id, 'rank_math_description',      $description);
        update_post_meta($post_id, 'rank_math_focus_keyword',    "SEO продвижение {$city_in}");
    }

    // Базовые мета как fallback
    update_post_meta($post_id, '_seo_title',       $title);
    update_post_meta($post_id, '_seo_description', $description);
}

// ============================================================
// 8. SCHEMA.ORG РАЗМЕТКА (LocalBusiness + Service)
// ============================================================
add_action('wp_head', function () {
    if (!is_singular('city-page')) return;
    $post_id  = get_the_ID();
    $city     = get_post_meta($post_id, 'city_name', true);
    $city_in  = get_post_meta($post_id, 'city_name_in', true);

    $schema = [
        '@context' => 'https://schema.org',
        '@type'    => 'Service',
        'name'     => "SEO продвижение сайтов {$city_in}",
        'provider' => [
            '@type'    => 'LocalBusiness',
            'name'     => 'Амплитуда SEO',
            'url'      => 'https://ampseo.ru',
            'telephone'=> '+79617762126',
            'address'  => [
                '@type'           => 'PostalAddress',
                'streetAddress'   => 'ул. Мамина-Сибиряка, 101, офис 1120',
                'addressLocality' => 'Екатеринбург',
                'addressCountry'  => 'RU',
            ],
        ],
        'areaServed' => [
            '@type' => 'City',
            'name'  => $city,
        ],
        'description' => "Профессиональное SEO-продвижение сайтов {$city_in}. Вывод в ТОП Яндекса и Google.",
        'offers'       => [
            '@type'         => 'Offer',
            'priceCurrency' => 'RUB',
            'price'         => '15000',
            'priceValidUntil' => date('Y') + 1 . '-12-31',
        ],
    ];
    echo '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . '</script>' . "\n";
});

// ============================================================
// 9. SEO МЕТА-ТЕГИ В <head> (если нет Yoast/RankMath)
// ============================================================
add_action('wp_head', function () {
    if (!is_singular('city-page')) return;
    if (defined('WPSEO_VERSION') || class_exists('RankMath')) return; // уже обрабатывают

    $post_id     = get_the_ID();
    $seo_title   = get_post_meta($post_id, '_seo_title', true);
    $seo_desc    = get_post_meta($post_id, '_seo_description', true);

    if ($seo_title) echo '<title>' . esc_html($seo_title) . '</title>' . "\n";
    if ($seo_desc)  echo '<meta name="description" content="' . esc_attr($seo_desc) . '">' . "\n";
}, 1);

// ============================================================
// 10. SITEMAP — добавляем city-pages в wp-sitemap
// ============================================================
add_filter('wp_sitemaps_post_types', function ($post_types) {
    $post_types['city-page'] = get_post_type_object('city-page');
    return $post_types;
});

// ============================================================
// 11. ШОРТКОД ДЛЯ ВСТАВКИ БЛОКА CTA В КОНТЕНТ
// ============================================================
add_shortcode('ampseo_cta', function ($atts) {
    if (!is_singular('city-page')) return '';
    $post_id = get_the_ID();
    $city    = get_post_meta($post_id, 'city_name', true);
    $city_in = get_post_meta($post_id, 'city_name_in', true);

    ob_start(); ?>
    <div class="ampseo-cta-block" style="background:#f0f7ff;border:2px solid #0070c9;border-radius:8px;padding:24px;margin:24px 0;text-align:center">
        <h3 style="margin-top:0;color:#0070c9">Продвижение сайта <?php echo esc_html($city_in); ?></h3>
        <p>Бесплатный аудит сайта + стратегия продвижения для вашего бизнеса <?php echo esc_html($city); ?></p>
        <a href="/contacts/" style="display:inline-block;background:#0070c9;color:#fff;padding:12px 28px;border-radius:6px;text-decoration:none;font-weight:bold">
            Получить бесплатный аудит →
        </a>
    </div>
    <?php return ob_get_clean();
});

// ============================================================
// 12. СТИЛИ
// ============================================================
add_action('wp_enqueue_scripts', function () {
    if (!is_singular('city-page')) return;
    wp_add_inline_style('wp-block-library', '
        .ampseo-city-content h2 { color: #1a1a2e; border-bottom: 2px solid #0070c9; padding-bottom: 8px; margin-top: 32px; }
        .ampseo-city-content ul  { list-style: none; padding: 0; }
        .ampseo-city-content ul li { padding: 8px 0 8px 24px; position: relative; border-bottom: 1px solid #eee; }
        .ampseo-city-content ul li::before { content: "✓"; color: #0070c9; position: absolute; left: 0; font-weight: bold; }
        .ampseo-city-content strong { color: #0070c9; }
    ');
});
