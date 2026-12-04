<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package lihweb
 */

get_header();
?>

	<main id="primary" class="site-main">
			<div class="main-banner">
				<div class="container">
					<div class="banner-main-content">
						<div class="banner-subtitle">Работа с кодом сайта, внутренняя оптимизация и контент</div>
						<h1 class="banner-title">Продвижение сайта <span>SEO</span> в Екатеринбурге</h1>
						<div class="banner-text-count">Выводим сайты в <span class="top-rank" aria-live="polite">ТОП-10</span> поисковых систем</div>
						<div class="banner-btns-wrapper">
							<a class="banner-btn red-btn">Получить аудит бесплатно</a>
							<a href="#rezults-slider" class="banner-btn green-btn">Смотреть результаты</a>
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
						<div class="slide-down"><div class="slide-down-text">Прокрутите вниз</div><div class="img-wrapper"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-down"><path d="M12 5v14"></path><path d="m19 12-7 7-7-7"></path></svg></div></div>
					</div>
				</div>


					<div class="banner-back-item-circle red-krug"></div>
					<div class="banner-back-item-circle red-krug"></div>
					<div class="banner-back-item-circle yellow-krug"></div>
					<div class="banner-back-item-circle yellow-krug"></div>
					<div class="banner-back-item-circle green-krug"></div>
					<div class="banner-back-item-circle green-krug"></div>
					<div class="banner-back-item-icon"><svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.3-4.3"></path></svg></div>
					<div class="banner-back-item-icon"><svg xmlns="http://www.w3.org/2000/svg" width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trending-up"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline><polyline points="16 7 22 7 22 13"></polyline></svg></div>
					<div class="banner-back-item-icon"><svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chart-no-axes-column"><line x1="18" x2="18" y1="20" y2="10"></line><line x1="12" x2="12" y1="20" y2="4"></line><line x1="6" x2="6" y1="20" y2="14"></line></svg></div>
				</div>

<section class="infinite-roll">
  <div class="infinite-roll-title">Нам доверяют компании</div>
  <div class="infinite-roll-wrapper">
    <div class="infinite-roll-track" id="track">
      <?php 
      $companies = carbon_get_theme_option('lw_clients_list');
      if(!empty($companies)){
        foreach ($companies as $company) {
            $name = $company['name'];
            echo '<div class="infinite-roll-item"><span class="item-dot"></span>' . $name . '</div>';
        }
      }
      ?>
    </div>
  </div>
</section>
<section class="real-rezults" id="rezults-slider">
	<div class="container">
	<div class="real-rezults-subtitle">Реальные результаты</div>
	<div class="real-rezults-title">Динамика роста наших клиентов</div>
	<div class="real-rezults-text">Не обещания — цифры. Смотрите реальные графики роста сайтов наших клиентов.</div>
	<div class="real-rezults-slider-wrapper">
		<div class="real-rezults-slider">
  <?php 
    $rezults = carbon_get_theme_option('lw-rezultaty');
  if( !empty( $rezults ) ){
    foreach($rezults as $rez){
      $konv = $rez['koversiya'];
      $city = $rez['city'];
      $name = $rez['name'];
      $alt = $rez['alt_text'];
      $trafik = $rez['trafik'];
      $kluch = $rez['klyuchi'];
      $under = $rez['under_paragraph'];
    echo '<div class="real-rezult-slide"> ';
      echo '<div class="rezult-top-info">';
        echo '<div class="rezult-top-left">';
          echo '<div class="rezult-top-name">'. $name .'</div>';
          echo '<div class="rezult-top-city">'. $city .'</div>';
        echo '</div>';
      echo '<div class="rezult-top-right">';
        echo '<div class="rezult-top-trafik">';
          echo '<div class="rezult-top-right-title"><img src="/wp-content/themes/lihweb/images/icons/grafik-vverh.svg" title="График вверх" alt="График вверх иконка">Трафик</div>';
          echo '<div class="rezult-top-right-value">+'. $trafik .'%</div>';
        echo '</div>';
        echo '<div class="rezult-top-trafik">';
          echo '<div class="rezult-top-right-title"><img src="/wp-content/themes/lihweb/images/icons/prosmotry.svg" title="Просмотры" alt="Просмотры иконка">В ТОП-10</div>';
          echo '<div class="rezult-top-right-value">'. $kluch .'</div>';
        echo '</div>';
        echo '<div class="rezult-top-trafik">';
          echo '<div class="rezult-top-right-title"><img src="/wp-content/themes/lihweb/images/icons/lyudi.svg" title="Люди" alt="Люди иконка">Конверсия</div>';
          echo '<div class="rezult-top-right-value">+'. $konv .'x</div>';
        echo '</div>';
      echo '</div>';
    echo '</div>';
    echo '<div class="rezult-main-info">';
    echo '<div class="rezult-image-wrapper">';
    echo wp_get_attachment_image( $rez['sshoot'], 'full', false, ['alt' => $alt]); 
    echo '</div>';
    echo '<div class="rezults-under-paragraph">'. $under .'</div>';
    echo '</div>';
    echo ' </div>';
    }
  } 
  ?>
		</div>
		<div class="real-rezults-controls">
			<div class="real-rezults-left"><img src="/wp-content/themes/lihweb/images/icons/arrow.svg" alt="Стрелка влево иконка" title="Назад" /></div>
			<div class="real-rezults-pagination"></div>
			<div class="real-rezults-right"><img src="/wp-content/themes/lihweb/images/icons/arrow.svg" alt="Стрелка вправо иконка" title="Вперёд" /></div>
		</div>
    <div class="rezults-text">Хотите такой же результат для вашего сайта?</div>
        <div class="rezults-button-wrapper"><a class="rezults-btn red-btn">Узнать стоимость продвижения <img src="/wp-content/themes/lihweb/images/icons/arrow-right.svg" alt="Стрелка иконка" title="Начать квиз" width="18" height="18"></a></div>
	</div>
</div>
</section>
<section class="quiz-section">
    <div class="quiz-container">
        <div class="quiz-badge">Квиз + бесплатный аудит сайта</div>
        <div class="quiz-main-title">Подберём тариф за 2 минуты</div>
        <p class="quiz-subtitle">Ответьте на 5 вопросов и получите персональное предложение + бесплатный аудит</p>
        
        <div class="quiz-box" id="quizBoxContainer">
            <div class="quiz-screen active" data-screen="0">
                <div class="quiz-emoji">🎯</div>
                <div class="quiz-title">Узнайте стоимость продвижения вашего сайта</div>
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
                
                <button type="button" class="quiz-btn-start" id="startQuiz">Начать квиз <img src="/wp-content/themes/lihweb/images/icons/arrow-right.svg" alt="Стрелка иконка" title="Начать квиз" width="18" height="18"></button>
            </div>

        </div>
    </div>
</section>
<section class="our-services">
  <div class="container">
    <div class="our-services-wrapper">
      <div class="our-services-subtitle">Что мы делаем</div>
      <div class="our-services-title">Наши услуги</div>
      <div class="our-services-paragraph">Полный цикл SEO-продвижения: от технического аудита до контента и аналитики</div>
      <div class="our-services-cards">
      <?php
        $services = carbon_get_theme_option('lw-uslugi');

        if(!empty($services)){
          foreach($services as $serv){
            $name = $serv['name'];
            $img = $serv['icon'];
            $subtitle = $serv['subtitle'];
            $descr = $serv['description'];
              echo '<div class="our-services-card">';
              echo  '<div class="our-services-card-top">';
                      echo '<div class="our-services-icon">' .  wp_get_attachment_image( $img, 'full', false, ['alt' => $name . ' иконка']); 
                      echo '</div>';
                      echo '<div class="our-servicec-galka"><img src="/wp-content/themes/lihweb/images/icons/arrow-acc.svg" alt="Стрелка иконка" title="Раскрыть" /></div>';
              echo '</div>';
              echo '<div class="our-services-card-title">' . $name . '</div>';
              echo '<div class="our-services-card-subtitle">' . $subtitle . '</div>';
              echo '<div class="our-services-descr">' . $descr . '</div>';
              echo '</div>';
          }
        }

      ?>
      </div>
    </div>
  </div>
</section>
<section class="stages">
  <div class="container">
    <div class="stages-wrapper">
      <div class="stages-subtitle">Как мы работаем</div>
      <div class="stages-title">6 шагов до результата</div>
      <div class="stages-text">Прозрачный процесс без лишних слов. Вы знаете, что происходит на каждом этапе.</div>
      <div class="stages-line"></div>
      <div class="stages-list">
        <?php
            $stages = carbon_get_theme_option('lw-stages');
            $a = 0;
            $b = 0;
            $iterStage = 1;
            if(!empty($stages)){
              foreach($stages as $el){
                $name = $el['title'];
                $desc = $el['description'];
                $img = $el['icon'];
              ?>
              <div class="stages-item <?    
              if($a == 0){
                echo 'red-circle';
                $a = 1;
              } elseif($a == 1 && $b == 0){
                echo 'green-circle';
                $b = 1;
              } else {
                echo 'yellow-circle';
                $a = 0;
                $b = 0;
              }
              
              ?>">
                <div class="stages-item-icon"><? echo wp_get_attachment_image( $img, 'full', false, ['alt' => $name . ' иконка', 'title' => $name]); ?>
              <?
              echo '0' . $iterStage;
              $iterStage++;
              
              ?>
              </div>
                <div class="stages-item-title"><? echo $name; ?></div>
                <div class="stages-item-desc"><? echo $desc; ?></div>
              </div>
            <?php
              }
            }
        ?>
      </div>
      <div class="stages-desc">Начните уже сегодня — первый шаг бесплатный</div>
      <div class="stages-button">Заказать бесплатный аудит</div>
    </div>
  </div>
</section>
<section class="values">
  <div class="container">
    <div class="values-wrapper">
      <? $values = carbon_get_theme_option('lw-values'); 
          if(!empty($values)){
            foreach($values as $val){
              $name = $val['name'];
              $descr = $val['description'];
              echo '<div class="value-item">';
              echo '<div class="value-val">' . $name . '</div>';
              echo '<div class="value-desc">' . $descr . '</div>';
              echo '</div>';
            }
          }
      ?>
    </div>

  </div>
</section>
<section class="pluses">
  <div class="container">
    <div class="pluses-wrapper">
      <div class="pluses-subtitle">Почему нас выбирают</div>
      <div class="pluses-title">6 причин работать с Амплитудой</div>
      <div class="pluses-cards">
        <?php
          $pluses = carbon_get_theme_option('lw-pluses');
        
          if(!empty($pluses)){
            foreach($pluses as $plus){
              $name = $plus['name'];
              $img = $plus['icon'];
              $descr = $plus['description'];
              echo '<div class="pluses-card">';
              echo '<div class="pluses-icon">' . wp_get_attachment_image( $img, 'full', false, ['alt' => $name . ' иконка']) . '</div>';
              echo '<div class="pluses-card-title">' . $name . '</div>';
              echo '<div class="pluses-description">' . $descr . '</div>';
              echo '</div>';
            }
          }
        
        
        ?>
      </div>
    </div>
  </div>
</section>
<section class="form-audit">
  <div class="container">
    <div class="form-audit-wrapper">
      <div class="form-audit-title">Бесплатный аудит сайта за 24 часа</div>
      <div class="form-audit-text">Покажем точки роста, ошибки, которые мешают выйти в ТОП, и составим персональную стратегию</div>
      <div class="form-audit-btn"><a>Получить аудит бесплатно</a></div>
    </div>
  </div>
</section>

<section class="otzyvy" id="otzyvy">
  <div class="container">
    <div class="otzyvy-wrapper">
      <div class="otzyvy-subtitle">Отзывы клиентов</div>
      <div class="otzyvy-title">Что говорят наши клиенты</div>
      <div class="otzyvy-paragraph">Реальные отзывы от реальных компаний Екатеринбурга</div>
      <div class="otzyvy-slider-wrapper">
      <div class="otzyvy-slider">
        <?php 
          $otzyvy = carbon_get_theme_option('lw-otzyvy');

          if(!empty($otzyvy)){
            foreach($otzyvy as $el){
              $name = $el['name'];
              $date = $el['datetext'];
              $avatar = $el['avatar'];
              $text = $el['textotz'];
              $class = $el['dopclass'];
              ?> 
              <div class="otzyv-slide <?php echo $class; ?>">
                  <div class="otzyv-top-block">
                    <div class="otzyv-user">
                      <div class="otzyv-user-img">
                        <?php echo wp_get_attachment_image( $avatar, 'full', false, ['alt' => $name . ' иконка']); ?>
                      </div>
                      <div class="otzyv-user-info">
                        <div class="otzyv-user-name"><? echo $name; ?></div>
                        <div class="otzyv-user-date"><? echo $date; ?></div>
                      </div>
                    </div>
                    <div class="otzyv-stars">
                      <img src="/wp-content/themes/lihweb/images/icons/star-icon.svg" title="Звезда" alt="Звезда иконка">
                      <img src="/wp-content/themes/lihweb/images/icons/star-icon.svg" title="Звезда" alt="Звезда иконка">
                      <img src="/wp-content/themes/lihweb/images/icons/star-icon.svg" title="Звезда" alt="Звезда иконка">
                      <img src="/wp-content/themes/lihweb/images/icons/star-icon.svg" title="Звезда" alt="Звезда иконка">
                      <img src="/wp-content/themes/lihweb/images/icons/star-icon.svg" title="Звезда" alt="Звезда иконка">
                    </div>
                  </div>
                  <div class="otzyv-main-block">
                    <div class="otzyv-main-block-top"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-quote mb-2 opacity-20" style="color: rgb(255, 77, 0);"><path d="M16 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"></path><path d="M5 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"></path></svg></div>
                    <div class="otzyv-main-block-bottom">
                      <?php echo $text; ?>
                    </div>
                  </div>
              </div>
              <?php

            }
          }
        
        
        ?>
      </div>
      <div class="otzyvy-rezults-controls">
			<div class="otzyvy-rezults-left"><img src="/wp-content/themes/lihweb/images/icons/arrow.svg" alt="Стрелка влево иконка" title="Назад" /></div>
			<div class="otzyvy-rezults-pagination"></div>
			<div class="otzyvy-rezults-right"><img src="/wp-content/themes/lihweb/images/icons/arrow.svg" alt="Стрелка вправо иконка" title="Вперёд" /></div>
		</div>
      </div>
    </div>
  </div>
</section>
<section class="price">
    <div class="container">
        <div class="price-inner">
            <div class="price-subtitle">Прозрачные цены</div>
            <div class="price-title">Тарифы и цены</div>
            <div class="price-paragraph">Никаких скрытых платежей. Фиксированная стоимость в договоре.</div>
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
<section class="prizyv">
  <div class="container">
    <div class="prizyv-wrapper">
      <div class="prizyv-title">Нужно индивидуальное решение?</div>
      <div class="prizyv-text">Работаем с крупными проектами по индивидуальным условиям. Расскажите о задаче — составим персональное предложение.</div>
      <div class="prizyv-button">Обсудить проект</div>
    </div>
  </div>
</section>
<section class="seo-text">
  <div class="container">
    <div class="seo-text-wrapper">
    <h2>Что включает SEO-продвижение сайта</h2>
<p>Продвижение сайта — это комплекс работ, которые влияют на позиции в поисковой выдаче. Мы не ограничиваемся одной точкой роста: параллельно улучшаем техническую базу, контент и ссылочный профиль. Каждый этап согласовывается с клиентом, а прогресс фиксируется в ежемесячных отчётах. Работа ведётся по стратегии, которую мы разрабатываем индивидуально — под нишу, конкурентов и цели бизнеса. Перед стартом продвижения проводим <a href="/audit-sayta/">аудит сайта</a>, чтобы точно знать, с чего начинать. Это позволяет не тратить бюджет на работы, которые не дадут результата в конкретном случае. Продвижение сайта в Екатеринбурге требует понимания локальной конкуренции — мы работаем в этом рынке и знаем его изнутри. Заказать SEO-продвижение можно на любом этапе — даже если сайт уже продвигался, но результата не было.</p>
<ul>
    <li>Технический SEO: скорость, индексация, структура URL, микроразметка, мобильная версия</li>
    <li>Семантическое ядро: сбор и кластеризация запросов, распределение по страницам</li>
    <li>Контент: оптимизация текстов, метатегов, заголовков под целевые запросы</li>
    <li>Ссылочное продвижение: наращивание качественного ссылочного профиля без риска санкций</li>
    <li>Коммерческие факторы: проработка карточек товаров, контактов, условий доставки и оплаты</li>
    <li>Локальное SEO: оптимизация под запросы с геопривязкой, работа с Яндекс Бизнесом и Google Business</li>
</ul>
<p>Каждый инструмент применяется там, где он даёт максимальный эффект — без шаблонных пакетов и лишних работ.</p>
 
<h2>Цена продвижения сайта: от чего зависит стоимость</h2>
<p>Стоимость SEO-продвижения сайта определяется конкурентностью ниши, текущим состоянием сайта и объёмом необходимых работ. Продвижение сайта в топ Google и Яндекса в высококонкурентных тематиках требует больше ресурсов, чем в нишевых направлениях. Цена на услуги SEO-продвижения сайта рассчитывается после анализа проекта — фиксированных пакетов без понимания задачи мы не предлагаем. Заказать SEO-продвижение с прозрачной сметой можно, оставив заявку: менеджер свяжется и разберёт проект бесплатно.</p>
<ul>
    <li>Молодой сайт в нише со средней конкуренцией — акцент на техническую базу и контент</li>
    <li>Действующий сайт с историей — аудит, доработка стратегии, усиление ссылочного профиля</li>
    <li>Интернет-магазин — проработка категорий, карточек товаров, фильтров и коммерческих факторов</li>
    <li>Локальный бизнес в Екатеринбурге — геозависимые запросы, работа с картами и агрегаторами</li>
</ul>
<p>Цена продвижения сайта всегда обоснована: вы заранее знаете, за что платите и какого результата ожидать.</p>
 
<h2>Почему SEO-продвижение работает в долгую</h2>
<p>В отличие от контекстной рекламы, органический трафик не останавливается в момент, когда заканчивается бюджет. SEO-продвижение сайтов накапливает эффект: чем дольше ведётся работа, тем устойчивее позиции и выше трафик. Сео-продвижение в Екатеринбурге особенно актуально для бизнеса, ориентированного на долгосрочный рост, а не только на быстрые продажи. Инвестиция в продвижение сайта окупается — и продолжает приносить заявки даже после завершения активной фазы работ.</p>
 
<h2>Заказать SEO-продвижение сайта в Екатеринбурге</h2>
<p>Если вы хотите, чтобы сайт стабильно приносил клиентов из поиска — пора действовать. Амплитуда берётся за проекты, в которых видит потенциал роста, и честно говорит, если задача нам не подходит. Мы работаем с бизнесом в Екатеринбурге и по всей России: знаем локальный рынок и понимаем, как продвигаться в конкурентных нишах. Оставьте заявку — рассчитаем стоимость продвижения сайта и предложим стратегию под ваш проект.</p>
  </div>
  <a class="read-more-btn">Развернуть</a>
  </div>
</section>
</main>
<?php
get_footer();
?>
	</body>
</html>
  <?php
