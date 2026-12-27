<?php
/**
 * 首页首屏
 *
 * @package Yuncheng
 */

$yc_hero_title   = yuncheng_get_option( 'hero_title', '用数据看清趋势，用软件连接现场' );
$yc_hero_lines   = preg_split( '/[，,]/u', $yc_hero_title );
$yc_hero_line1   = trim( isset( $yc_hero_lines[0] ) ? $yc_hero_lines[0] : $yc_hero_title );
$yc_hero_line2   = trim( isset( $yc_hero_lines[1] ) ? $yc_hero_lines[1] : '' );
?>
<section class="hero" id="hero">
	<div class="container hero-grid">
		<div class="hero-copy">
			<p class="eyebrow"><?php yc_e( '允澄 · YUNCHENG　/　数据与分析软件服务' ); ?></p>
			<h1><?php echo esc_html( $yc_hero_line1 ); ?><?php if ( $yc_hero_line2 ) : ?><br><span class="hero-title-indent"><?php echo esc_html( $yc_hero_line2 ); ?></span><?php endif; ?></h1>
			<ul class="tag-list" aria-label="<?php yc_attr( '核心关键词' ); ?>">
				<li><?php yc_e( '经济数据分析' ); ?></li>
				<li><?php yc_e( '工业物联网' ); ?></li>
				<li><?php yc_e( '信息采集软件' ); ?></li>
			</ul>
			<div class="hero-actions">
				<a class="btn btn-primary" href="#economic-analysis"><?php yc_e( '查看服务' ); ?></a>
				<a class="btn btn-outline" href="#contact"><?php yc_e( '联系我们' ); ?></a>
			</div>
		</div>

		<div class="hero-visual">
			<svg viewBox="0 0 520 420" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
				<defs>
					<linearGradient id="yc-bar" x1="0" y1="0" x2="0" y2="1">
						<stop offset="0%" stop-color="#2f80ed"/>
						<stop offset="100%" stop-color="#0b3d6e"/>
					</linearGradient>
					<linearGradient id="yc-area" x1="0" y1="0" x2="0" y2="1">
						<stop offset="0%" stop-color="#17b6a6" stop-opacity=".35"/>
						<stop offset="100%" stop-color="#17b6a6" stop-opacity="0"/>
					</linearGradient>
				</defs>
				<rect x="10" y="10" width="500" height="400" rx="24" fill="#f4f8fc" stroke="#dce7f2"/>
				<g stroke="#e3ebf4" stroke-width="1">
					<line x1="50" y1="330" x2="470" y2="330"/>
					<line x1="50" y1="260" x2="470" y2="260"/>
					<line x1="50" y1="190" x2="470" y2="190"/>
					<line x1="50" y1="120" x2="470" y2="120"/>
				</g>
				<g fill="url(#yc-bar)">
					<rect x="80" y="230" width="46" height="100" rx="6"/>
					<rect x="146" y="190" width="46" height="140" rx="6"/>
					<rect x="212" y="150" width="46" height="180" rx="6"/>
					<rect x="278" y="205" width="46" height="125" rx="6"/>
					<rect x="344" y="120" width="46" height="210" rx="6"/>
					<rect x="410" y="90" width="46" height="240" rx="6"/>
				</g>
				<path d="M100 250 L166 215 L232 165 L298 195 L364 110 L430 75 L430 330 L100 330 Z" fill="url(#yc-area)"/>
				<polyline points="100,250 166,215 232,165 298,195 364,110 430,75" fill="none" stroke="#17b6a6" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
				<g fill="#ffffff" stroke="#17b6a6" stroke-width="3">
					<circle cx="100" cy="250" r="5"/><circle cx="166" cy="215" r="5"/><circle cx="232" cy="165" r="5"/><circle cx="298" cy="195" r="5"/><circle cx="364" cy="110" r="5"/><circle cx="430" cy="75" r="5"/>
				</g>
				<circle cx="430" cy="75" r="12" fill="#17b6a6" opacity=".18"/>
			</svg>
			<?php if ( yc_is_overseas_site() ) : ?>
			<a class="hero-dental-badge" href="<?php echo esc_url( yuncheng_partner_page_url() ); ?>" aria-label="<?php yc_attr( '中国供应链合作顾问' ); ?>" title="China Sourcing Partner">
				<img src="<?php echo esc_url( YUNCHENG_URI . '/assets/images/dental-sourcing-tooth.svg' ); ?>" alt="">
				<span>China Sourcing Partner</span>
			</a>
			<?php endif; ?>
		</div>
	</div>
</section>
