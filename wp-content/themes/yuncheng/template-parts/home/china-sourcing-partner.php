<?php
/**
 * 海外站专属板块：China Sourcing Partner（牙科供应链协调）
 *
 * @package Yuncheng
 */

if ( ! yc_is_overseas_site() ) {
	return;
}

$yc_tooth_svg         = YUNCHENG_URI . '/assets/images/dental-sourcing-tooth.svg';
$yc_partner_page_url  = yuncheng_partner_page_url();
$yc_partner_form_url  = $yc_partner_page_url . '#partner-detail-inquiry';
?>
<section class="section section-partner" id="china-sourcing-partner">
	<div class="container">
		<div class="partner-hero">
			<div class="partner-intro">
				<span class="theme-no"><?php yc_e( '04 / 独立业务' ); ?></span>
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
					<a class="btn btn-primary partner-cta" href="<?php echo esc_url( $yc_partner_form_url ); ?>"><?php yc_e( '与我合作' ); ?></a>
					<a class="btn btn-outline" href="<?php echo esc_url( $yc_partner_page_url ); ?>"><?php yc_e( '了解合作流程' ); ?></a>
				</div>

				<div class="partner-disclaimer">
					<strong><?php yc_e( '身份说明' ); ?></strong>
					<p><?php yc_e( '我以服务费的名义提供寻源协调、技术沟通、项目跟进与质检支持。我不是牙科技工所、制造商、销售主体、进口商、临床服务提供方或法规审批机构。' ); ?></p>
				</div>
			</div>

			<div class="partner-visual">
				<div class="partner-visual-card">
					<img src="<?php echo esc_url( $yc_tooth_svg ); ?>" alt="<?php yc_attr( '中国供应链合作顾问' ); ?>" loading="lazy">
					<div class="partner-visual-caption">
						<span>China Sourcing Partner</span>
						<a class="btn btn-primary" href="<?php echo esc_url( $yc_partner_form_url ); ?>"><?php yc_e( '提交合作意向' ); ?></a>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
