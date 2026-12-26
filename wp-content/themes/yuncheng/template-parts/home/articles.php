<?php
/**
 * 首页文章列表
 *
 * @package Yuncheng
 */

$yc_blog_page = (int) get_option( 'page_for_posts' );
$yc_blog_url  = $yc_blog_page ? get_permalink( $yc_blog_page ) : home_url( '/' );
$yc_posts     = new WP_Query( array(
	'posts_per_page'      => 3,
	'no_found_rows'       => true,
	'ignore_sticky_posts' => true,
) );
?>
<section class="section section-articles" id="articles">
	<div class="container">
		<div class="section-head section-head-row">
			<div>
				<p class="eyebrow"><?php yc_e( '文章与洞察 / INSIGHTS' ); ?></p>
				<h2><?php yc_e( '最近写了什么' ); ?></h2>
				<p><?php yc_e( '关于经济数据分析、工业物联网与信息采集软件的实践和思考。' ); ?></p>
			</div>
			<a class="text-link" href="<?php echo esc_url( $yc_blog_url ); ?>"><?php yc_e( '查看全部 &rarr;' ); ?></a>
		</div>

		<?php if ( $yc_posts->have_posts() ) : ?>
			<div class="card-grid three">
				<?php while ( $yc_posts->have_posts() ) : $yc_posts->the_post(); ?>
					<article class="post-card">
						<?php if ( has_post_thumbnail() ) : ?>
							<a class="post-thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
								<?php the_post_thumbnail( 'medium_large' ); ?>
							</a>
						<?php endif; ?>
						<div class="post-body">
							<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y-m-d' ) ); ?></time>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p><?php the_excerpt(); ?></p>
							<a class="read-more" href="<?php the_permalink(); ?>"><?php yc_e( '阅读全文 &rarr;' ); ?></a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
		<?php else : ?>
			<div class="empty-state">
				<p><?php yc_e( '还没有发布文章。在 WordPress 后台「文章 &rarr; 写文章」发布后，首页会自动展示最新 3 篇。' ); ?></p>
			</div>
		<?php endif; ?>
		<?php wp_reset_postdata(); ?>
	</div>
</section>
