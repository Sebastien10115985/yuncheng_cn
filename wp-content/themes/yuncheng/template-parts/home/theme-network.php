<?php
/**
 * 主题板块三：网络技术
 *
 * @package Yuncheng
 */

$yc_resources = array(
	array(
		'title' => '虚拟化与网络技术实践',
		'desc'  => '具体的案例与演示正在整理中，敬请期待。',
		'url'   => yuncheng_service_page_url( 'network-technology' ),
		'label' => '查看详情',
		'kind'  => 'app',
	),
);
?>
<section class="section section-theme" id="network-technology">
	<canvas class="network-bg-canvas" aria-hidden="true"></canvas>
	<div class="container theme-grid">
		<div class="theme-intro">
			<span class="theme-no">03 / 核心服务</span>
			<h2>网络技术</h2>
			<p class="theme-lead">围绕虚拟化、网络与边缘计算，提供支撑数据采集与系统集成的基础能力，让上层应用稳定、可靠地运行。</p>
			<ul class="feature-list">
				<li>虚拟化与边缘部署</li>
				<li>网络与设备互联</li>
				<li>系统集成与接口</li>
				<li>运维与监控</li>
			</ul>
			<a class="btn btn-primary" href="<?php echo esc_url( yuncheng_service_page_url( 'network-technology' ) ); ?>">了解详情 &rarr;</a>
		</div>

		<div class="theme-resources">
			<h3>相关资源</h3>
			<div class="resource-list">
				<?php foreach ( $yc_resources as $resource ) : ?>
					<a class="resource-card" href="<?php echo esc_url( $resource['url'] ); ?>">
						<span class="resource-icon <?php echo esc_attr( $resource['kind'] ); ?>" aria-hidden="true">
							<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="5" cy="5" r="2" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="19" cy="5" r="2" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="5" cy="19" r="2" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="19" cy="19" r="2" fill="none" stroke="currentColor" stroke-width="2"/><path d="M6.4 6.4l3.2 3.2m4.8 4.8l3.2 3.2m0-11.2l-3.2 3.2m-4.8 4.8l-3.2 3.2" stroke="currentColor" stroke-width="1.6"/></svg>
						</span>
						<span class="resource-body">
							<strong><?php echo esc_html( $resource['title'] ); ?></strong>
							<span><?php echo esc_html( $resource['desc'] ); ?></span>
							<em><?php echo esc_html( $resource['label'] ); ?> &rarr;</em>
						</span>
					</a>
				<?php endforeach; ?>
			</div>

			<?php yuncheng_render_latest_posts( 3, '网络技术', 'category', yuncheng_service_page_url( 'network-technology' ) ); ?>
		</div>
	</div>
</section>
