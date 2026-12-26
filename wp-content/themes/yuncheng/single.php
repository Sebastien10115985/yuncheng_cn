<?php
/**
 * 文章详情页
 *
 * @package Yuncheng
 */

get_header();
?>
<div class="container inner-page single-post">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'article' ); ?>>
			<header class="article-header">
				<div class="entry-meta">
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y-m-d' ) ); ?></time>
					<span class="entry-cats"><?php the_category( ' / ' ); ?></span>
				</div>
				<h1><?php the_title(); ?></h1>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="article-image"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>

			<div class="article-content"><?php the_content(); ?></div>

			<?php the_tags( '<div class="tag-list">' . esc_html( yc_t( '标签：' ) ), ' ', '</div>' ); ?>
		</article>

		<nav class="post-navigation" aria-label="<?php yc_attr( '文章导航' ); ?>">
			<div class="nav-previous"><?php previous_post_link( '%link', '&larr; %title' ); ?></div>
			<div class="nav-next"><?php next_post_link( '%link', '%title &rarr;' ); ?></div>
		</nav>

		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
	<?php endwhile; ?>
</div>
<?php
get_footer();
