<?php
/**
 * 首页核心服务
 *
 * @package Yuncheng
 */

$yc_services = array(
	array(
		'no'    => '01',
		'title' => yc_t( '经济数据分析' ),
		'desc'  => yc_t( '把宏观与行业数据整理成可跟踪的指标体系，输出清晰、可复核的分析结论。' ),
		'items' => array( yc_t( '指标监测' ), yc_t( '周期与景气研判' ), yc_t( '可视化报告' ) ),
		'icon'  => 'chart',
	),
	array(
		'no'    => '02',
		'title' => yc_t( '工业物联网' ),
		'desc'  => yc_t( '连接现场设备与传感器，完成数据采集、状态监测和异常预警的闭环。' ),
		'items' => array( yc_t( '设备接入' ), yc_t( '实时监控' ), yc_t( '异常预警' ) ),
		'icon'  => 'network',
	),
	array(
		'no'    => '03',
		'title' => yc_t( '信息采集软件' ),
		'desc'  => yc_t( '面向多源异构信息，提供采集、清洗、入库与流程化上报的软件工具。' ),
		'items' => array( yc_t( '表单与采集' ), yc_t( '数据治理' ), yc_t( '接口对接' ) ),
		'icon'  => 'database',
	),
);
?>
<section class="section section-services" id="services">
	<div class="container">
		<div class="section-head">
			<p class="eyebrow"><?php yc_e( '核心服务 / WHAT WE DO' ); ?></p>
			<h2><?php yc_e( '把复杂数据，变成清晰决策' ); ?></h2>
			<p><?php yc_e( '围绕经济数据分析、工业物联网与信息采集软件，提供从采集、治理到可视化交付的一体化能力。' ); ?></p>
		</div>

		<div class="card-grid three">
			<?php foreach ( $yc_services as $service ) : ?>
				<article class="service-card">
					<span class="service-icon" aria-hidden="true">
						<?php if ( 'chart' === $service['icon'] ) : ?>
							<svg viewBox="0 0 24 24"><path d="M4 20V10m5 10V4m5 16v-7m5 7V8" stroke="currentColor" stroke-width="2" stroke-linecap="round" fill="none"/></svg>
						<?php elseif ( 'network' === $service['icon'] ) : ?>
							<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="5" cy="5" r="2" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="19" cy="5" r="2" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="5" cy="19" r="2" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="19" cy="19" r="2" fill="none" stroke="currentColor" stroke-width="2"/><path d="M6.4 6.4l3.2 3.2m4.8 4.8l3.2 3.2m0-11.2l-3.2 3.2m-4.8 4.8l-3.2 3.2" stroke="currentColor" stroke-width="1.6"/></svg>
						<?php else : ?>
							<svg viewBox="0 0 24 24"><ellipse cx="12" cy="5" rx="8" ry="3" fill="none" stroke="currentColor" stroke-width="2"/><path d="M4 5v7c0 1.7 3.6 3 8 3s8-1.3 8-3V5M4 12v7c0 1.7 3.6 3 8 3s8-1.3 8-3v-7" fill="none" stroke="currentColor" stroke-width="2"/></svg>
						<?php endif; ?>
					</span>
					<span class="service-no"><?php echo esc_html( $service['no'] ); ?></span>
					<h3><?php echo esc_html( $service['title'] ); ?></h3>
					<p><?php echo esc_html( $service['desc'] ); ?></p>
					<ul class="feature-list">
						<?php foreach ( $service['items'] as $item ) : ?>
							<li><?php echo esc_html( $item ); ?></li>
						<?php endforeach; ?>
					</ul>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
