<?php
/**
 * 服务详情页模板
 *
 * 在 WordPress 后台「页面」中编辑正文；本模板负责统一的排版与服务导航。
 * Template Name: 服务详情页
 *
 * @package Yuncheng
 */

get_header();
?>
<div class="container inner-page service-page">
	<div class="service-page-grid">
		<article class="service-page-main">
			<?php
			while ( have_posts() ) :
				the_post();
				$yc_page_title = get_the_title();
				$yc_page_slug  = get_post_field( 'post_name', get_the_ID() );
				if ( 'economic-analysis' === $yc_page_slug ) {
					$yc_page_title = yc_t( '经济数据分析' );
				}
				?>
				<header class="article-header">
					<p class="eyebrow"><?php yc_e( '服务项目 / SERVICE' ); ?></p>
					<h1><?php echo esc_html( $yc_page_title ); ?></h1>
				</header>
				<div class="article-content">
					<?php
					if ( has_post_thumbnail() ) {
						the_post_thumbnail( 'large' );
					}
					if ( trim( get_the_content() ) || get_post_meta( get_the_ID(), '_yc_content_en', true ) ) {
						the_content();
					} else {
						?>
						<p><?php yc_e( '本页面的详细介绍正在整理中。你可以登录 WordPress 后台，在「页面」中编辑本页内容，随时补充服务能力、案例与演示入口。' ); ?></p>
						<?php
					}

					if ( 'economic-analysis' === $yc_page_slug ) {
						?>
						<h2><?php yc_e( '演示与资源' ); ?></h2>
						<?php
						yuncheng_render_video_embeds( yuncheng_economic_resources() );
						yuncheng_render_resource_cards( yuncheng_economic_resources() );
					}

					if ( 'industrial-iot' === $yc_page_slug ) {
						?>
						<h2><?php yc_e( '微模块实时监控演示' ); ?></h2>
						<?php
						yuncheng_render_micro_module();
						?>
						<h2><?php yc_e( '在线演示' ); ?></h2>
						<?php
						yuncheng_render_resource_cards( yuncheng_iot_resources() );
					}

					$yc_service_terms = array(
						'economic-analysis'  => array(
							'taxonomy' => 'category',
							'terms'    => '经济数据分析',
						),
						'industrial-iot'     => array(
							'taxonomy' => array( 'category', 'post_tag' ),
							'terms'    => '物联网',
						),
						'network-technology' => array(
							'taxonomy' => 'category',
							'terms'    => '网络技术',
						),
					);
					if ( isset( $yc_service_terms[ $yc_page_slug ] ) ) {
						$yc_service_term = $yc_service_terms[ $yc_page_slug ];
						yuncheng_render_latest_posts( -1, $yc_service_term['terms'], $yc_service_term['taxonomy'], '', '全部文章' );
					}
					?>
				</div>
				<?php edit_post_link( yc_t( '编辑此页' ), '<p class="edit-link">', '</p>' ); ?>
			<?php endwhile; ?>
		</article>

		<aside class="service-page-aside">
			<h2><?php yc_e( '其他服务' ); ?></h2>
			<ul class="service-nav">
				<?php
				$yc_current = get_the_ID();
				foreach ( yuncheng_service_pages() as $slug => $title ) :
					$page = get_page_by_path( $slug );
					if ( ! $page ) {
						continue;
					}
					$active = ( (int) $page->ID === (int) $yc_current ) ? ' is-active' : '';
					?>
					<li>
						<a class="<?php echo esc_attr( ltrim( $active ) ); ?>" href="<?php echo esc_url( get_permalink( $page ) ); ?>">
							<?php echo esc_html( yc_t( $title ) ); ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
			<a class="btn btn-outline btn-block" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php yc_e( '&larr; 返回首页' ); ?></a>
		</aside>
	</div>
</div>
<?php
get_footer();
