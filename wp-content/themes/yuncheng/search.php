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
		<p class="eyebrow">搜索 / SEARCH</p>
		<h1>搜索：<?php echo esc_html( get_search_query() ); ?></h1>
		<p>找到 <?php echo esc_html( $wp_query->found_posts ); ?> 条结果</p>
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
			'prev_text' => '&larr; 上一页',
			'next_text' => '下一页 &rarr;',
		) );
		?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/content', 'none' ); ?>
	<?php endif; ?>
</div>
<?php
get_footer();
