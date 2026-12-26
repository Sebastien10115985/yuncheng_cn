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
			<span class="theme-no"><?php yc_e( '02 / 核心服务' ); ?></span>
			<h2><?php yc_e( '工业物联网' ); ?></h2>
			<p class="theme-lead"><?php yc_e( '连接现场设备与传感器，完成数据采集、状态监测和异常预警的闭环，让现场状态看得见、管得住。' ); ?></p>
			<ul class="feature-list">
				<li><?php yc_e( '设备接入与联网' ); ?></li>
				<li><?php yc_e( '现场数据采集' ); ?></li>
				<li><?php yc_e( '实时监控与告警' ); ?></li>
				<li><?php yc_e( '巡检与工单流转' ); ?></li>
			</ul>
			<a class="btn btn-primary" href="<?php echo esc_url( yuncheng_service_page_url( 'industrial-iot' ) ); ?>"><?php yc_e( '了解详情 &rarr;' ); ?></a>

			<?php yuncheng_render_latest_posts( 3, '物联网', array( 'category', 'post_tag' ), yuncheng_service_page_url( 'industrial-iot' ) ); ?>
		</div>

		<div class="theme-resources">
			<h3><?php yc_e( '微模块实时监控演示' ); ?></h3>
			<?php yuncheng_render_micro_module( true ); ?>

			<h3 class="theme-resources-sub"><?php yc_e( '在线演示' ); ?></h3>
			<?php yuncheng_render_resource_cards( yuncheng_iot_resources() ); ?>
		</div>
	</div>
</section>
