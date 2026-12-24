<?php
/**
 * 主题板块二：工业物联网
 *
 * @package Yuncheng
 */

$yc_resources = array(
	array(
		'title' => '设备巡检助手（小程序）',
		'desc'  => '现场巡检记录、异常上报与工单流转，数据自动汇总。',
		'url'   => yuncheng_service_page_url( 'industrial-iot' ),
		'label' => '了解小程序',
		'kind'  => 'app',
	),
	array(
		'title' => '信息上报工具（小程序）',
		'desc'  => '标准化表单采集，支持离线填报与批量导入。',
		'url'   => yuncheng_service_page_url( 'industrial-iot' ),
		'label' => '了解小程序',
		'kind'  => 'app',
	),
);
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
			<h3>相关小程序</h3>
			<div class="resource-list">
				<?php foreach ( $yc_resources as $resource ) : ?>
					<a class="resource-card" href="<?php echo esc_url( $resource['url'] ); ?>">
						<span class="resource-icon <?php echo esc_attr( $resource['kind'] ); ?>" aria-hidden="true">
							<svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/><rect x="14" y="3" width="7" height="7" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/><rect x="3" y="14" width="7" height="7" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/><rect x="14" y="14" width="7" height="7" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
						</span>
						<span class="resource-body">
							<strong><?php echo esc_html( $resource['title'] ); ?></strong>
							<span><?php echo esc_html( $resource['desc'] ); ?></span>
							<em><?php echo esc_html( $resource['label'] ); ?> &rarr;</em>
						</span>
					</a>
				<?php endforeach; ?>
			</div>

			<?php yuncheng_render_latest_posts( 3, '物联网', 'post_tag', yuncheng_service_page_url( 'industrial-iot' ) ); ?>
		</div>
	</div>
</section>
