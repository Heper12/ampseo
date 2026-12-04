<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package lihweb
 */

?>

	<?php
// Если файл вызывается напрямую
if (!defined('ABSPATH')) exit;
?>
<div class="zvonok-container">
    <div class="zvonok">
        <div class="zvonok-content">
            <div class="zvonok-title">
                <p class="zvonok-gltitle">Готовы вывести ваш сайт в ТОП?</p>
                <p class="zvonok-subtitle">Позвоните прямо сейчас — первая консультация бесплатна</p>
            </div>
            <div class="zvonok-tel">
                <a href="tel:+79617762126">
                    <img src="/wp-content/themes/lihweb/images/icons/phone-icon.svg" alt="Телефон иконка" title="Телефон" width="20" height="20">
                    <span class="phone-number">+7 (961) 776-21-26</span>
                </a>
            </div>
        </div>
    </div>
</div>
<footer class="site-footer"  itemscope itemtype="https://schema.org/WPFooter">
    <div class="footer-container">
        <div class="footer-top">
            <div class="footer-grid">
                <div class="footer-column footer-logo-col">
                    <?php 
                    $logo_url = get_option('footer_logo_url');
                    $company_name = get_option('footer_company_name', 'АМПЛИТУДА');
                    $company_desc = get_option('footer_company_desc', 'SEO-агентство в Екатеринбурге. 8 лет выводим сайты в ТОП и увеличиваем продажи клиентов.');
                    ?>
                    
                    <?php if($logo_url): ?>
                        <div class="footer-logo">
                            <img src="/wp-content/themes/lihweb/images/logo-amp.avif" alt="<?php echo esc_attr($company_name); ?>">
                        </div>
                    <?php else: ?>
                        <div class="footer-logo-text">
                            <strong><?php echo esc_html($company_name); ?></strong>
                            <span>Максимальный результат</span>
                        </div>
                    <?php endif; ?>
                    
                    <p class="footer-desc"><?php echo esc_html($company_desc); ?></p>
                    
                    <div class="footer-socials">
                        <?php if(get_option('footer_social_vk')): ?>
                            <a href="<?php echo esc_url(get_option('footer_social_vk')); ?>" 
                               class="social-link" target="_blank" rel="nofollow" title="ВКонтакте">ВК</a>
                        <?php endif; ?>
                        
                        <?php if(get_option('footer_social_telegram')): ?>
                            <a href="<?php echo esc_url(get_option('footer_social_telegram')); ?>" 
                               class="social-link" target="_blank" rel="nofollow" title="Telegram">TG</a>
                        <?php endif; ?>
                        <a target="_blank" href="https://t.me/alexgag86" aria-label="Написать в телеграмм"> <svg width="32" height="32" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
    <path d="M1.108 7.617C5.4 5.768 8.262 4.55 9.694 3.961c4.088-1.682 4.938-1.974 5.492-1.984.68-.011.86.551.804 1.137-.221 2.302-1.18 7.887-1.668 10.465-.43 2.277-1.958 1.292-3.338.397-1.296-.84-2.028-1.362-3.286-2.182-1.453-.947-.511-1.467.317-2.318.217-.223 3.984-3.61 4.057-3.918.06-.256-.167-.333-.373-.286-.13.029-2.2 1.382-6.21 4.058-.588.399-1.12.593-1.597.583-.66-.014-2.26-.583-3.88-1.492-.097-.277.399-.53 1.096-.804z" fill="#000"></path>
</svg></a>
                    </div>
                </div>
                
                
                <div class="footer-column">
                    <div class="footer-column-title company-title">КОМПАНИЯ</div>
                    <ul class="footer-links">
    <?php 
    $company_links = get_option('footer_company_links');
    if($company_links):
        $company_array = explode("\n", $company_links);
        foreach($company_array as $link):
            $link = trim($link);
            if($link):
                // Разделяем по символу |
                $parts = explode('|', $link);
                $link_text = trim($parts[0]);
                $link_url = isset($parts[1]) ? trim($parts[1]) : '#';
        ?>
            <li>
                <a href="<?php echo esc_url($link_url); ?>">
                    <?php echo esc_html($link_text); ?>
                </a>
            </li>
        <?php 
            endif;
        endforeach;
    endif;
    ?>
</ul>
                </div>
                <div class="footer-column">
                    <div class="footer-column-title contacts-title">КОНТАКТЫ</div>
                    <ul class="footer-contacts">
                        <?php if(get_option('footer_phone')): ?>
                            <li class="contact-item phone">
                                <img src="/wp-content/themes/lihweb/images/icons/phone-icon.svg" alt="Телефон иконка" title="Телефон" width="20" height="20">
                                <a href="tel:<?php echo preg_replace('/[^0-9]/', '', get_option('footer_phone')); ?>">
                                    <?php echo esc_html(get_option('footer_phone')); ?>
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <?php if(get_option('footer_email')): ?>
                            <li class="contact-item email">
                                <img src="/wp-content/themes/lihweb/images/icons/mail-icon.svg" alt="Почта иконка" title="Почта" width="20" height="20">
                                <a href="mailto:<?php echo esc_attr(get_option('footer_email')); ?>">
                                    <?php echo esc_html(get_option('footer_email')); ?>
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <?php if(get_option('footer_address')): ?>
                            <li class="contact-item address">
                                <img src="/wp-content/themes/lihweb/images/icons/loaclity-icon.svg" alt="Адресс иконка" title="Адресс" width="20" height="20">
                                <?php echo esc_html(get_option('footer_address')); ?>
                            </li>
                        <?php endif; ?>
                        
                        <?php if(get_option('footer_work_hours')): ?>
                            <li class="contact-item hours">
                                <img src="/wp-content/themes/lihweb/images/icons/time-icon.svg" alt="Время работы иконка" title="Время работы" width="20" height="20">
                                <?php echo esc_html(get_option('footer_work_hours')); ?>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
        <div class="footer__contact_main">
            <div class="contact__main-item">ИП Гагашкин Александр Юрьевич</div>
            <div class="contact__main-item">ОГРНИП: 318665800232456</div>
            <div class="contact__main-item">ИНН: 662006066486</div>
        </div>
        <div class="footer-form-section">
            <div class="footer-form-container">
                <div class="footer-form-info">
                    <div class="form-title"><?php echo esc_html(get_option('footer_form_title', 'Напишите нам')); ?></div>
                    <p class="form-subtitle"><?php echo esc_html(get_option('footer_form_subtitle', 'Ответим в течение 15 минут в рабочее время')); ?></p>
                </div>
                
                <form class="footer-contact-form" action="#" method="post">
                    <div class="form-row">
                        <input type="text" name="name" placeholder="Ваше имя" required>
                        <input type="tel" name="phone" placeholder="Ваш телефон" required>
                    </div>
                    <div class="form-row">
                        <textarea name="message" placeholder="Опишите задачу (необязательно)" rows="3"></textarea>
                    </div>
                    <div class="form-row">
                        <button type="submit" class="submit-btn">
                            <img src="/wp-content/themes/lihweb/images/icons/send-icon.svg" alt="Отправить иконка" title="Отправить" width="16" height="16">
                            <?php echo esc_html(get_option('footer_form_button_text', 'Отправить сообщение')); ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="footer-bottom-content">
                <div class="copyright">
                    <?php echo esc_html(get_option('footer_copyright', '© 2017-2025 Амплитуда. Все права защищены.')); ?>
                </div>
                
                <div class="footer-legal">
                    <?php if(get_option('footer_privacy_url')): ?>
                        <a href="<?php echo esc_url(get_option('footer_privacy_url')); ?>">Политика конфиденциальности</a>
                    <?php endif; ?>
                    
                    <?php if(get_option('footer_contract_url')): ?>
                        <a href="<?php echo esc_url(get_option('footer_contract_url')); ?>">Договор оферты</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</footer>
<div id="cookie-notice" class="cookie-notice" style="display: none;">
    <div class="cookie-content">
        <div>Этот сайт использует файлы Cookies.</div>
        <p>Продолжая использовать сайт, вы <a href="/ispolzovanie-cookies/">соглашаетесь на обработку ваших персональных данных и файлов cookie</a>, с помощью сервиса «Яндекс Метрика» и Google Analytics в соответствии с <a href="/policy/">Политикой по обработке персональных данных</a>.</p>
        <button id="accept-cookies" class="btn-ok">ОК</button>
    </div>
</div>
<div class="msg-widget" id="msgWidget">
  <ul class="msg-widget__menu" id="msgWidgetMenu">
    <li>
      <a aria-label="Написать в Телеграмм" class="msg-widget__item" href="https://t.me/alexgag86" target="_blank" rel="noopener" tabindex="-1">
        <span class="msg-widget__icon"><img src="<?echo esc_url(get_template_directory_uri());?>/images/telegram.svg" alt="" width="56" height="56"></span>
      </a>
    </li>
    <li>
      <a aria-label="Написать в Макс" class="msg-widget__item" href="https://max.ru/u/f9LHodD0cOKgleu5-mYLrQE0tyzAYUzC-1ueLTEVkjAnpR1nCQ1S9Hcy1J0" target="_blank" rel="noopener" tabindex="-1">
        <span class="msg-widget__icon"><img src="<?echo esc_url(get_template_directory_uri());?>/images/max.svg" alt="" width="56" height="56"></span>
      </a>
    </li>
  </ul>
  <button class="msg-widget__btn" type="button" aria-expanded="false" aria-controls="msgWidgetMenu" aria-label="Написать нам">
    <span class="msg-widget__logos">
      <img class="msg-widget__logo msg-widget__logo--a" src="<?echo esc_url(get_template_directory_uri());?>/images/telegram.svg" alt="" width="64" height="64">
      <img class="msg-widget__logo msg-widget__logo--b" src="<?echo esc_url(get_template_directory_uri());?>/images/max.svg" alt="" width="64" height="64">
    </span>
    <span class="msg-widget__close" aria-hidden="true"></span>
  </button>
  <span class="msg-widget__tip">Напишите нам</span>
</div>





<?php wp_footer(); ?>
