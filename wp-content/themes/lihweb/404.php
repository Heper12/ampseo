<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package lihweb
 */

get_header();
?>

	<main id="primary" class="site-main error-main">
	<div class="main-banner">
				<div class="container">
					<div class="banner-main-content">
						<div class="banner-subtitle">Похоже такой страницы не существует</div>
						<div class="banner-title"><span>404</span></div>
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

	</main>

<?php
get_footer();
