<?php
/**
 * 首页外部平台入口
 *
 * @package Yuncheng
 */

$yc_links = array(
	array(
		'name' => 'Streamlit',
		'url'  => 'https://streamlit.io',
		'desc' => '用 Python 快速搭建数据应用，把分析成果变成可交互的页面。',
		'tag'  => '数据应用',
	),
	array(
		'name' => 'ModelScope',
		'url'  => 'https://modelscope.cn',
		'desc' => '模型与小程序生态，连接 AI 能力和真实业务场景。',
		'tag'  => 'AI 生态',
	),
);
?>
<section class="section section-links" id="links">
	<div class="container">
		<div class="section-head">
			<p class="eyebrow">相关平台 / PLATFORMS</p>
			<h2>在熟悉的平台上找到我们</h2>
			<p>数据应用与 AI 小程序的展示入口。</p>
		</div>

		<div class="card-grid two">
			<?php foreach ( $yc_links as $link ) : ?>
				<a class="link-card" href="<?php echo esc_url( $link['url'] ); ?>" target="_blank" rel="noopener noreferrer">
					<span class="link-logo" aria-hidden="true"><?php echo esc_html( substr( $link['name'], 0, 1 ) ); ?></span>
					<span class="link-body">
						<strong><?php echo esc_html( $link['name'] ); ?> <span aria-hidden="true">&nearr;</span></strong>
						<span><?php echo esc_html( $link['desc'] ); ?></span>
					</span>
					<span class="link-tag"><?php echo esc_html( $link['tag'] ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>

		<p class="section-note">如需指向具体的 Streamlit 应用或 ModelScope 小程序页面，直接替换上面数组中的 <code>url</code>。</p>
	</div>
</section>
