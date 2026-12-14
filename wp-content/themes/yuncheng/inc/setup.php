<?php
/**
 * 主题基础设置
 *
 * @package Yuncheng
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 主题支持与导航菜单
 */
function yuncheng_setup() {
	load_theme_textdomain( 'yuncheng', YUNCHENG_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );
	add_theme_support( 'custom-logo', array(
		'height'      => 48,
		'width'       => 160,
		'flex-width'  => true,
		'flex-height' => true,
	) );

	register_nav_menus( array(
		'primary' => __( '主导航', 'yuncheng' ),
		'footer'  => __( '页脚导航', 'yuncheng' ),
	) );
}
add_action( 'after_setup_theme', 'yuncheng_setup' );

/**
 * 加载样式与脚本（无阻塞、无多余依赖）
 */
function yuncheng_enqueue_assets() {
	wp_enqueue_style( 'yuncheng-main', YUNCHENG_URI . '/assets/css/main.css', array(), YUNCHENG_VERSION );
	wp_enqueue_script( 'yuncheng-main', YUNCHENG_URI . '/assets/js/main.js', array(), YUNCHENG_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'yuncheng_enqueue_assets' );

/**
 * 未设置菜单时的默认导航
 */
function yuncheng_fallback_menu( $args = array() ) {
	$menu_class = isset( $args['menu_class'] ) ? $args['menu_class'] : 'menu';

	$items = array(
		home_url( '/' )        => '首页',
		home_url( '/#services' ) => '服务',
		home_url( '/#miniapps' ) => '小程序',
		home_url( '/#videos' )   => '视频',
		home_url( '/#articles' ) => '文章',
		home_url( '/#links' )    => '平台',
		home_url( '/#contact' )  => '联系',
	);

	echo '<ul class="' . esc_attr( $menu_class ) . '">';
	foreach ( $items as $url => $label ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * 摘要长度与省略符
 */
function yuncheng_excerpt_length( $length ) {
	return 60;
}
add_filter( 'excerpt_length', 'yuncheng_excerpt_length' );

function yuncheng_excerpt_more( $more ) {
	return '…';
}
add_filter( 'excerpt_more', 'yuncheng_excerpt_more' );

/**
 * 首页 body class，便于样式区分
 */
function yuncheng_body_classes( $classes ) {
	if ( is_front_page() ) {
		$classes[] = 'yuncheng-front';
	}
	return $classes;
}
add_filter( 'body_class', 'yuncheng_body_classes' );
