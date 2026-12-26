<?php
/**
 * 首页视频中心
 *
 * url 支持三种类型：
 * - 留空：仅展示卡片
 * - mp4/webm/ogg 直链或可嵌入页面：弹窗播放
 * - type => 'link' 的外链（如微信公众号文章）：新标签打开
 *
 * @package Yuncheng
 */

$yc_videos = array(
	array(
		'title'    => yc_t( '产品演示：行业景气与流动性分析' ),
		'desc'     => yc_t( '通过微信公众号文章查看演示视频，了解看板的指标与方法。' ),
		'duration' => yc_t( '外链' ),
		'url'      => 'https://yunchengsoft.cn/wp-content/uploads/2026/12/industry-boom-dashboard-intro.mp4',
		'type'     => 'link',
	),
	array(
		'title'    => yc_t( '工业物联网：设备数据接入现场演示' ),
		'desc'     => yc_t( '展示从传感器采集到平台告警的完整链路。' ),
		'duration' => '12:10',
		'url'      => '',
	),
);
?>
<section class="section section-videos" id="videos">
	<div class="container">
		<div class="section-head">
			<p class="eyebrow"><?php yc_e( '视频中心 / VIDEOS' ); ?></p>
			<h2><?php yc_e( '用视频讲清楚怎么做' ); ?></h2>
			<p><?php yc_e( '录制的讲解与演示视频集中在这里，点击卡片即可观看。' ); ?></p>
		</div>

		<div class="card-grid three">
			<?php foreach ( $yc_videos as $video ) : ?>
				<?php $yc_video_type = isset( $video['type'] ) ? $video['type'] : 'embed'; ?>
				<article class="video-card"<?php if ( $video['url'] ) : ?> data-video-url="<?php echo esc_url( $video['url'] ); ?>" data-video-type="<?php echo esc_attr( $yc_video_type ); ?>"<?php endif; ?>>
					<div class="video-thumb" role="button" tabindex="0" aria-label="<?php echo esc_attr( yc_t( '观看：' ) . $video['title'] ); ?>">
						<span class="play-btn" aria-hidden="true"></span>
						<span class="video-duration"><?php echo esc_html( $video['duration'] ); ?></span>
					</div>
					<div class="video-body">
						<h3><?php echo esc_html( $video['title'] ); ?></h3>
						<p><?php echo esc_html( $video['desc'] ); ?></p>
					</div>
				</article>
			<?php endforeach; ?>
		</div>

		<p class="section-note"><?php echo wp_kses_post( yc_t( '在 <code>videos.php</code> 维护视频：直链/可嵌入页会弹窗播放；外链文章设 <code>type</code> 为 <code>link</code>，点击后新标签打开。' ) ); ?></p>
	</div>
</section>

<div class="video-modal" id="video-modal" hidden>
	<button class="video-modal-close" type="button" aria-label="<?php yc_attr( '关闭视频' ); ?>">&times;</button>
	<div class="video-modal-inner"></div>
</div>
