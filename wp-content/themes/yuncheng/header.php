<?php
/**
 * 全站头部
 *
 * @package Yuncheng
 */

$yc_brand_logo = yuncheng_get_option( 'brand_logo', YUNCHENG_URI . '/assets/images/logo.png' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">跳转到主要内容</a>

<header class="site-header" id="site-header">
	<div class="container header-inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="允澄首页">
			<?php if ( $yc_brand_logo ) : ?>
				<img class="brand-logo" src="<?php echo esc_url( $yc_brand_logo ); ?>" alt="允澄">
			<?php else : ?>
				<span class="brand-symbol" aria-hidden="true">允</span>
				<span class="brand-name">允澄<small>YUNCHENG</small></span>
			<?php endif; ?>
		</a>

		<nav class="site-nav" id="site-nav" aria-label="主导航">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'menu_class'     => 'menu',
				'container'      => false,
				'fallback_cb'    => 'yuncheng_fallback_menu',
				'depth'          => 2,
			) );
			?>
		</nav>

		<div class="header-actions">
			<a class="btn btn-sm btn-primary header-cta" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">联系我们</a>
			<button class="menu-toggle" type="button" aria-controls="site-nav" aria-expanded="false" aria-label="展开菜单">
				<span></span><span></span><span></span>
			</button>
		</div>
	</div>
</header>

<main id="main" class="site-main">
