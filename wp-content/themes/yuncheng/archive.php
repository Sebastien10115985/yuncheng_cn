<?php
/**
 * 归档模板（分类 / 标签 / 日期 / 作者）
 *
 * @package Yuncheng
 */

get_header();
?>
<div class="container inner-page">
	<header class="page-header">
		<p class="eyebrow"><?php yc_e( '归档 / ARCHIVE' ); ?></p>
		<h1><?php the_archive_title(); ?></h1>
		<?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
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
