<?php
/**
 * 海外站「China Sourcing Partner」详情页模板
 *
 * Template Name: China Sourcing Partner
 *
 * @package Yuncheng
 */

if ( ! yc_is_overseas_site() ) {
	status_header( 404 );
	include get_404_template();
	return;
}

get_header();
?>

<section class="section section-partner partner-detail-hero" id="china-sourcing-partner">
	<div class="container">
		<div class="partner-hero">
			<div class="partner-intro">
				<p class="partner-eyebrow">China Sourcing Partner</p>
				<h2><?php yc_e( '您的中国牙科供应链协调顾问' ); ?></h2>
				<p class="partner-lead"><?php yc_e( '中国供应链协调 — 为海外牙科专业人士提供寻源、技术沟通、跟进与质检协调。' ); ?></p>
				<p class="partner-subheadline"><?php yc_e( '我帮助美国与欧洲的牙科专业人士和技工所与经过筛选的中国制造伙伴沟通、协调病例，并执行结构化的出货前质量检查——让您减少追着工厂跑、处理本可避免的错误的时间。' ); ?></p>

				<ul class="feature-list partner-features">
					<li><?php yc_e( '寻源与工厂筛选' ); ?></li>
					<li><?php yc_e( '技术沟通与病例协调' ); ?></li>
					<li><?php yc_e( '生产跟进与进度管理' ); ?></li>
					<li><?php yc_e( '出货前质量检查协调' ); ?></li>
				</ul>

				<div class="partner-actions">
					<a class="btn btn-primary partner-cta" href="#partner-detail-inquiry"><?php yc_e( '与我合作' ); ?></a>
					<a class="btn btn-outline" href="<?php echo esc_url( home_url( '/' ) . ( yc_is_en() ? '?lang=en' : '' ) ); ?>"><?php yc_e( '&larr; 返回首页' ); ?></a>
				</div>
			</div>

			<div class="partner-visual">
				<div class="partner-visual-card">
					<img src="<?php echo esc_url( YUNCHENG_URI . '/assets/images/dental-sourcing-tooth.svg' ); ?>" alt="<?php yc_attr( '中国供应链合作顾问' ); ?>">
					<div class="partner-visual-caption">
						<span>China Sourcing Partner</span>
						<a class="btn btn-primary" href="#partner-detail-inquiry"><?php yc_e( '提交合作意向' ); ?></a>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="section partner-video-section" id="partner-video">
	<div class="container">
		<div class="partner-video-head">
			<p class="partner-eyebrow"><?php yc_e( '服务介绍动画' ); ?></p>
			<h2><?php yc_e( '一分钟看懂中国牙科供应链协调' ); ?></h2>
		</div>
		<div class="partner-video-frame">
			<video
				controls
				preload="metadata"
				playsinline
				poster="<?php echo esc_url( YUNCHENG_URI . '/assets/images/dental-sourcing-poster.jpg' ); ?>"
				src="<?php echo esc_url( YUNCHENG_URI . '/assets/videos/dental-sourcing.mp4' ); ?>"
				title="<?php echo esc_attr( yc_t( '服务介绍动画' ) ); ?>"
			></video>
		</div>
	</div>
</section>

<section class="section partner-downloads-section" id="partner-downloads">
	<div class="container">
		<div class="partner-downloads-head">
			<p class="partner-eyebrow"><?php yc_e( '客户资料下载' ); ?></p>
			<h2><?php yc_e( '病例受理与处方单模板' ); ?></h2>
			<p><?php yc_e( '请选择对应语言版本下载填写；完成后可随合作意向一并发送。请勿填写可识别患者身份的信息（PHI）。' ); ?></p>
		</div>
		<div class="partner-downloads-grid">
			<?php yuncheng_render_downloads( yuncheng_download_resources() ); ?>
		</div>
	</div>
</section>

<section class="section section-partner-alt" id="partner-process">
	<div class="container">
		<h2 class="partner-process-title"><?php yc_e( '合作流程' ); ?></h2>
		<div class="partner-process-grid">
			<div class="partner-step">
				<span class="partner-step-no">01</span>
				<h3><?php yc_e( '需求梳理' ); ?></h3>
				<p><?php yc_e( '了解您的产品范围、材料偏好、病例量与质量要求，明确合作边界。' ); ?></p>
			</div>
			<div class="partner-step">
				<span class="partner-step-no">02</span>
				<h3><?php yc_e( '工厂匹配' ); ?></h3>
				<p><?php yc_e( '结合需求筛选并推荐具备相应资质与产能的中国制造伙伴。' ); ?></p>
			</div>
			<div class="partner-step">
				<span class="partner-step-no">03</span>
				<h3><?php yc_e( '技术沟通与跟进' ); ?></h3>
				<p><?php yc_e( '协助规格确认、工艺沟通、打样与生产进度跟踪，减少信息失真。' ); ?></p>
			</div>
			<div class="partner-step">
				<span class="partner-step-no">04</span>
				<h3><?php yc_e( '出货前质检协调' ); ?></h3>
				<p><?php yc_e( '按约定标准组织结构化出货前检查并反馈结果，降低到货争议。' ); ?></p>
			</div>
		</div>

		<div class="partner-articles-block partner-articles-terms">
			<?php yuncheng_render_latest_posts( -1, '中国供应链合作', 'category', '', '服务范围、费用与权责' ); ?>
		</div>

		<div class="partner-articles-block partner-articles-tech">
			<?php yuncheng_render_latest_posts( -1, '义齿技术与材料', 'category', '', '技术文章：设计、制造与材料' ); ?>
		</div>

		<div class="partner-inquiry-block">
			<?php yuncheng_render_partner_form( 'partner-detail-inquiry' ); ?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
