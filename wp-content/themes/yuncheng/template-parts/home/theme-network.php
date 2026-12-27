<?php
/**
 * 主题板块三：网络技术
 *
 * @package Yuncheng
 */
?>
<section class="section section-theme" id="network-technology">
	<canvas class="network-bg-canvas" aria-hidden="true"></canvas>
	<div class="container theme-grid">
		<div class="theme-intro">
			<span class="theme-no"><?php yc_e( '03 / 核心服务' ); ?></span>
			<h2><?php yc_e( '网络技术' ); ?></h2>
			<p class="theme-lead"><?php yc_e( '围绕虚拟化、网络与边缘计算，提供支撑数据采集与系统集成的基础能力，让上层应用稳定、可靠地运行。' ); ?></p>
			<ul class="feature-list">
				<li><?php yc_e( '虚拟化与边缘部署' ); ?></li>
				<li><?php yc_e( '网络与设备互联' ); ?></li>
				<li><?php yc_e( '系统集成与接口' ); ?></li>
				<li><?php yc_e( '运维与监控' ); ?></li>
			</ul>
			<a class="btn btn-primary" href="<?php echo esc_url( yuncheng_service_page_url( 'network-technology' ) ); ?>"><?php yc_e( '了解详情 &rarr;' ); ?></a>
		</div>

		<div class="theme-resources">
			<?php yuncheng_render_latest_posts( 10, '网络技术', 'category', yuncheng_service_page_url( 'network-technology' ) ); ?>
		</div>
	</div>
</section>
