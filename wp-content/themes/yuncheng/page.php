<?php
/**
 * 静态页面模板
 *
 * @package Yuncheng
 */

get_header();
?>
<div class="container inner-page">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'article' ); ?>>
			<header class="article-header">
				<h1><?php the_title(); ?></h1>
			</header>
			<div class="article-content"><?php the_content(); ?></div>
			<?php edit_post_link( yc_t( '编辑此页' ), '<p class="edit-link">', '</p>' ); ?>
		</article>

		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
	<?php endwhile; ?>
</div>
<?php
get_footer();
