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
		<a class="brand<?php echo $yc_brand_logo ? ' brand-zoom' : ''; ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo $yc_brand_logo ? '查看允澄标志大图' : '允澄首页'; ?>"<?php echo $yc_brand_logo ? ' data-logo-zoom' : ''; ?>>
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

<?php if ( $yc_brand_logo ) : ?>
<div class="logo-modal" id="logo-modal" hidden>
	<div class="logo-modal-backdrop" data-logo-close></div>
	<div class="logo-modal-inner" role="dialog" aria-modal="true" aria-label="允澄标志大图">
		<button class="logo-modal-close" type="button" aria-label="关闭" data-logo-close>&times;</button>
		<img src="<?php echo esc_url( $yc_brand_logo ); ?>" alt="允澄标志大图">
		<p>允澄 · YUNCHENG</p>
		<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">进入首页</a>
	</div>
</div>
<?php endif; ?>

<main id="main" class="site-main">
