<?php
/*
Template Name: Страница клиентов
*/
get_header();
?>
<div class="clients-page">
    <div class="container">
        <div class="clients-page-header">
            <h1 class="main-page-title">Клиенты</h1>
        </div>
        
        <div class="pricing-bottom-content">
               <?php 
                echo get_the_content();
                ?>
            </div>
    </div>
</div>
        
        <!-- Сетка клиентов -->
        <div class="clients-section">
            <div class="container">
            <div class="section-subtitle">Наши клиенты</div>
            
            <div class="clients-grid">
                <?php 
                $clients = carbon_get_theme_option('lw_clients_list');
                
                if(!empty($clients)):
                    foreach($clients as $client):
                        $logo = $client['logo'];
                        $link = $client['link'];
                        $name = $client['name'];
                        
                        if(!empty($logo)):
                ?>
                    <div class="client-logo-item">
                        <?php if(!empty($link)): ?>
                            <a href="<?php echo esc_url($link); ?>" target="_blank" rel="nofollow" title="<?php echo esc_attr($name); ?>">
                        <?php endif; ?>
                            <?php echo wp_get_attachment_image( $logo, 'full', false, ['alt' => $name . ' фото']);?>
                        <?php if(!empty($link)): ?>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php 
                        endif;
                    endforeach;
                else:
                ?>
                    <p style="grid-column: 1/-1; text-align: center; color: #999; padding: 40px;">
                        Клиенты пока не добавлены
                    </p>
                <?php endif; ?>
            </div>
            </div>
        </div>
        
    </div>
</div>
  <?php
get_footer();

