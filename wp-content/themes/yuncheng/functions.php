<?php
/**
 * 允澄主题功能入口
 *
 * @package Yuncheng
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'YUNCHENG_VERSION', '1.2.0' );
define( 'YUNCHENG_DIR', get_template_directory() );
define( 'YUNCHENG_URI', get_template_directory_uri() );

require_once YUNCHENG_DIR . '/inc/i18n.php';
require_once YUNCHENG_DIR . '/inc/setup.php';
require_once YUNCHENG_DIR . '/inc/partner.php';
require_once YUNCHENG_DIR . '/inc/seo.php';
require_once YUNCHENG_DIR . '/inc/customizer.php';
