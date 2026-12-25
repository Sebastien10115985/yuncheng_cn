<?php
/**
 * 主题板块一：经济数据分析
 *
 * @package Yuncheng
 */

?>
<section class="section section-theme" id="economic-analysis">
	<div class="container theme-grid">
		<div class="theme-intro">
			<span class="theme-no">01 / 核心服务</span>
			<h2>经济数据分析</h2>
			<p class="theme-lead">把宏观与行业数据整理成可跟踪的指标体系，输出清晰、可复核的分析结论，让数据真正服务于判断。</p>
			<ul class="feature-list">
				<li>宏观指标监测</li>
				<li>行业景气研判</li>
				<li>流动性与周期分析</li>
				<li>可视化报告与看板</li>
			</ul>
			<?php yuncheng_render_video_embeds( yuncheng_economic_resources() ); ?>
			<a class="btn btn-primary" href="<?php echo esc_url( yuncheng_service_page_url( 'economic-analysis' ) ); ?>">了解详情 &rarr;</a>
		</div>

		<div class="theme-resources">
			<h3>演示与资源</h3>
			<?php yuncheng_render_resource_cards( yuncheng_economic_resources() ); ?>

			<?php yuncheng_render_latest_posts( 3, '经济数据分析', 'category', yuncheng_service_page_url( 'economic-analysis' ) ); ?>
		</div>
	</div>
</section>
