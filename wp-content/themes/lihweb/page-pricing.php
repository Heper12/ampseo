<?php
/*
Template Name: Страница с тарифами
*/

get_header();
?>

<div class="pricing-page">
    <div class="container">
        
        <?php 
        $intro_title = get_post_meta(get_the_ID(), '_pricing_intro_title', true);
        $intro_text = get_post_meta(get_the_ID(), '_pricing_intro_text', true);
        
        if($intro_title): ?>
            <h1 class="main-page-title"><?php echo esc_html($intro_title); ?></h1>
        <?php endif; ?>
        
        
        <?php if($intro_text): ?>
            <div>
                <?php echo wpautop($intro_text); ?>
            </div>
        <?php endif; ?>



        <section class="price">
    <div class="container">
        <div class="price-inner">
            <div class="price-discount-tabs">
                <div class="price-discount-tab active">
                    <div class="price-discount-text">4 месяца</div>
                </div>
                <div class="price-discount-tab">
                    <div class="price-discount-val">-5%</div>
                    <div class="price-discount-text">6 месяцев</div>
                </div>
                <div class="price-discount-tab">
                    <div class="price-discount-val">-10%</div>
                    <div class="price-discount-text">12 месяцев</div>
                </div>
                <div class="price-discount-tab">
                    <div class="price-discount-val">-15%</div>
                    <div class="price-discount-text">18 месяцев</div>
                </div>
            </div>
            <div class="price-tab-plashka"></div>
            <?php
                $price = carbon_get_theme_option('lw-price');

                if(!empty($price)){
                    ?>
            <div class="prices-list">
                    <?php
                    $priceiter = 0;
                    foreach($price as $el){
                        $name = $el['name'];
                        $paragraph = $el['paragraph'];
                        $price = $el['price'];
                        $desc = $el['description'];

                        ?>
                            <div class="price-list-item <? if($priceiter == 0) { echo 'g'; $priceiter++;} elseif($priceiter == 1) { echo 'r'; $priceiter++;}?>">
                                <div class="price-list-item-name"><?php echo $name; ?></div>
                                <div class="price-paragraph"><?php echo $paragraph; ?></div>
                                <div class="price-vlaue-inner">от <div class="price-val" data-base-price="<? echo str_replace([' ', "\xC2\xA0"], '', $price);?>"> <?php echo $price ?> <span>₽/мес</span></div></div>
                                <div class="price-description"><?php echo $desc; ?></div>
                                <div class="price-list-item-button">Выбрать тариф</div>
                            </div>
                            <?php
                    }

                    ?>
            </div>
                    <?php
                }

            ?>

        </div>
    </div>
</section>
<div class="pricing-bottom-content">
               <?php 
                echo get_the_content();
                ?>
            </div>
    </div>
</div>
 
<?php get_footer(); ?>