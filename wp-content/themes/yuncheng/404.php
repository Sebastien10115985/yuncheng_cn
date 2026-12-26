<?php
/**
 * 404 页面
 *
 * @package Yuncheng
 */

get_header();
?>
<div class="container inner-page error-page">
	<p class="error-code">404</p>
	<h1><?php yc_e( '页面未找到' ); ?></h1>
	<p><?php yc_e( '你访问的页面可能已被移动或删除，试试搜索或返回首页。' ); ?></p>
	<?php get_search_form(); ?>
	<p><a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php yc_e( '返回首页' ); ?></a></p>
</div>
<?php
get_footer();
