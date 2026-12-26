<?php
/**
 * 首页联系方式
 *
 * @package Yuncheng
 */

$yc_email      = yuncheng_get_option( 'contact_email', 'contact@yunchengsoft.cn' );
$yc_phone      = yuncheng_get_option( 'contact_phone' );
$yc_wechat     = yuncheng_get_option( 'contact_wechat_en' ) ?: yuncheng_get_option( 'contact_wechat' );
$yc_wechat_qr  = yuncheng_get_option( 'contact_wechat_qr', YUNCHENG_URI . '/assets/images/wechat-creator.png' );
$yc_address    = yuncheng_get_option( 'contact_address_en' ) ?: yuncheng_get_option( 'contact_address' );
?>
<section class="section section-contact" id="contact">
	<div class="container contact-grid">
		<div class="contact-copy">
			<p class="eyebrow"><?php yc_e( '联系我们 / GET IN TOUCH' ); ?></p>
			<h2><?php yc_e( '聊聊你的数据与软件需求' ); ?></h2>
			<p><?php yc_e( '无论是经济数据分析、工业物联网改造，还是信息采集软件定制，欢迎通过以下方式联系。' ); ?></p>

			<ul class="contact-list">
				<?php if ( $yc_email ) : ?>
					<li><span><?php yc_e( '邮箱' ); ?></span><a href="mailto:<?php echo esc_attr( $yc_email ); ?>"><?php echo esc_html( $yc_email ); ?></a></li>
				<?php endif; ?>
				<?php if ( $yc_phone ) : ?>
					<li><span><?php yc_e( '电话' ); ?></span><a href="tel:<?php echo esc_attr( $yc_phone ); ?>"><?php echo esc_html( $yc_phone ); ?></a></li>
				<?php endif; ?>
				<?php if ( $yc_wechat || $yc_wechat_qr ) : ?>
					<li>
						<span><?php yc_e( '微信' ); ?></span>
						<strong><?php echo $yc_wechat ? esc_html( $yc_wechat ) : esc_html( yc_t( '扫码添加' ) ); ?></strong>
					</li>
				<?php endif; ?>
				<?php if ( $yc_address ) : ?>
					<li><span><?php yc_e( '地址' ); ?></span><strong><?php echo esc_html( $yc_address ); ?></strong></li>
				<?php endif; ?>
			</ul>
		</div>

		<div class="contact-cards">
			<?php if ( $yc_wechat_qr ) : ?>
				<div class="contact-card contact-qr-card">
					<h3><?php yc_e( '微信扫码联系' ); ?></h3>
					<p><?php yc_e( '扫码添加创建者微信' ); ?></p>
					<a class="contact-qr" href="<?php echo esc_url( $yc_wechat_qr ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php yc_attr( '查看微信二维码大图' ); ?>">
						<img src="<?php echo esc_url( $yc_wechat_qr ); ?>" alt="<?php yc_attr( '允澄创建者微信二维码' ); ?>" loading="lazy">
					</a>
					<p class="contact-hint"><?php yc_e( '长按识别，或点击查看大图' ); ?></p>
				</div>
			<?php endif; ?>

			<div class="contact-card">
				<h3><?php yc_e( '邮件联系' ); ?></h3>
				<p><?php yc_e( '最快响应方式' ); ?></p>
				<a class="btn btn-primary btn-block" href="mailto:<?php echo esc_attr( $yc_email ); ?>"><?php yc_e( '发送邮件' ); ?></a>
				<p class="contact-hint"><?php yc_e( '工作日 24 小时内回复' ); ?></p>
			</div>
		</div>
	</div>
</section>
