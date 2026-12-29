<?php
/**
 * 主题基础设置
 *
 * @package Yuncheng
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 主题支持与导航菜单
 */
function yuncheng_setup() {
	load_theme_textdomain( 'yuncheng', YUNCHENG_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );
	add_theme_support( 'custom-logo', array(
		'height'      => 48,
		'width'       => 160,
		'flex-width'  => true,
		'flex-height' => true,
	) );

	register_nav_menus( array(
		'primary' => __( '主导航', 'yuncheng' ),
		'footer'  => __( '页脚导航', 'yuncheng' ),
	) );
}
add_action( 'after_setup_theme', 'yuncheng_setup' );

/**
 * 主题激活时写入默认站点信息
 * 只在字段为空或仍是 WordPress 初始值/英文默认副标题时覆盖，避免改动已有站点。
 */
function yuncheng_set_default_options() {
	$default_name = '允澄 - 经济数据分析 · 工业物联网 · 信息采集软件';
	$default_desc = '允澄提供经济数据分析、工业物联网与信息采集软件服务，助力企业用数据驱动决策。';

	$site_name = get_option( 'blogname' );
	if ( ! $site_name || false !== strpos( $site_name, 'WordPress' ) ) {
		update_option( 'blogname', $default_name );
	}

	$site_desc = get_option( 'blogdescription' );
	if ( ! $site_desc || false !== strpos( $site_desc, 'WordPress' ) ) {
		update_option( 'blogdescription', $default_desc );
	}

	/* 固定链接设为文章名形式，对 SEO 更友好 */
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
}
add_action( 'after_switch_theme', 'yuncheng_set_default_options' );

/**
 * 三个主要服务页定义（slug => 标题）
 */
function yuncheng_service_pages() {
	return array(
		'economic-analysis'   => '经济数据分析',
		'industrial-iot'      => '工业物联网',
		'network-technology'  => '网络技术',
	);
}

/**
 * 获取服务详情页 URL；页面尚未创建时回退到首页对应的主题板块锚点
 */
function yuncheng_service_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		return get_permalink( $page );
	}
	return home_url( '/#' . $slug );
}

/**
 * 海外站「China Sourcing Partner」详情页 URL
 * 优先使用专用子域名 dental-sourcing.yunchengsoft.cn，未配置时回退到站内详情页
 */
function yuncheng_partner_page_url() {
	$url = 'https://dental-sourcing.yunchengsoft.cn/';
	return yc_is_en() ? add_query_arg( 'lang', 'en', $url ) : $url;
}

/**
 * 访问 dental-sourcing.yunchengsoft.cn 首页时，直接呈现 China Sourcing Partner 详情页
 */
function yuncheng_partner_subdomain_template( $template ) {
	if ( yc_is_partner_subdomain() && is_front_page() ) {
		$partner_template = YUNCHENG_DIR . '/page-china-sourcing-partner.php';
		if ( file_exists( $partner_template ) ) {
			return $partner_template;
		}
	}
	return $template;
}
add_filter( 'template_include', 'yuncheng_partner_subdomain_template', 99 );

/**
 * 子域名首页避免被 WordPress 规范化重定向回主站
 */
function yuncheng_partner_subdomain_canonical( $redirect_url ) {
	if ( yc_is_partner_subdomain() ) {
		return false;
	}
	return $redirect_url;
}
add_filter( 'redirect_canonical', 'yuncheng_partner_subdomain_canonical' );

/**
 * 经济数据分析的演示与视频资源（首页和服务详情页共用）
 *
 * $video_url 传入时覆盖视频地址（首页使用新动画），不传则默认原视频（详情页使用）。
 */
function yuncheng_economic_resources( $video_url = '' ) {
	if ( ! $video_url ) {
		$video_url = home_url( '/wp-content/uploads/2026/12/industry-boom-dashboard-intro.mp4' );
	}
	return array(
		array(
			'title' => yc_t( '作品在线演示：行业景气与流动性分析' ),
			'desc'  => yc_t( '允澄完成的可交互作品，支持查看重点指标与趋势，国内/国外双入口。' ),
			'url'   => 'https://sebastienkwg-industryboom-and-liquidityanalysis-of.ms.show',
			'label' => yc_t( '打开演示' ),
			'kind'  => 'demo',
			'badge' => yc_t( '允澄作品' ),
		),
		array(
			'title' => yc_t( '作品在线演示：资源优选展示' ),
			'desc'  => yc_t( '允澄部署的资源优选展示服务，可在线查看。' ),
			'url'   => 'https://resource.yunchengsoft.cn/showcase',
			'label' => yc_t( '打开展示' ),
			'kind'  => 'demo',
			'badge' => yc_t( '允澄作品' ),
		),
		array(
			'title' => yc_t( '视频介绍：行业景气度与流动性分析设计原理' ),
			'desc'  => yc_t( '从数据口径到解读方法，演示一套可复用的分析流程。' ),
			'url'   => $video_url,
			'label' => yc_t( '观看视频' ),
			'kind'  => 'video',
		),
	);
}

/**
 * 工业物联网在线演示地址
 */
function yuncheng_iot_demo_url() {
	return 'https://iot.yunchengsoft.cn/#/dashboard';
}

/**
 * 工业物联网在线演示资源卡片（首页板块与详情页共用）
 */
function yuncheng_iot_resources() {
	return array(
		array(
			'title' => yc_t( '工业物联网在线演示：设备监控看板' ),
			'desc'  => yc_t( '允澄部署的工业物联网实时数据看板，可在线查看设备接入、状态监测与分析。' ),
			'url'   => yuncheng_iot_demo_url(),
			'label' => yc_t( '打开演示' ),
			'kind'  => 'demo',
			'badge' => yc_t( '允澄作品' ),
		),
	);
}

/**
 * 可下载资源列表（客户表单 / 模板等）。新增资源只需在数组中追加一项。
 *
 * 每项字段：title / desc / badge / format / url / filename
 * url 为文件实际地址，filename 为下载时保存的文件名（download 属性）。
 */
function yuncheng_download_resources() {
	$base = YUNCHENG_URI . '/assets/downloads/';
	return array(
		array(
			'title'    => yc_t( '牙科病例受理与处方单（RX）模板' ),
			'desc'     => yc_t( '中文版收单模板（RX-01，v1.0），供中文客户填写病例信息与处方需求。请勿填写可识别患者身份的信息（PHI），仅使用病例号。' ),
			'badge'    => yc_t( '中文版' ),
			'format'   => 'DOCX',
			'url'      => $base . 'dental-case-intake-rx-form-v1.0-zh.docx',
			'filename' => '牙科病例受理与处方单（RX）模板 v1.0.docx',
		),
		array(
			'title'    => yc_t( '牙科病例受理与处方单（RX）模板' ),
			'desc'     => yc_t( '英文版收单模板（RX-01，v1.0），供海外牙科客户填写病例信息与处方需求。请勿填写可识别患者身份的信息（PHI），仅使用病例号。' ),
			'badge'    => yc_t( '英文版 · English' ),
			'format'   => 'DOCX',
			'url'      => $base . 'dental-case-intake-rx-form-v1.0-en.docx',
			'filename' => 'Dental Case Intake and Prescription (RX) Form v1.0.docx',
		),
	);
}

/**
 * 输出可下载资源文件列表（紧凑行样式）
 */
function yuncheng_render_downloads( $resources ) {
	foreach ( $resources as $item ) {
		?>
		<li class="download-item">
			<a href="<?php echo esc_url( $item['url'] ); ?>" download="<?php echo esc_attr( $item['filename'] ); ?>">
				<span class="download-icon" aria-hidden="true">
					<svg viewBox="0 0 24 24"><path d="M12 3v12m0 0l-4-4m4 4l4-4M4 17v2a2 2 0 002 2h12a2 2 0 002-2v-2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none"/></svg>
				</span>
				<span class="download-item-main">
					<strong><?php echo esc_html( $item['title'] ); ?></strong>
					<span class="download-item-meta">
						<span class="download-badge"><?php echo esc_html( $item['badge'] ); ?></span>
						<span class="download-format"><?php echo esc_html( $item['format'] ); ?></span>
					</span>
				</span>
				<span class="download-item-action"><?php yc_e( '点击下载' ); ?> &darr;</span>
			</a>
		</li>
		<?php
	}
}

/**
 * 输出视频介绍的内嵌播放器
 */
function yuncheng_render_video_embeds( $resources ) {
	foreach ( $resources as $resource ) {
		if ( 'video' !== $resource['kind'] ) {
			continue;
		}
		?>
		<figure class="video-embed">
			<video controls preload="metadata" playsinline src="<?php echo esc_url( $resource['url'] ); ?>" title="<?php echo esc_attr( $resource['title'] ); ?>"></video>
			<figcaption><strong><?php echo esc_html( $resource['title'] ); ?></strong><span><?php echo esc_html( $resource['desc'] ); ?></span></figcaption>
		</figure>
		<?php
	}
}

/**
 * 输出资源卡片列表（跳过视频类型，视频由 yuncheng_render_video_embeds 单独输出）
 */
function yuncheng_render_resource_cards( $resources ) {
	$yc_cards = array();
	foreach ( $resources as $resource ) {
		if ( 'video' !== $resource['kind'] ) {
			$yc_cards[] = $resource;
		}
	}

	if ( ! $yc_cards ) {
		return;
	}

	echo '<div class="resource-list">';
	foreach ( $yc_cards as $resource ) {
		?>
		<a class="resource-card" href="<?php echo esc_url( $resource['url'] ); ?>" target="_blank" rel="noopener noreferrer">
			<span class="resource-icon <?php echo esc_attr( $resource['kind'] ); ?>" aria-hidden="true">
				<svg viewBox="0 0 24 24"><path d="M4 20V10m5 10V4m5 16v-7m5 7V8" stroke="currentColor" stroke-width="2" stroke-linecap="round" fill="none"/></svg>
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
		<?php
	}
	echo '</div>';
}

/**
 * 输出文章简短列表（首页和服务详情页共用）；可按分类或标签名称限定板块。
 * $limit 传 -1 表示不限数量；$more_url 用于首页标题处跳转到对应服务详情页。
 */
function yuncheng_render_latest_posts( $limit = 3, $term = '', $taxonomy = 'category', $more_url = '', $heading = '' ) {
	$heading = $heading ? yc_t( $heading ) : yc_t( '最新文章' );
	$yc_args = array(
		'posts_per_page'      => (int) $limit,
		'no_found_rows'       => true,
		'ignore_sticky_posts' => true,
	);
	if ( $term ) {
		$yc_taxonomies = (array) $taxonomy;
		if ( count( $yc_taxonomies ) > 1 ) {
			$yc_args['tax_query'] = array( 'relation' => 'OR' );
			foreach ( $yc_taxonomies as $yc_tax ) {
				$yc_args['tax_query'][] = array(
					'taxonomy' => $yc_tax,
					'field'    => 'name',
					'terms'    => (array) $term,
				);
			}
		} else {
			$yc_args['tax_query'] = array(
				array(
					'taxonomy' => $yc_taxonomies[0],
					'field'    => 'name',
					'terms'    => (array) $term,
				),
			);
		}
	}
	$yc_query = new WP_Query( $yc_args );
	echo '<div class="article-mini">';
	echo '<h3 class="article-mini-heading">';
	if ( $more_url ) {
		echo '<a class="article-mini-title" href="' . esc_url( $more_url ) . '">' . esc_html( $heading ) . '</a>';
		echo '<a class="article-mini-more" href="' . esc_url( $more_url ) . '">' . esc_html( yc_t( '查看全部 &rarr;' ) ) . '</a>';
	} else {
		echo '<span class="article-mini-title">' . esc_html( $heading ) . '</span>';
	}
	echo '</h3>';
	if ( $yc_query->have_posts() ) {
		echo '<ul class="article-mini-list">';
		while ( $yc_query->have_posts() ) {
			$yc_query->the_post();
			?>
			<li>
				<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y-m-d' ) ); ?></time>
			</li>
			<?php
		}
		echo '</ul>';
	} else {
		echo '<p class="article-mini-empty">' . esc_html( yc_t( '文章正在整理中，敬请期待。' ) ) . '</p>';
	}
	wp_reset_postdata();
	echo '</div>';
}

/**
 * 输出工业物联网微模块程序化三维实时监控演示（首页与详情页共用）
 * $dark 为 true 时启用深色主题，适配首页暗黑齿轮背景
 */
function yuncheng_render_micro_module( $dark = false ) {
	$src = YUNCHENG_URI . '/assets/micro-module/index.html?ver=' . YUNCHENG_VERSION . '&lang=' . yc_lang();
	if ( $dark ) {
		$src .= '&theme=dark';
	}
	?>
	<iframe
		class="iot-micro-module"
		src="<?php echo esc_url( $src ); ?>"
		title="<?php yc_attr( '数据中心微模块程序化三维实时监控演示' ); ?>"
	></iframe>
	<?php
}

/**
 * 自动创建三个服务详情页，并指定专用模板
 */
function yuncheng_create_service_pages() {
	foreach ( yuncheng_service_pages() as $slug => $title ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			continue;
		}
		$page_id = wp_insert_post( array(
			'post_title'    => $title,
			'post_name'     => $slug,
			'post_status'   => 'publish',
			'post_type'     => 'page',
			'page_template' => 'page-service.php',
		) );
		if ( $page_id && ! is_wp_error( $page_id ) ) {
			update_post_meta( $page_id, '_wp_page_template', 'page-service.php' );
		}
	}
}
add_action( 'after_switch_theme', 'yuncheng_create_service_pages' );

/**
 * 主题已激活时，首次进入后台也补齐缺失的服务页，避免详情链接指向空页面
 */
function yuncheng_ensure_service_pages() {
	if ( get_option( 'yuncheng_service_pages_created' ) ) {
		return;
	}
	yuncheng_create_service_pages();
	update_option( 'yuncheng_service_pages_created', 1 );
}
add_action( 'admin_init', 'yuncheng_ensure_service_pages' );

/**
 * 仅海外站自动创建「China Sourcing Partner」详情页（使用专用模板）
 */
function yuncheng_create_partner_page() {
	if ( ! yc_is_overseas_site() || get_page_by_path( 'china-sourcing-partner' ) ) {
		return;
	}
	$page_id = wp_insert_post( array(
		'post_title'    => 'China Sourcing Partner',
		'post_name'     => 'china-sourcing-partner',
		'post_status'   => 'publish',
		'post_type'     => 'page',
		'page_template' => 'page-china-sourcing-partner.php',
	) );
	if ( $page_id && ! is_wp_error( $page_id ) ) {
		update_post_meta( $page_id, '_wp_page_template', 'page-china-sourcing-partner.php' );
		update_post_meta( $page_id, '_yc_title_en', 'China Sourcing Partner' );
	}
}
add_action( 'after_switch_theme', 'yuncheng_create_partner_page' );

function yuncheng_ensure_partner_page() {
	if ( get_option( 'yuncheng_partner_page_created' ) ) {
		return;
	}
	yuncheng_create_partner_page();
	update_option( 'yuncheng_partner_page_created', 1 );
}
add_action( 'admin_init', 'yuncheng_ensure_partner_page' );

/**
 * 仅海外站自动创建「中国供应链合作」与「义齿技术与材料」两个文章分类
 * 前者放商务条款（服务范围、费用、权责），后者放义齿设计/制造/材料等技术文章
 */
function yuncheng_create_partner_category() {
	if ( ! yc_is_overseas_site() ) {
		return;
	}
	$old = get_term_by( 'name', '牙科供应链合作', 'category' );
	if ( $old ) {
		wp_update_term( $old->term_id, 'category', array( 'name' => '中国供应链合作' ) );
	}

	$categories = array(
		'中国供应链合作' => array(
			'slug'        => 'china-sourcing-partner',
			'name_en'     => 'China Sourcing Partner',
			'desc_en'     => 'Scope of services, fee structure, payment terms, remakes, liability and contractual terms.',
		),
		'义齿技术与材料' => array(
			'slug'        => 'dental-technical-articles',
			'name_en'     => 'Dental Technology & Materials',
			'desc_en'     => 'Technical articles on dental prosthetics design, manufacturing processes and materials.',
		),
	);

	foreach ( $categories as $name => $info ) {
		$term = get_term_by( 'name', $name, 'category' );
		if ( ! $term ) {
			$result = wp_insert_term( $name, 'category', array( 'slug' => $info['slug'] ) );
			if ( ! is_wp_error( $result ) ) {
				update_term_meta( $result['term_id'], '_yc_name_en', $info['name_en'] );
				update_term_meta( $result['term_id'], '_yc_description_en', $info['desc_en'] );
			}
		}
	}
}
add_action( 'after_switch_theme', 'yuncheng_create_partner_category' );
add_action( 'admin_init', 'yuncheng_create_partner_category' );

/**
 * 一次性迁移：把服务页标题与站点文案中的旧称改为“经济数据分析”
 */
function yuncheng_rename_economic_service() {
	if ( get_option( 'yuncheng_economic_renamed' ) ) {
		return;
	}

	$old = '经济基本面分析';
	$new = '经济数据分析';

	$page = get_page_by_path( 'economic-analysis' );
	if ( $page && $old === $page->post_title ) {
		wp_update_post( array(
			'ID'         => $page->ID,
			'post_title' => $new,
		) );
	}

	foreach ( array( 'blogname', 'blogdescription' ) as $option ) {
		$value = get_option( $option );
		if ( is_string( $value ) && false !== strpos( $value, $old ) ) {
			update_option( $option, str_replace( $old, $new, $value ) );
		}
	}

	foreach ( array( 'seo_keywords', 'hero_title', 'hero_subtitle', 'footer_tagline' ) as $mod ) {
		$value = get_theme_mod( $mod );
		if ( is_string( $value ) && false !== strpos( $value, $old ) ) {
			set_theme_mod( $mod, str_replace( $old, $new, $value ) );
		}
	}

	update_option( 'yuncheng_economic_renamed', 1 );
}
add_action( 'admin_init', 'yuncheng_rename_economic_service' );

/**
 * 加载样式与脚本（无阻塞、无多余依赖）
 */
function yuncheng_enqueue_assets() {
	wp_enqueue_style( 'yuncheng-main', YUNCHENG_URI . '/assets/css/main.css', array(), YUNCHENG_VERSION );
	wp_enqueue_script( 'yuncheng-main', YUNCHENG_URI . '/assets/js/main.js', array(), YUNCHENG_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'yuncheng_enqueue_assets' );

/**
 * 首页预加载齿轮背景图，减少滚动到工业板块时的等待
 */
function yuncheng_preload_industrial_bg() {
	if ( ! is_front_page() ) {
		return;
	}
	echo '<link rel="preload" as="image" href="' . esc_url( YUNCHENG_URI . '/assets/images/industrial-gears.webp' ) . '" type="image/webp">' . "\n";
}
add_action( 'wp_head', 'yuncheng_preload_industrial_bg', 1 );

/**
 * 未设置菜单时的默认导航
 */
function yuncheng_fallback_menu( $args = array() ) {
	$menu_class = isset( $args['menu_class'] ) ? $args['menu_class'] : 'menu';

	$items = array(
		home_url( '/' )                                   => yc_t( '首页' ),
		yuncheng_service_page_url( 'economic-analysis' )  => yc_t( '经济数据分析' ),
		yuncheng_service_page_url( 'industrial-iot' )     => yc_t( '工业物联网' ),
		yuncheng_service_page_url( 'network-technology' ) => yc_t( '网络技术' ),
	);

	echo '<ul class="' . esc_attr( $menu_class ) . '">';
	foreach ( $items as $url => $label ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	if ( yc_is_overseas_site() ) {
		echo '<li class="menu-divider" aria-hidden="true"><span></span></li>';
		echo '<li class="menu-partner"><a href="' . esc_url( yuncheng_partner_page_url() ) . '">China Sourcing Partner</a></li>';
	}
	echo '<li><a href="' . esc_url( home_url( '/#contact' ) ) . '">' . esc_html( yc_t( '联系' ) ) . '</a></li>';
	echo '</ul>';
}

/**
 * 海外站若使用 WP 自定义菜单，也在主导航末尾追加分隔线与「China Sourcing Partner」
 */
function yuncheng_append_partner_nav_item( $items, $args ) {
	if ( empty( $args->theme_location ) || 'primary' !== $args->theme_location || ! yc_is_overseas_site() ) {
		return $items;
	}
	if ( false !== strpos( $items, 'menu-partner' ) ) {
		return $items;
	}
	$items .= '<li class="menu-divider" aria-hidden="true"><span></span></li>';
	$items .= '<li class="menu-partner"><a href="' . esc_url( yuncheng_partner_page_url() ) . '">China Sourcing Partner</a></li>';
	return $items;
}
add_filter( 'wp_nav_menu_items', 'yuncheng_append_partner_nav_item', 10, 2 );

/**
 * 摘要长度与省略符
 */
function yuncheng_excerpt_length( $length ) {
	return 60;
}
add_filter( 'excerpt_length', 'yuncheng_excerpt_length' );

function yuncheng_excerpt_more( $more ) {
	return '…';
}
add_filter( 'excerpt_more', 'yuncheng_excerpt_more' );

/**
 * 首页 body class，便于样式区分
 */
function yuncheng_body_classes( $classes ) {
	if ( is_front_page() ) {
		$classes[] = 'yuncheng-front';
	}
	return $classes;
}
add_filter( 'body_class', 'yuncheng_body_classes' );

/**
 * 记录前台页面访问量（总计 + 每日），供管理员在页脚查看。
 * 跳过后台、AJAX、cron、REST 与常见爬虫，避免污染统计。
 */
function yuncheng_track_visit() {
	if ( is_admin() || wp_doing_ajax() || wp_doing_cron() || wp_is_json_request() || is_user_logged_in() ) {
		return;
	}

	$ua = isset( $_SERVER['HTTP_USER_AGENT'] ) ? (string) $_SERVER['HTTP_USER_AGENT'] : '';
	if ( preg_match( '/(bot|crawl|spider|slurp|bingbot|googlebot|baiduspider|sogou|bytespider)/i', $ua ) ) {
		return;
	}

	$total = (int) get_option( 'yuncheng_visit_total', 0 );
	update_option( 'yuncheng_visit_total', $total + 1, false );

	$day = wp_date( 'Y-m-d' );
	$key = 'yuncheng_visit_' . $day;
	$daily = (int) get_option( $key, 0 );
	update_option( $key, $daily + 1, false );
}
add_action( 'wp', 'yuncheng_track_visit' );

/**
 * 输出访问量统计（仅管理员可见）
 */
function yuncheng_render_visit_stats() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$total = (int) get_option( 'yuncheng_visit_total', 0 );
	$today = (int) get_option( 'yuncheng_visit_' . wp_date( 'Y-m-d' ), 0 );

	echo '<p class="visit-stats">' . esc_html( yc_t( '今日访问' ) ) . ' <strong>' . esc_html( number_format_i18n( $today ) ) . '</strong> · ' . esc_html( yc_t( '累计访问' ) ) . ' <strong>' . esc_html( number_format_i18n( $total ) ) . '</strong></p>';
}
