<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package lihweb
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
        <?php wp_head(); ?>
        <script type="text/javascript">
    (function(m,e,t,r,i,k,a){
        m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
        m[i].l=1*new Date();
        for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
        k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)
    })(window, document,'script','https://mc.yandex.ru/metrika/tag.js', 'ym');

    ym(32175314, 'init', {webvisor:true, clickmap:true, referrer: document.referrer, url: location.href, accurateTrackBounce:true, trackLinks:true});
</script>
<noscript><div><img src="https://mc.yandex.ru/watch/32175314" style="position:absolute; left:-9999px;" alt="" /></div></noscript>

</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
        <div class="container">
	        <header id="masthead" class="site-header" itemscope itemtype="https://schema.org/WPHeader">
                        <div class="header-inner">
                            <div class="logo" itemprop="image" itemscope itemtype="https://schema.org/ImageObject"><a href="/"><img itemprop="url image" width="303" height="82" src="/wp-content/themes/lihweb/images/logo-amp.png" title="Логотип Амплитуда" alt="Лого Ampseo"></a>
                        <meta itemprop="width" content="303">
        <meta itemprop="height" content="82">
                        </div>
                                <div class="header-btns-block">
    <?php
    wp_nav_menu(array(
        'theme_location'  => 'header-menu',
        'container'       => 'nav',
        'container_class' => 'header-menu',
        'menu_class'      => 'menu-items',
        'items_wrap'      => '<ul id="%1$s" class="%2$s" itemscope itemtype="http://schema.org/SiteNavigationElement">%3$s</ul>',
    ));
    ?>
    <div class="phone-header"><a href="tel:+79617762126">+7 (961) 776-21-26</a></div>
</div>
                                <div class="header-burger-btn">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-menu"><line x1="4" x2="20" y1="12" y2="12"></line><line x1="4" x2="20" y1="6" y2="6"></line><line x1="4" x2="20" y1="18" y2="18"></line></svg>
                                </div>
                                <div class="header-mobile-btns-block">
                                        <?php
                                                wp_nav_menu(array(
                                                        'theme_location' => 'header-menu',
                                                        'container' => 'nav',
                                                        'container_class' => 'header-menu',
                                                        'menu_class' => 'menu-items'
                                                                ));
                                         ?>
                                        <div class="phone-header"><a href="tel:+79617762126">+7 (961) 776-21-26</a></div>
                                </div>
                        </div>
                </header>
                <?php
if ( function_exists('yoast_breadcrumb') && !is_home() ) {
  yoast_breadcrumb( '<nav id="breadcrumbs" class="breadcrumbs">','</nav>' );
}
?>
        </div>
