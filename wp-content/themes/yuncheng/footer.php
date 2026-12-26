<?php
/**
 * 全站底部
 *
 * @package Yuncheng
 */

$yc_email      = yuncheng_get_option( 'contact_email', 'contact@yunchengsoft.cn' );
$yc_phone      = yuncheng_get_option( 'contact_phone' );
$yc_wechat     = yuncheng_get_option( 'contact_wechat_en' ) ?: yuncheng_get_option( 'contact_wechat' );
$yc_icp        = yuncheng_get_option( 'icp' );
$yc_brand_logo = yuncheng_get_option( 'brand_logo', YUNCHENG_URI . '/assets/images/logo.png' );
?>
	</main><!-- #main -->

	<footer class="site-footer">
		<div class="container footer-grid">
			<div class="footer-brand">
				<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php yc_attr( '允澄首页' ); ?>">
					<?php if ( $yc_brand_logo ) : ?>
						<img class="brand-logo" src="<?php echo esc_url( $yc_brand_logo ); ?>" alt="<?php yc_attr( '允澄' ); ?>">
					<?php else : ?>
						<span class="brand-symbol" aria-hidden="true">允</span>
						<span class="brand-name"><?php yc_e( '允澄' ); ?><small>YUNCHENG</small></span>
					<?php endif; ?>
				</a>
				<p><?php yc_e( yuncheng_get_option( 'footer_tagline', '数据驱动 · 连接现场 · 持续交付' ) ); ?></p>
			</div>

			<div class="footer-col">
				<h3><?php yc_e( '快速导航' ); ?></h3>
				<?php
				wp_nav_menu( array(
					'theme_location' => 'footer',
					'menu_class'     => 'footer-links',
					'container'      => false,
					'fallback_cb'    => 'yuncheng_fallback_menu',
					'depth'          => 1,
				) );
				?>
			</div>

			<div class="footer-col">
				<h3><?php yc_e( '联系方式' ); ?></h3>
				<ul class="footer-links">
					<?php if ( $yc_email ) : ?>
						<li><a href="mailto:<?php echo esc_attr( $yc_email ); ?>"><?php echo esc_html( $yc_email ); ?></a></li>
					<?php endif; ?>
					<?php if ( $yc_phone ) : ?>
						<li><a href="tel:<?php echo esc_attr( $yc_phone ); ?>"><?php echo esc_html( $yc_phone ); ?></a></li>
					<?php endif; ?>
					<?php if ( $yc_wechat ) : ?>
						<li><?php yc_e( '微信：' ); ?><?php echo esc_html( $yc_wechat ); ?></li>
					<?php endif; ?>
				</ul>
			</div>
		</div>

		<div class="container footer-bottom">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php yc_e( '允澄. 保留所有权利。' ); ?></p>
			<?php if ( $yc_icp ) : ?>
				<p><?php echo esc_html( $yc_icp ); ?></p>
			<?php endif; ?>
			<?php yuncheng_render_visit_stats(); ?>
		</div>
	</footer>

	<?php wp_footer(); ?>
</body>
</html>
