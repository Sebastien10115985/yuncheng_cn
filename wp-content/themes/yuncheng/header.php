<?php
/**
 * 全站头部
 *
 * @package Yuncheng
 */

$yc_brand_logo = yuncheng_get_option( 'brand_logo', YUNCHENG_URI . '/assets/images/logo.png' );
$yc_is_en      = yc_is_en();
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
<a class="skip-link" href="#main"><?php yc_e( '跳转到主要内容' ); ?></a>

<header class="site-header" id="site-header">
	<div class="container header-inner">
		<a class="brand<?php echo $yc_brand_logo ? ' brand-zoom' : ''; ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php yc_attr( $yc_brand_logo ? '查看允澄标志大图' : '允澄首页' ); ?>"<?php echo $yc_brand_logo ? ' data-logo-zoom' : ''; ?>>
			<?php if ( $yc_brand_logo ) : ?>
				<img class="brand-logo" src="<?php echo esc_url( $yc_brand_logo ); ?>" alt="<?php yc_attr( '允澄' ); ?>">
			<?php else : ?>
				<span class="brand-symbol" aria-hidden="true">允</span>
				<span class="brand-name"><?php yc_e( '允澄' ); ?><small>YUNCHENG</small></span>
			<?php endif; ?>
		</a>

		<nav class="site-nav" id="site-nav" aria-label="<?php yc_attr( '主导航' ); ?>">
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
			<a class="lang-switch" href="<?php echo esc_url( yc_lang_switch_url( $yc_is_en ? 'zh' : 'en' ) ); ?>" hreflang="<?php echo $yc_is_en ? 'zh-CN' : 'en'; ?>" aria-label="<?php yc_attr( $yc_is_en ? '切换到中文版' : 'Switch to English' ); ?>">
				<?php echo $yc_is_en ? '中文' : 'EN'; ?>
			</a>
			<a class="btn btn-sm btn-primary header-cta" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php yc_e( '联系我们' ); ?></a>
			<button class="menu-toggle" type="button" aria-controls="site-nav" aria-expanded="false" aria-label="<?php yc_attr( '展开菜单' ); ?>">
				<span></span><span></span><span></span>
			</button>
		</div>
	</div>
</header>

<?php if ( $yc_brand_logo ) : ?>
<div class="logo-modal" id="logo-modal" hidden>
	<div class="logo-modal-backdrop" data-logo-close></div>
	<div class="logo-modal-inner" role="dialog" aria-modal="true" aria-label="<?php yc_attr( '允澄标志大图' ); ?>">
		<button class="logo-modal-close" type="button" aria-label="<?php yc_attr( '关闭' ); ?>" data-logo-close>&times;</button>
		<img src="<?php echo esc_url( $yc_brand_logo ); ?>" alt="<?php yc_attr( '允澄标志大图' ); ?>">
		<p><?php yc_e( '允澄 · YUNCHENG' ); ?></p>
		<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php yc_e( '进入首页' ); ?></a>
	</div>
</div>
<?php endif; ?>

<main id="main" class="site-main">
