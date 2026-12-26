<?php
/**
 * 首页小程序与产品演示
 *
 * links 用于放置在线演示地址（国内 / 国外镜像），二维码用于微信小程序。
 *
 * @package Yuncheng
 */

$yc_apps = array(
	array(
		'title' => yc_t( '行业景气与流动性分析' ),
		'cat'   => yc_t( '产品演示' ),
		'desc'  => yc_t( '中国行业景气度与流动性分析看板，可在线交互查看指标与趋势。' ),
		'links' => array(
			array(
				'label'   => yc_t( '国内访问（推荐）' ),
				'url'     => 'https://sebastienkwg-industryboom-and-liquidityanalysis-of.ms.show',
				'primary' => true,
			),
			array(
				'label'   => yc_t( '国外备用' ),
				'url'     => 'https://industryboom-and-liquidityanalysis-of-china.streamlit.app/',
				'primary' => false,
			),
		),
	),
	array(
		'title' => yc_t( '设备巡检助手' ),
		'cat'   => yc_t( '工业物联网' ),
		'desc'  => yc_t( '现场巡检记录、异常上报与工单流转，数据自动汇总。' ),
	),
	array(
		'title' => yc_t( '信息上报工具' ),
		'cat'   => yc_t( '信息采集' ),
		'desc'  => yc_t( '标准化表单采集，支持离线填报与批量导入。' ),
	),
	array(
		'title' => yc_t( '指标看板' ),
		'cat'   => yc_t( '可视化' ),
		'desc'  => yc_t( '把分析结论做成可分享的移动端看板，随时掌握变化。' ),
	),
);
?>
<section class="section section-miniapps" id="miniapps">
	<div class="container">
		<div class="section-head">
			<p class="eyebrow"><?php yc_e( '产品演示 / DEMOS' ); ?></p>
			<h2><?php yc_e( '随手可用的小程序与演示' ); ?></h2>
			<p><?php yc_e( '在线演示可直接打开，微信小程序扫码即可体验。' ); ?></p>
		</div>

		<div class="card-grid four">
			<?php foreach ( $yc_apps as $app ) : ?>
				<article class="app-card">
					<div class="app-head">
						<span class="app-icon" aria-hidden="true">
							<svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/><rect x="14" y="3" width="7" height="7" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/><rect x="3" y="14" width="7" height="7" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/><rect x="14" y="14" width="7" height="7" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
						</span>
						<span class="app-cat"><?php echo esc_html( $app['cat'] ); ?></span>
					</div>
					<h3><?php echo esc_html( $app['title'] ); ?></h3>
					<p><?php echo esc_html( $app['desc'] ); ?></p>

					<?php if ( ! empty( $app['links'] ) ) : ?>
						<div class="app-links">
							<?php foreach ( $app['links'] as $link ) : ?>
								<a class="btn btn-sm <?php echo $link['primary'] ? 'btn-primary' : 'btn-outline'; ?>" href="<?php echo esc_url( $link['url'] ); ?>" target="_blank" rel="noopener noreferrer">
									<?php echo esc_html( $link['label'] ); ?>
								</a>
							<?php endforeach; ?>
						</div>
						<span class="app-link-note"><?php yc_e( '国外站点访问较慢，建议优先使用国内地址' ); ?></span>
					<?php else : ?>
						<div class="app-qr">
							<div class="qr-box" role="img" aria-label="<?php echo esc_attr( $app['title'] . yc_t( '小程序二维码占位' ) ); ?>">QR</div>
							<span><?php yc_e( '微信扫码体验' ); ?></span>
						</div>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>

		<p class="section-note"><?php echo wp_kses_post( yc_t( '在 <code>miniapps.php</code> 中维护演示地址与小程序码；有 <code>links</code> 的卡片显示在线入口，其余显示扫码入口。' ) ); ?></p>
	</div>
</section>
