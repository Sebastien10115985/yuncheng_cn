<?php
/**
 * 主题板块一：经济基本面分析
 *
 * @package Yuncheng
 */

$yc_resources = array(
	array(
		'title' => '作品在线演示：行业景气与流动性分析',
		'desc'  => '允澄完成的可交互作品，支持查看重点指标与趋势，国内/国外双入口。',
		'url'   => 'https://sebastienkwg-industryboom-and-liquidityanalysis-of.ms.show',
		'label' => '打开演示',
		'kind'  => 'demo',
		'badge' => '允澄作品',
	),
	array(
		'title' => '演示视频：如何读懂一组指标',
		'desc'  => '从数据口径到解读方法，演示一套可复用的分析流程。',
		'url'   => 'https://mp.weixin.qq.com/s/qiYkrubsArsjxn-QoMHH8A',
		'label' => '观看视频',
		'kind'  => 'video',
	),
);
?>
<section class="section section-theme" id="economic-analysis">
	<div class="container theme-grid">
		<div class="theme-intro">
			<span class="theme-no">01 / 核心服务</span>
			<h2>经济基本面分析</h2>
			<p class="theme-lead">把宏观与行业数据整理成可跟踪的指标体系，输出清晰、可复核的分析结论，让数据真正服务于判断。</p>
			<ul class="feature-list">
				<li>宏观指标监测</li>
				<li>行业景气研判</li>
				<li>流动性与周期分析</li>
				<li>可视化报告与看板</li>
			</ul>
			<a class="btn btn-primary" href="<?php echo esc_url( yuncheng_service_page_url( 'economic-analysis' ) ); ?>">了解详情 &rarr;</a>
		</div>

		<div class="theme-resources">
			<h3>演示与资源</h3>
			<div class="resource-list">
				<?php foreach ( $yc_resources as $resource ) : ?>
					<a class="resource-card" href="<?php echo esc_url( $resource['url'] ); ?>" target="_blank" rel="noopener noreferrer">
						<span class="resource-icon <?php echo esc_attr( $resource['kind'] ); ?>" aria-hidden="true">
							<?php if ( 'video' === $resource['kind'] ) : ?>
								<svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z" fill="currentColor"/></svg>
							<?php else : ?>
								<svg viewBox="0 0 24 24"><path d="M4 20V10m5 10V4m5 16v-7m5 7V8" stroke="currentColor" stroke-width="2" stroke-linecap="round" fill="none"/></svg>
							<?php endif; ?>
						</span>
						<span class="resource-body">
							<?php if ( ! empty( $resource['badge'] ) ) : ?>
								<span class="resource-badge"><?php echo esc_html( $resource['badge'] ); ?></span>
							<?php endif; ?>
							<strong><?php echo esc_html( $resource['title'] ); ?></strong>
							<span><?php echo esc_html( $resource['desc'] ); ?></span>
							<em><?php echo esc_html( $resource['label'] ); ?> &nearr;</em>
						</span>
					</a>
				<?php endforeach; ?>
			</div>

			<?php
			$yc_latest_posts = new WP_Query( array(
				'posts_per_page'      => 3,
				'no_found_rows'       => true,
				'ignore_sticky_posts' => true,
			) );
			?>
			<div class="article-mini">
				<h3>最新文章</h3>
				<?php if ( $yc_latest_posts->have_posts() ) : ?>
					<ul class="article-mini-list">
						<?php while ( $yc_latest_posts->have_posts() ) : $yc_latest_posts->the_post(); ?>
							<li>
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y-m-d' ) ); ?></time>
							</li>
						<?php endwhile; ?>
					</ul>
				<?php else : ?>
					<p class="article-mini-empty">文章正在整理中，敬请期待。</p>
				<?php endif; ?>
				<?php wp_reset_postdata(); ?>
			</div>
		</div>
	</div>
</section>
