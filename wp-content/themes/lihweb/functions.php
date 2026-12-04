<?php
/**
 * lihweb functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package lihweb
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function lihweb_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on lihweb, use a find and replace
		* to change 'lihweb' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'lihweb', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'lihweb' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'lihweb_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'lihweb_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function lihweb_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'lihweb_content_width', 640 );
}
add_action( 'after_setup_theme', 'lihweb_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function lihweb_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'lihweb' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'lihweb' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'lihweb_widgets_init' );

require_once (ABSPATH . 'wp-content/plugins/carbon-fields/carbon-fields-plugin.php');
/**
 * Enqueue scripts and styles.
 */
function lihweb_scripts() {
    // Стили

    wp_enqueue_style('lihweb-style-main', get_stylesheet_directory_uri() . '/css/style.css', array(), '1.0.0');
    wp_enqueue_style('slick-css', get_stylesheet_directory_uri() . '/css/slick.css', array(), '1.8.1');
    // Скрипт
   wp_enqueue_script(
        'slick-js',
        get_stylesheet_directory_uri() . '/js/slick.min.js', 
        array('jquery'), 
        '1.8.1', 
        array(
            'in_footer' => true,
            'strategy'  => 'defer',
        )
    );

    wp_enqueue_script(
        'lihweb-main-js', 
        get_stylesheet_directory_uri() . '/js/main.js', 
        array('jquery', 'slick-js'),
        '1.0.0',
        array(
            'in_footer' => true,
            'strategy'  => 'defer',
        )
    );
    
}
add_action('wp_enqueue_scripts', 'lihweb_scripts');


/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}


function register_main_menu() {
    register_nav_menus(
        array(
            'header-menu' => __('Основное меню')
        )
    );
}
add_action('init', 'register_main_menu');

/**
 * Полное удаление wp-emoji и инлайн-стилей
 */
add_action( 'init', function() {
    // Удаляем скрипт обнаружения эмодзи из head
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
    remove_action( 'admin_print_styles', 'print_emoji_styles' );
    remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
    remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
    remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
    add_filter( 'tiny_mce_plugins', function( $plugins ) {
        if ( is_array( $plugins ) ) {
            return array_diff( $plugins, array( 'wpemoji' ) );
        }
        return array();
    });

    // Удаляем предзагрузку (dns-prefetch) с серверов s.w.org
    add_filter( 'wp_resource_hints', function( $urls, $relation_type ) {
        if ( 'dns-prefetch' === $relation_type ) {
            $emoji_svg_url = apply_filters( 'emoji_svg_url', 'https://s.w.org' );
            $urls = array_diff( $urls, array( $emoji_svg_url ) );
        }
        return $urls;
    }, 10, 2 );
});

// ============================================
// 1. Регистрация Custom Post Type "Тарифы"
// ============================================
function register_pricing_cpt() {
    register_post_type('pricing', array(
        'labels' => array(
            'name' => 'Тарифы',
            'singular_name' => 'Тариф',
            'add_new' => 'Добавить тариф',
            'add_new_item' => 'Добавить новый тариф',
            'edit_item' => 'Редактировать тариф',
            'new_item' => 'Новый тариф',
            'view_item' => 'Просмотр тарифа',
            'search_items' => 'Найти тариф',
            'not_found' => 'Тарифов не найдено',
            'not_found_in_trash' => 'В корзине тарифов не найдено',
        ),
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_position' => 20,
        'menu_icon' => 'dashicons-money-alt',
        'supports' => array('title', 'editor'),
        'has_archive' => false,
        'rewrite' => false,
    ));
}
add_action('init', 'register_pricing_cpt');

// ============================================
// 2. Мета-боксы для полей тарифа
// ============================================
function add_pricing_meta_boxes() {
    add_meta_box(
        'pricing_details',
        'Детали тарифа',
        'render_pricing_meta_box',
        'pricing',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'add_pricing_meta_boxes');

function render_pricing_meta_box($post) {
    wp_nonce_field('pricing_meta_box_nonce', 'pricing_nonce');
    
    $price = get_post_meta($post->ID, '_tariff_price', true);
    $button_url = get_post_meta($post->ID, '_button_url', true);
    $button_text = get_post_meta($post->ID, '_button_text', true);
    if(!$button_text) $button_text = 'Заказать';
    ?>
    <table class="form-table">
        <tr>
            <th><label for="tariff_price">Цена</label></th>
            <td>
                <input type="text" id="tariff_price" name="tariff_price" 
                       value="<?php echo esc_attr($price); ?>" 
                       placeholder="от 15 000 руб/месяц" style="width: 100%; max-width: 400px;">
            </td>
        </tr>
        <tr>
            <th><label for="button_url">Ссылка кнопки</label></th>
            <td>
                <input type="url" id="button_url" name="button_url" 
                       value="<?php echo esc_attr($button_url); ?>" 
                       placeholder="https://example.com/contact" style="width: 100%; max-width: 400px;">
            </td>
        </tr>
        <tr>
            <th><label for="button_text">Текст кнопки</label></th>
            <td>
                <input type="text" id="button_text" name="button_text" 
                       value="<?php echo esc_attr($button_text); ?>" 
                       placeholder="Заказать" style="width: 100%; max-width: 400px;">
            </td>
        </tr>
    </table>
    <?php
}

// ============================================
// 3. Сохранение полей тарифа
// ============================================
function save_pricing_meta($post_id) {
    if(!isset($_POST['pricing_nonce']) || 
       !wp_verify_nonce($_POST['pricing_nonce'], 'pricing_meta_box_nonce')) {
        return;
    }
    
    if(defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if(!current_user_can('edit_post', $post_id)) return;
    if(get_post_type($post_id) !== 'pricing') return;
    
    if(isset($_POST['tariff_price'])) {
        update_post_meta($post_id, '_tariff_price', sanitize_text_field($_POST['tariff_price']));
    }
    if(isset($_POST['button_url'])) {
        update_post_meta($post_id, '_button_url', esc_url_raw($_POST['button_url']));
    }
    if(isset($_POST['button_text'])) {
        update_post_meta($post_id, '_button_text', sanitize_text_field($_POST['button_text']));
    }
}
add_action('save_post_pricing', 'save_pricing_meta');

// ============================================
// 4. Мета-бокс для вводного текста на странице
// ============================================
function add_pricing_page_meta_boxes() {
    add_meta_box(
        'pricing_page_intro',
        'Вводный текст для страницы тарифов',
        'render_pricing_page_meta_box',
        'page',
        'normal',
        'high',
        array('template' => 'page-pricing.php')
    );
}
add_action('add_meta_boxes', 'add_pricing_page_meta_boxes');

function render_pricing_page_meta_box($post) {
    wp_nonce_field('pricing_page_meta_box_nonce', 'pricing_page_nonce');
    
    $intro_title = get_post_meta($post->ID, '_pricing_intro_title', true);
    $intro_text = get_post_meta($post->ID, '_pricing_intro_text', true);
    ?>
    
    <p><strong>Заголовок H2:</strong></p>
    <input type="text" id="pricing_intro_title" name="pricing_intro_title" 
           value="<?php echo esc_attr($intro_title); ?>" 
           style="width: 100%; max-width: 600px; padding: 8px; margin-bottom: 15px;">
    
    <p><strong>Вводный текст:</strong></p>
    <textarea id="pricing_intro_text" name="pricing_intro_text" 
              rows="5" style="width: 100%;"><?php echo esc_textarea($intro_text); ?></textarea>
    
    
    <?php
}


function save_pricing_page_meta($post_id) {
    if(!isset($_POST['pricing_page_nonce']) || 
       !wp_verify_nonce($_POST['pricing_page_nonce'], 'pricing_page_meta_box_nonce')) {
        return;
    }
    
    if(defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if(!current_user_can('edit_post', $post_id)) return;
    if(get_post_type($post_id) !== 'page') return;
    
    $page_template = get_page_template_slug($post_id);
    if($page_template !== 'page-pricing.php') return;
    
    // Сохраняем заголовок H2
    if(isset($_POST['pricing_intro_title'])) {
        update_post_meta($post_id, '_pricing_intro_title', sanitize_text_field($_POST['pricing_intro_title']));
    }
    
    // Сохраняем вводный текст
    if(isset($_POST['pricing_intro_text'])) {
        update_post_meta($post_id, '_pricing_intro_text', wp_kses_post($_POST['pricing_intro_text']));
    }
}
add_action('save_post_page', 'save_pricing_page_meta');



function theme_footer_customizer($wp_customize) {
    
    // Секция
    $wp_customize->add_section('footer_settings', array(
        'title'    => 'Настройки футера',
        'priority' => 100,
    ));
    
    // Поле: Текст копирайта
    $wp_customize->add_setting('footer_copyright', array(
        'default'           => '© 2024 Все права защищены',
        'sanitize_callback' => 'wp_kses_post',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('footer_copyright', array(
        'label'   => 'Текст копирайта',
        'section' => 'footer_settings',
        'type'    => 'textarea',
    ));
    
    // Поле: Телефон
    $wp_customize->add_setting('footer_phone', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ))
    ;$wp_customize->add_control('footer_phone', array(
        'label'   => 'Телефон',
        'section' => 'footer_settings',
        'type'    => 'text',
    ));
    
    // Поле: Email
    $wp_customize->add_setting('footer_email', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_email',
    ));
    
    $wp_customize->add_control('footer_email', array(
        'label'   => 'Email',
        'section' => 'footer_settings',
        'type'    => 'email',
    ));
    // Поле: Соцсети (HTML)
    $wp_customize->add_setting('footer_social', array(
        'default'           => '',
        'sanitize_callback' => 'wp_kses_post',
    ));
    
    $wp_customize->add_control('footer_social', array(
        'label'   => 'Соцсети (HTML код)',
        'section' => 'footer_settings',
        'type'    => 'textarea',
        'description' => 'Вставьте HTML код кнопок соцсетей',
    ));
}
add_action('customize_register', 'theme_footer_customizer');


// Подключение доп полей

require_once(ABSPATH . 'wp-content/themes/lihweb/inc/lihweb-func/lw-fields.php');


// ============================================
// РЕГИСТРАЦИЯ НАСТРОЕК ФУТЕРА
// ============================================
function register_footer_settings() {
    // Регистрируем настройки
    register_setting('footer_settings_group', 'footer_company_name');
    register_setting('footer_settings_group', 'footer_company_desc');
    register_setting('footer_settings_group', 'footer_logo_url');
    register_setting('footer_settings_group', 'footer_phone');
    register_setting('footer_settings_group', 'footer_email');
    register_setting('footer_settings_group', 'footer_address');
    register_setting('footer_settings_group', 'footer_work_hours');
    register_setting('footer_settings_group', 'footer_copyright');
    
    // Социальные сети
    register_setting('footer_settings_group', 'footer_social_yandex');
    register_setting('footer_settings_group', 'footer_social_google');
    register_setting('footer_settings_group', 'footer_social_vk');
    register_setting('footer_settings_group', 'footer_social_telegram');
    
    // Колонки с ссылками
    register_setting('footer_settings_group', 'footer_services_links');
    register_setting('footer_settings_group', 'footer_company_links');
    register_setting('footer_settings_group', 'footer_privacy_url');
    register_setting('footer_settings_group', 'footer_contract_url');
    
    // Форма
    register_setting('footer_settings_group', 'footer_form_title');
    register_setting('footer_settings_group', 'footer_form_subtitle');
    register_setting('footer_settings_group', 'footer_form_button_text');
}
add_action('admin_init', 'register_footer_settings');

// ============================================
// СТРАНИЦА НАСТРОЕК ФУТЕРА
// ============================================
function add_footer_settings_page() {
    add_theme_page(
        'Настройки футера',
        'Настройки футера',
        'manage_options',
        'footer-settings',
        'render_footer_settings_page'
    );
}
add_action('admin_menu', 'add_footer_settings_page');

function render_footer_settings_page() {
    ?>
    <div class="wrap">
        <h1>Настройки футера</h1>
        <form method="post" action="options.php">
            <?php settings_fields('footer_settings_group'); ?>
            
            <table class="form-table">
                <!-- Основная информация -->
                <tr>
                    <th colspan="2"><h2>Основная информация</h2></th>
                </tr>
                <tr>
                    <th><label>Название компании</label></th>
                    <td>
                        <input type="text" name="footer_company_name" 
                               value="<?php echo esc_attr(get_option('footer_company_name', 'АМПЛИТУДА')); ?>" 
                               class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th><label>Описание</label></th>
                    <td>
                        <textarea name="footer_company_desc" rows="3" class="large-text"><?php 
                            echo esc_textarea(get_option('footer_company_desc', 'SEO-агентство в Екатеринбурге. 8 лет выводим сайты в ТОП и увеличиваем продажи клиентов.')); 
                        ?></textarea>
                    </td>
                </tr>
                <tr>
                    <th><label>URL логотипа</label></th>
                    <td>
                        <input type="text" name="footer_logo_url" 
                               value="<?php echo esc_url(get_option('footer_logo_url')); ?>" 
                               class="regular-text">
                        <p class="description">Загрузите логотип в Медиафайлы и вставьте ссылку</p>
                    </td>
                </tr>
                
                <!-- Контакты -->
                <tr>
                    <th colspan="2"><h2>Контактная информация</h2></th>
                </tr>
                <tr>
                    <th><label>Телефон</label></th>
                    <td>
                        <input type="text" name="footer_phone" 
                               value="<?php echo esc_attr(get_option('footer_phone', '+7 (961) 776-21-26')); ?>" 
                               class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th><label>Email</label></th>
                    <td>
                        <input type="email" name="footer_email" 
                               value="<?php echo esc_attr(get_option('footer_email', 'info@amplituda-seo.ru')); ?>" 
                               class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th><label>Адрес</label></th>
                    <td>
                        <input type="text" name="footer_address" 
                               value="<?php echo esc_attr(get_option('footer_address', 'г. Екатеринбург, ул. Малышева, 51')); ?>" 
                               class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th><label>Часы работы</label></th>
                    <td>
                        <input type="text" name="footer_work_hours" 
                               value="<?php echo esc_attr(get_option('footer_work_hours', 'пн-пт: 9:00-19:00')); ?>" 
                               class="regular-text">
                    </td>
                </tr>
                
                <!-- Социальные сети -->
                <tr>
                    <th colspan="2"><h2>Социальные сети</h2></th>
                </tr>
                <tr>
                    <th><label>ВКонтакте</label></th>
                    <td>
                        <input type="url" name="footer_social_vk" 
                               value="<?php echo esc_url(get_option('footer_social_vk')); ?>" 
                               class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th><label>Telegram</label></th>
                    <td>
                        <input type="url" name="footer_social_telegram" 
                               value="<?php echo esc_url(get_option('footer_social_telegram')); ?>" 
                               class="regular-text">
                    </td>
                </tr>
                
                <!-- Ссылки в колонках -->
                
                <tr>
    <th><label>Компания (каждая с новой строки)</label></th>
    <td>
        <textarea name="footer_company_links" rows="6" class="large-text"><?php 
            echo esc_textarea(get_option('footer_company_links', "О компании|/o-kompanii\nРезультаты|/rezultaty\nОтзывы клиентов|/otzyvy\nТарифы|/tarify\nБлог|/blog\nКонтакты|/kontakty")); 
        ?></textarea>
        <p class="description"><strong>Формат: Текст ссылки|URL</strong><br>
        Пример:<br>
        О компании|/o-kompanii<br>
        Результаты|https://site.com/results</p>
    </td>
</tr>
                <tr>
                    <th><label>URL Политики конфиденциальности</label></th>
                    <td>
                        <input type="url" name="footer_privacy_url" 
                               value="<?php echo esc_url(get_option('footer_privacy_url')); ?>" 
                               class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th><label>URL Договора оферты</label></th>
                    <td>
                        <input type="url" name="footer_contract_url" 
                               value="<?php echo esc_url(get_option('footer_contract_url')); ?>" 
                               class="regular-text">
                    </td>
                </tr>
                
                <!-- Форма -->
                <tr>
                    <th colspan="2"><h2>Форма обратной связи</h2></th>
                </tr>
                <tr>
                    <th><label>Заголовок формы</label></th>
                    <td>
                        <input type="text" name="footer_form_title" 
                               value="<?php echo esc_attr(get_option('footer_form_title', 'Напишите нам')); ?>" 
                               class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th><label>Подзаголовок</label></th>
                    <td>
                        <input type="text" name="footer_form_subtitle" 
                               value="<?php echo esc_attr(get_option('footer_form_subtitle', 'Ответим в течение 15 минут в рабочее время')); ?>" 
                               class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th><label>Текст кнопки</label></th>
                    <td>
                        <input type="text" name="footer_form_button_text" 
                               value="<?php echo esc_attr(get_option('footer_form_button_text', 'Отправить сообщение')); ?>" 
                               class="regular-text">
                    </td>
                </tr>
                
                <!-- Копирайт -->
                <tr>
                    <th colspan="2"><h2>Копирайт</h2></th>
                </tr>
                <tr>
                    <th><label>Текст копирайта</label></th>
                    <td>
                        <input type="text" name="footer_copyright" 
                               value="<?php echo esc_attr(get_option('footer_copyright', '© 2017-2025 Амплитуда. Все права защищены.')); ?>" 
                               class="regular-text">
                    </td>
                </tr>
            </table>
            
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}




add_action('wp_ajax_load_quiz_steps', 'load_quiz_steps_callback');
add_action('wp_ajax_nopriv_load_quiz_steps', 'load_quiz_steps_callback');

function load_quiz_steps_callback() {
    ?>
    <div class="quiz-progress-bar" id="quizProgress" style="display: none;">
        <div class="quiz-progress-line" style="width: 20%;"></div>
    </div>
    
    <div class="quiz-nav-header" style="display: none;">
        <span class="quiz-question-counter">Вопрос <span id="currentQuestionNum">1</span> из 5</span>
        <div class="quiz-dots">
            <span class="q-dot active"></span>
            <span class="q-dot"></span>
            <span class="q-dot"></span>
            <span class="q-dot"></span>
            <span class="q-dot"></span>
        </div>
    </div>

    <div class="quiz-screen" data-screen="1">
        <div class="quiz-q-title">Какой тип сайта вы хотите продвигать?</div>
        <p class="quiz-q-subtitle">Выберите один вариант</p>
        <div class="quiz-options-grid">
            <label class="quiz-option">
                <input type="radio" name="q1" value="Интернет-магазин">
                <span class="q-opt-box">
                    <span class="q-icon">🛒</span>
                    <span class="q-text">Интернет-магазин</span>
                    <img class="q-check-icon" src="/wp-content/themes/lihweb/images/icons/icon-list-item-r.svg" alt="check">
                </span>
            </label>
            <label class="quiz-option">
                <input type="radio" name="q1" value="Корпоративный сайт / услуги">
                <span class="q-opt-box">
                    <span class="q-icon">💼</span>
                    <span class="q-text">Корпоративный сайт / услуги</span>
                    <img class="q-check-icon" src="/wp-content/themes/lihweb/images/icons/icon-list-item-r.svg" alt="check">
                </span>
            </label>
            <label class="quiz-option">
                <input type="radio" name="q1" value="Сайт визитка">
                <span class="q-opt-box">
                    <span class="q-icon">📄</span>
                    <span class="q-text">Сайт визитка</span>
                    <img class="q-check-icon" src="/wp-content/themes/lihweb/images/icons/icon-list-item-r.svg" alt="check">
                </span>
            </label>
            <label class="quiz-option">
                <input type="radio" name="q1" value="Информационный портал">
                <span class="q-opt-box">
                    <span class="q-icon">📰</span>
                    <span class="q-text">Информационный портал</span>
                    <img class="q-check-icon" src="/wp-content/themes/lihweb/images/icons/icon-list-item-r.svg" alt="check">
                </span>
            </label>
            <label class="quiz-option">
                <input type="radio" name="q1" value="еще нет сайта">
                <span class="q-opt-box">
                    <span class="q-icon">❌</span>
                    <span class="q-text">еще нет сайта</span>
                    <img class="q-check-icon" src="/wp-content/themes/lihweb/images/icons/icon-list-item-r.svg" alt="check">
                </span>
            </label>
        </div>
    </div>

    <div class="quiz-screen" data-screen="2">
        <div class="quiz-q-title">В какой нише работает ваш бизнес?</div>
        <p class="quiz-q-subtitle">Это поможет оценить конкуренцию</p>
        <div class="quiz-options-grid">
            <label class="quiz-option">
                <input type="radio" name="q2" value="Строительство и ремонт">
                <span class="q-opt-box">
                    <span class="q-icon">🏗️</span>
                    <span class="q-text">Строительство и ремонт</span>
                    <img class="q-check-icon" src="/wp-content/themes/lihweb/images/icons/icon-list-item-r.svg" alt="check">
                </span>
            </label>
            <label class="quiz-option">
                <input type="radio" name="q2" value="Медицина и красота">
                <span class="q-opt-box">
                    <span class="q-icon">🩺</span>
                    <span class="q-text">Медицина и красота</span>
                    <img class="q-check-icon" src="/wp-content/themes/lihweb/images/icons/icon-list-item-r.svg" alt="check">
                </span>
            </label>
            <label class="quiz-option">
                <input type="radio" name="q2" value="Юридические услуги">
                <span class="q-opt-box">
                    <span class="q-icon">⚖️</span>
                    <span class="q-text">Юридические услуги</span>
                    <img class="q-check-icon" src="/wp-content/themes/lihweb/images/icons/icon-list-item-r.svg" alt="check">
                </span>
            </label>
            <label class="quiz-option">
                <input type="radio" name="q2" value="Торговля(товары)">
                <span class="q-opt-box">
                    <span class="q-icon">🛍️</span>
                    <span class="q-text">Торговля(товары)</span>
                    <img class="q-check-icon" src="/wp-content/themes/lihweb/images/icons/icon-list-item-r.svg" alt="check">
                </span>
            </label>
            <label class="quiz-option">
                <input type="radio" name="q2" value="Другая ниша">
                <span class="q-opt-box">
                    <span class="q-icon">🌐</span>
                    <span class="q-text">Другая ниша</span>
                    <img class="q-check-icon" src="/wp-content/themes/lihweb/images/icons/icon-list-item-r.svg" alt="check">
                </span>
            </label>
        </div>
    </div>

    <div class="quiz-screen" data-screen="3">
        <div class="quiz-q-title">Каков сейчас трафик вашего сайта?</div>
        <p class="quiz-q-subtitle">Оцените примерное количество посетителей в месяц</p>
        <div class="quiz-options-grid">
            <label class="quiz-option">
                <input type="radio" name="q3" value="менее 100 чел/мес">
                <span class="q-opt-box"><span class="q-text">менее 100 чел/мес</span><img class="q-check-icon" src="/wp-content/themes/lihweb/images/icons/icon-list-item-r.svg" alt="check"></span>
            </label>
            <label class="quiz-option">
                <input type="radio" name="q3" value="100-500чел/мес">
                <span class="q-opt-box"><span class="q-text">100-500 чел/мес</span><img class="q-check-icon" src="/wp-content/themes/lihweb/images/icons/icon-list-item-r.svg" alt="check"></span>
            </label>
            <label class="quiz-option">
                <input type="radio" name="q3" value="500-2000чел/мес">
                <span class="q-opt-box"><span class="q-text">500-2000 чел/мес</span><img class="q-check-icon" src="/wp-content/themes/lihweb/images/icons/icon-list-item-r.svg" alt="check"></span>
            </label>
            <label class="quiz-option">
                <input type="radio" name="q3" value="более 2000 чел/мес">
                <span class="q-opt-box"><span class="q-text">более 2000 чел/мес</span><img class="q-check-icon" src="/wp-content/themes/lihweb/images/icons/icon-list-item-r.svg" alt="check"></span>
            </label>
            <label class="quiz-option">
                <input type="radio" name="q3" value="Не знаю/нет сайта">
                <span class="q-opt-box"><span class="q-text">Не знаю / нет сайта</span><img class="q-check-icon" src="/wp-content/themes/lihweb/images/icons/icon-list-item-r.svg" alt="check"></span>
            </label>
        </div>
    </div>
    <div class="quiz-screen" data-screen="4">
        <div class="quiz-q-title">Какова ваша главная цель?</div>
        <p class="quiz-q-subtitle">Выберите приоритет продвижения</p>
        <div class="quiz-options-grid">
            <label class="quiz-option">
                <input type="radio" name="q4" value="Больше звонков и заявок">
                <span class="q-opt-box"><span class="q-text">Больше звонков и заявок</span><img class="q-check-icon" src="/wp-content/themes/lihweb/images/icons/icon-list-item-r.svg" alt="check"></span>
            </label>
            <label class="quiz-option">
                <input type="radio" name="q4" value="Рост трафика на сайт">
                <span class="q-opt-box"><span class="q-text">Рост трафика на сайт</span><img class="q-check-icon" src="/wp-content/themes/lihweb/images/icons/icon-list-item-r.svg" alt="check"></span>
            </label>
            <label class="quiz-option">
                <input type="radio" name="q4" value="Выйти в ТОП по ключевым словам">
                <span class="q-opt-box"><span class="q-text">Выйти в ТОП по ключевым словам</span><img class="q-check-icon" src="/wp-content/themes/lihweb/images/icons/icon-list-item-r.svg" alt="check"></span>
            </label>
            <label class="quiz-option">
                <input type="radio" name="q4" value="Обогнать конкурентов">
                <span class="q-opt-box"><span class="q-text">Обогнать конкурентов</span><img class="q-check-icon" src="/wp-content/themes/lihweb/images/icons/icon-list-item-r.svg" alt="check"></span>
            </label>
            <label class="quiz-option">
                <input type="radio" name="q4" value="Комплексное развитие">
                <span class="q-opt-box"><span class="q-text">Комплексное развитие</span><img class="q-check-icon" src="/wp-content/themes/lihweb/images/icons/icon-list-item-r.svg" alt="check"></span>
            </label>
        </div>
    </div>

    <div class="quiz-screen" data-screen="5">
        <div class="quiz-q-title">Какой бюджет вы рассматриваете?</div>
        <p class="quiz-q-subtitle">Ориентировочный бюджет в месяц на SEO</p>
        <div class="quiz-options-grid">
            <label class="quiz-option">
                <input type="radio" name="q5" value="20 000 рублей/мес">
                <span class="q-opt-box"><span class="q-text">20 000 рублей/мес</span><img class="q-check-icon" src="/wp-content/themes/lihweb/images/icons/icon-list-item-r.svg" alt="check"></span>
            </label>
            <label class="quiz-option">
                <input type="radio" name="q5" value="20000-30000 рублей/месяц">
                <span class="q-opt-box"><span class="q-text">20 000 - 30 000 рублей/мес</span><img class="q-check-icon" src="/wp-content/themes/lihweb/images/icons/icon-list-item-r.svg" alt="check"></span>
            </label>
            <label class="quiz-option">
                <input type="radio" name="q5" value="30000-60000 рублей/мес">
                <span class="q-opt-box"><span class="q-text">30 000 - 60 000 рублей/мес</span><img class="q-check-icon" src="/wp-content/themes/lihweb/images/icons/icon-list-item-r.svg" alt="check"></span>
            </label>
            <label class="quiz-option">
                <input type="radio" name="q5" value="более 60 000 рублей/месяц">
                <span class="q-opt-box"><span class="q-text">более 60 000 рублей/мес</span><img class="q-check-icon" src="/wp-content/themes/lihweb/images/icons/icon-list-item-r.svg" alt="check"></span>
            </label>
            <label class="quiz-option">
                <input type="radio" name="q5" value="Затрудняюсь ответить">
                <span class="q-opt-box"><span class="q-text">Затрудняюсь ответить</span><img class="q-check-icon" src="/wp-content/themes/lihweb/images/icons/icon-list-item-r.svg" alt="check"></span>
            </label>
        </div>
    </div>

    <div class="quiz-screen" data-screen="6">
        <div class="quiz-result-box">
            <div class="quiz-tariff-container" id="quizCalculatedTariff">
                <div class="quiz-tariff-card dynamic-tariff" id="tariff-start" style="display: none;">
                    <span class="badge-rec">Рекомендуемый тариф</span>
                    <h5>Тариф «Старт»</h5>
                    <p class="tariff-descr-top">Для небольших сайтов и старта продвижения</p>
                    <div class="price">20 000 ₽/мес</div>
                    <ul class="tariff-features-list">
                        <li>Технический аудит сайта</li>
                        <li>Семантическое ядро до 200 запросов</li>
                        <li>Оптимизация до 10 страниц</li>
                        <li>Настройка метатегов</li>
                        <li>Базовая ссылочная стратегия</li>
                        <li>Ежемесячный отчёт</li>
                        <li>Поддержка по email</li>
                    </ul>
                </div>
                <div class="quiz-tariff-card dynamic-tariff" id="tariff-garant" style="display: none;">
                    <span class="badge-rec">Рекомендуемый тариф</span>
                    <h5>Тариф «Гарантия»</h5>
                    <p class="tariff-descr-top">Оптимальный выбор для среднего бизнеса</p>
                    <div class="price">30 000 ₽/мес</div>
                    <ul class="tariff-features-list">
                        <li class="fw-bold">Всё из тарифа «Старт»</li>
                        <li>Семантическое ядро до 500 запросов</li>
                        <li>Оптимизация до 30 страниц</li>
                        <li>Контент: 4 статьи в месяц</li>
                        <li>Ссылочное продвижение</li>
                        <li>Крауд-маркетинг</li>
                        <li>Персональный менеджер</li>
                    </ul>
                </div>
            </div>
            
            <div class="quiz-form-wrapper">
                <div class="complete-quiz-title">Почти готово! 🎉</div>
                <p class="form-descr">Оставьте контакты, и мы пришлём детальное предложение + сделаем бесплатный аудит вашего сайта</p>
                
                <form id="quizLeadForm">
                    <input type="hidden" name="recommended_tariff" id="hiddenTariffInput" value="">
                    <div class="form-group">
                        <input type="text" name="quiz_name" placeholder="Ваше ФИО" required>
                    </div>
                    <div class="form-group">
                        <input type="tel" name="quiz_phone" placeholder="Номер телефона" required>
                    </div>
                    <button type="submit" class="quiz-btn-submit">Получить предложение + аудит бесплатно</button>
                    <p class="privacy-notice">Нажимая кнопку, вы соглашаетесь с <a href="/privacy-policy/" target="_blank">политикой конфиденциальности</a></p>
                </form>
            </div>
        </div>
    </div>

    <div class="quiz-footer" style="display: none;">
        <button type="button" class="quiz-btn-back" id="quizBackBtn" style="visibility: hidden;">Назад</button>
        <button type="button" class="quiz-btn-next" id="quizNextBtn" disabled>Далее</button>
    </div>
    <?php
    wp_die();
}


function handle_quiz_submission() {
    $name  = isset($_POST['quiz_name']) ? sanitize_text_field($_POST['quiz_name']) : '';
    $phone = isset($_POST['quiz_phone']) ? sanitize_text_field($_POST['quiz_phone']) : '';

    $answers = [];
    $answers['Тип сайта'] = isset($_POST['question_1']) ? sanitize_text_field($_POST['question_1']) : 'Не выбрано';
    $answers['Ниша бизнеса'] = isset($_POST['question_2']) ? sanitize_text_field($_POST['question_2']) : 'Не выбрано';
    $answers['Текущий трафик'] = isset($_POST['question_3']) ? sanitize_text_field($_POST['question_3']) : 'Не выбрано';
    $answers['Главная цель'] = isset($_POST['question_4']) ? sanitize_text_field($_POST['question_4']) : 'Не выбрано';
    $answers['Бюджет в месяц'] = isset($_POST['question_5']) ? sanitize_text_field($_POST['question_5']) : 'Не выбрано';

    $to = get_option('admin_email');
    $subject = '🔥 Новый лид из Кастомного Квиза!';
    
    $message = "<h2>Данные клиента:</h2>";
    $message .= "<p><b>Имя:</b> $name</p>";
    $message .= "<p><b>Телефон:</b> $phone</p><br>";
    $message .= "<h2>Ответы на вопросы квиза:</h2>";
    
    foreach ($answers as $question => $answer) {
        $message .= "<p><b>$question:</b> $answer</p>";
    }

    $headers = array('Content-Type: text/html; charset=UTF-8');

    wp_mail($to, $subject, $message, $headers);

    echo 'success';
    wp_die();
}
add_action('wp_ajax_submit_quiz_action', 'handle_quiz_submission');
add_action('wp_ajax_nopriv_submit_quiz_action', 'handle_quiz_submission');




add_action('wp_ajax_send_site_form', 'send_site_form_handler');
add_action('wp_ajax_nopriv_send_site_form', 'send_site_form_handler');

function send_site_form_handler() {
    $to = 'info@ampseo.ru';
    
    // Собираем все пришедшие данные
    $name = sanitize_text_field($_POST['name'] ?? $_POST['quiz_name'] ?? 'Не указано');
    $phone = sanitize_text_field($_POST['phone'] ?? $_POST['quiz_phone'] ?? 'Не указано');
    $message_text = sanitize_textarea_field($_POST['message'] ?? 'Без сообщения');
    $tariff = sanitize_text_field($_POST['recommended_tariff'] ?? $_POST['tariff_name'] ?? '');

    $subject = 'Новая заявка с сайта';
    $message = "Имя: $name\nТелефон: $phone\n";
    
    if ($tariff) $message .= "Тариф: $tariff\n";
    if ($message_text !== 'Без сообщения') $message .= "Сообщение: $message_text\n";

    if (wp_mail($to, $subject, $message)) {
        wp_send_json_success('Мы получили вашу заявку и свяжемся в ближайшее время!');
    } else {
        wp_send_json_error('Ошибка при отправке.');
    }
}


add_action('wp_ajax_get_modal_form', 'get_modal_form_handler');
add_action('wp_ajax_nopriv_get_modal_form', 'get_modal_form_handler');

function get_modal_form_handler() {
    $type = sanitize_text_field($_POST['type']);
    $tariff = sanitize_text_field($_POST['tariff']);

    $title = ($tariff) ? "Заказать тариф: " . $tariff : "Получить аудит";
    
    ob_start(); ?>
    <div class="modal-content">
        <span class="close-modal">&times;</span>
        <h3><?php echo $title; ?></h3>
        <form id="ajax-form">
    <input type="hidden" name="action" value="send_site_form">
    <input type="hidden" name="form_type" value="<?php echo esc_attr($type); ?>">
    <input type="hidden" name="tariff_name" value="<?php echo esc_attr($tariff); ?>">
    
    <input type="text" name="name" placeholder="Ваше Имя" required>
    <input type="tel" name="phone" placeholder="+7 (___) ___-__-__" required>
    <input type="email" name="email" placeholder="Email (необязательно)">
    <button type="submit">Отправить заявку</button>
    <div class="form-policy">Отправляя заявку вы даете согласие на <a target="_blank" href="policy">обработку пероснальных данных</a>.</div>
<input type="hidden" name="price" value="<?php echo esc_attr($_POST['price'] ?? ''); ?>">
</form>
        <div id="form-response"></div>
    </div>
    <?php
    echo ob_get_clean();
    wp_die();
}



add_action('wp_footer', function() {
    echo '<script defer src="'. get_stylesheet_directory_uri() .'/js/jquery.inputmask.min.js"></script>';
});


add_action( 'wp_enqueue_scripts', function() {
    wp_dequeue_style( 'global-styles' );
}, 100 );


add_action( 'wp_enqueue_scripts', function() {
    wp_dequeue_style( 'wp-block-library' );
    wp_dequeue_style( 'wp-block-library-theme' );
    wp_dequeue_style( 'classic-theme-styles' );
}, 100 );

add_action('get_header', function() {
    ob_start(function($html) {
        $styles_to_remove = [
            '/<style id="wp-img-auto-sizes-contain-inline-css">.*?<\/style>/is',
            '/<style id="global-styles-inline-css">.*?<\/style>/is'
        ];
        
        return preg_replace($styles_to_remove, '', $html);
    });
});

add_action('wp_footer', function() {
    if (ob_get_level() > 0) {
        ob_end_flush();
    }
});


add_action('template_redirect', function() {
    ob_start(function($buffer) {
        $pattern = '/<style id="global-styles-inline-css".*?<\/style>/is';
        return preg_replace($pattern, '', $buffer);
    });
});
remove_action('wp_head', 'feed_links', 2);
remove_action('wp_head', 'feed_links_extra', 3);


// Автоматический редирект URL с больших букв на маленькие
add_action('template_redirect', 'redirect_to_lowercase_url');
function redirect_to_lowercase_url() {
    // Не трогаем админку
    if (is_admin()) {
        return;
    }

    $request_uri = $_SERVER['REQUEST_URI'];
    
    // Получаем путь без GET-параметров (все, что до знака ?)
    $path = current(explode('?', $request_uri));

    // Если в пути есть заглавные буквы
    if (preg_match('/[A-Z]/', $path)) {
        // Переводим весь URL в нижний регистр
        $lowercase_url = strtolower($request_uri);
        
        // Редиректим пользователя
        wp_redirect(home_url($lowercase_url), 301);
        exit();
    }
}



function add_menu_link_attributes( $atts, $item, $args ) {
    if ( $args->theme_location == 'header-menu' ) {
        $atts['itemprop'] = 'url';
    }
    return $atts;
}
add_filter( 'nav_menu_link_attributes', 'add_menu_link_attributes', 10, 3 );


function add_menu_title_attributes( $title, $item, $args, $depth ) {
    if ( $args->theme_location == 'header-menu' ) {
        $title = '<span itemprop="name">' . $title . '</span>';
    }
    return $title;
}
add_filter( 'nav_menu_item_title', 'add_menu_title_attributes', 10, 4 );



add_filter('script_loader_tag', 'add_defer_attribute_to_jquery', 10, 2);

function add_defer_attribute_to_jquery($tag, $handle) {
    $scripts_to_defer = array('jquery-core', 'jquery-migrate');

    if (in_array($handle, $scripts_to_defer)) {
        if (false === strpos($tag, 'defer')) {
            $tag = str_replace(' src', ' defer src', $tag);
        }
    }
    
    return $tag;
}
add_action('wp_print_styles', 'remove_inter_font', 100);
function remove_inter_font() {
    // WordPress убирает из ID слово "-css", поэтому ищем вероятные варианты названия
    wp_dequeue_style('inter');
    wp_dequeue_style('inter-font');
    wp_dequeue_style('google-fonts');
    wp_dequeue_style('twentytwentyfour-fonts'); // Если у вас стандартная тема 2024
}
