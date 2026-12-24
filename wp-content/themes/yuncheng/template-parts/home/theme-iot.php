<?php
/**
 * 主题板块二：工业物联网
 *
 * @package Yuncheng
 */
?>
<section class="section section-theme section-theme-alt" id="industrial-iot">
	<div class="container theme-grid theme-grid-reverse">
		<div class="theme-intro">
			<span class="theme-no">02 / 核心服务</span>
			<h2>工业物联网</h2>
			<p class="theme-lead">连接现场设备与传感器，完成数据采集、状态监测和异常预警的闭环，让现场状态看得见、管得住。</p>
			<ul class="feature-list">
				<li>设备接入与联网</li>
				<li>现场数据采集</li>
				<li>实时监控与告警</li>
				<li>巡检与工单流转</li>
			</ul>
			<a class="btn btn-primary" href="<?php echo esc_url( yuncheng_service_page_url( 'industrial-iot' ) ); ?>">了解详情 &rarr;</a>
		</div>

		<div class="theme-resources">
			<h3>微模块实时监控演示</h3>
			<iframe
				class="iot-micro-module"
				src="<?php echo esc_url( YUNCHENG_URI . '/assets/micro-module/index.html' ); ?>"
				title="数据中心微模块程序化三维实时监控演示"
				loading="lazy"
			></iframe>

			<?php yuncheng_render_latest_posts( 3, '物联网', 'post_tag', yuncheng_service_page_url( 'industrial-iot' ) ); ?>
		</div>
	</div>
</section>
