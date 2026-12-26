<?php
/**
 * 默认列表模板（博客首页 / 未匹配到更具体模板时使用）
 *
 * @package Yuncheng
 */

get_header();
?>
<div class="container inner-page">
	<?php if ( have_posts() ) : ?>
		<header class="page-header">
			<p class="eyebrow"><?php yc_e( '文章 / ARTICLES' ); ?></p>
			<h1><?php yc_e( '文章与洞察' ); ?></h1>
		</header>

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
			'mid_size' => 2,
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
