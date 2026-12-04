<?php
/*
Template Name: Пустая страница
*/

get_header();
?>

<div class="simple-page">
    <div class="container">
            <h1 class="main-page-title"><?php the_title(); ?></h1>  
               <?php 
                echo get_the_content();
                ?>
    </div>
</div>
 
<?php get_footer(); ?>