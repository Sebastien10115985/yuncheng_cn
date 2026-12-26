<?php
/**
 * 搜索结果模板
 *
 * @package Yuncheng
 */

get_header();
global $wp_query;
?>
<div class="container inner-page">
	<header class="page-header">
		<p class="eyebrow"><?php yc_e( '搜索 / SEARCH' ); ?></p>
		<h1><?php yc_e( '搜索：' ); ?><?php echo esc_html( get_search_query() ); ?></h1>
		<p><?php yc_e( '找到' ); ?> <?php echo esc_html( $wp_query->found_posts ); ?> <?php yc_e( '条结果' ); ?></p>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="entry-list">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content', get_post_type() );
			endwhile;
			?>
		</div>

		<?php
		the_posts_pagination( array(
			'mid_size'  => 2,
			'prev_text' => yc_t( '&larr; 上一页' ),
			'next_text' => yc_t( '下一页 &rarr;' ),
		) );
		?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/content', 'none' ); ?>
	<?php endif; ?>
</div>
<?php
get_footer();
