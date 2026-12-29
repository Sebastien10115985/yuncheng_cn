<?php
/**
 * 多语言核心：语言判定、切换链接、文案字典与内容过滤
 *
 * 切换方式：右上角按钮带 ?lang=en / ?lang=zh，同时写入 Cookie 持久化，
 * 因此切换后继续浏览站内其它页面会保持所选语言，无需在每个链接上带参数。
 * 全站内容（文章、页面、分类、标签、菜单、主题配置项）均可录入英文，
 * 未录入时自动回退中文，保证不会出现空白。
 *
 * @package Yuncheng
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 当前语言：zh 或 en
 */
function yc_lang() {
	if ( isset( $_GET['lang'] ) ) {
		$lang = sanitize_key( wp_unslash( $_GET['lang'] ) );
		if ( in_array( $lang, array( 'zh', 'en' ), true ) ) {
			return $lang;
		}
	}
	if ( isset( $_COOKIE['yc_lang'] ) ) {
		$lang = sanitize_key( wp_unslash( $_COOKIE['yc_lang'] ) );
		if ( in_array( $lang, array( 'zh', 'en' ), true ) ) {
			return $lang;
		}
	}
	return 'zh';
}

/**
 * 是否英文态
 */
function yc_is_en() {
	return 'en' === yc_lang();
}

/**
 * 是否为海外站点。
 * 主题代码由国内/海外共用，新增的「China Sourcing Partner」板块仅面向海外站展示。
 */
function yc_is_overseas_site() {
	$host = isset( $_SERVER['HTTP_HOST'] ) ? strtolower( wp_unslash( $_SERVER['HTTP_HOST'] ) ) : '';
	$host = preg_replace( '/:\d+$/', '', $host );
	$hosts = array( 'oversea.yunchengsoft.cn', 'dental-sourcing.yunchengsoft.cn' );
	if ( in_array( $host, $hosts, true ) ) {
		return true;
	}
	$home_host = strtolower( (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
	return in_array( $home_host, $hosts, true );
}

/**
 * 当前请求是否来自合作顾问子域名 dental-sourcing.yunchengsoft.cn
 */
function yc_is_partner_subdomain() {
	$host = isset( $_SERVER['HTTP_HOST'] ) ? strtolower( wp_unslash( $_SERVER['HTTP_HOST'] ) ) : '';
	$host = preg_replace( '/:\d+$/', '', $host );
	return 'dental-sourcing.yunchengsoft.cn' === $host;
}

/**
 * 检测到 ?lang= 时写入 Cookie 并立即生效（需在输出前执行）
 */
function yc_maybe_set_lang_cookie() {
	if ( ! isset( $_GET['lang'] ) ) {
		return;
	}
	$lang = sanitize_key( wp_unslash( $_GET['lang'] ) );
	if ( ! in_array( $lang, array( 'zh', 'en' ), true ) ) {
		return;
	}
	setcookie(
		'yc_lang',
		$lang,
		time() + YEAR_IN_SECONDS,
		COOKIEPATH ? COOKIEPATH : '/',
		COOKIE_DOMAIN,
		is_ssl(),
		false
	);
	$_COOKIE['yc_lang'] = $lang;
}
add_action( 'after_setup_theme', 'yc_maybe_set_lang_cookie', 0 );

/**
 * 生成一键切换语言后的当前页链接（保留路径与其它查询参数）
 */
function yc_lang_switch_url( $lang ) {
	$request = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_unslash( $_SERVER['REQUEST_URI'] ) : '/';
	$path    = (string) wp_parse_url( $request, PHP_URL_PATH );
	$query   = array();
	$raw     = (string) wp_parse_url( $request, PHP_URL_QUERY );
	if ( $raw ) {
		parse_str( $raw, $query );
	}
	$query['lang'] = $lang;

	/* 合作顾问子域名上切换语言时保留当前子域名，避免跳回主站 */
	$base = yc_is_partner_subdomain() ? 'https://dental-sourcing.yunchengsoft.cn' : home_url();
	return $base . $path . '?' . build_query( $query );
}

/**
 * html lang 属性随语言切换
 */
function yc_language_attributes( $output ) {
	return yc_is_en() ? 'lang="en-US"' : 'lang="zh-CN"';
}
add_filter( 'language_attributes', 'yc_language_attributes' );

/**
 * body class 便于按语言微调样式
 */
function yc_body_lang_class( $classes ) {
	$classes[] = 'yc-lang-' . yc_lang();
	$classes[] = yc_is_overseas_site() ? 'yc-overseas' : 'yc-domestic';
	return $classes;
}
add_filter( 'body_class', 'yc_body_lang_class' );

/**
 * 中文原文 => 英文译文 字典
 */
function yc_en_strings() {
	return array(
		/* 通用 / 头部 / 页脚 */
		'跳转到主要内容'                               => 'Skip to main content',
		'查看允澄标志大图'                             => 'View the Yuncheng logo',
		'允澄首页'                                     => 'Yuncheng Home',
		'允澄'                                         => 'Yuncheng',
		'主导航'                                       => 'Main navigation',
		'联系我们'                                     => 'Contact Us',
		'展开菜单'                                     => 'Open menu',
		'收起菜单'                                     => 'Close menu',
		'允澄标志大图'                                 => 'Yuncheng logo',
		'关闭'                                         => 'Close',
		'允澄 · YUNCHENG'                              => 'Yuncheng · YUNCHENG',
		'进入首页'                                     => 'Go to Home',
		'数据驱动 · 连接现场 · 持续交付'               => 'Data-driven · Field-connected · Continuous delivery',
		'快速导航'                                     => 'Quick Links',
		'联系方式'                                     => 'Contact',
		'微信：'                                       => 'WeChat: ',
		'允澄. 保留所有权利。'                         => 'Yuncheng. All rights reserved.',
		'今日访问'                                     => 'Today',
		'累计访问'                                     => 'Total',

		/* 首屏 */
		'用数据看清趋势，用软件连接现场'               => 'See trends through data, connect the field with software',
		'允澄 · YUNCHENG　/　数据与分析软件服务'       => 'Yuncheng · YUNCHENG　/　Data & Analytics Software Services',
		'核心关键词'                                   => 'Core keywords',
		'经济数据分析'                                 => 'Economic Data Analysis',
		'工业物联网'                                   => 'Industrial IoT',
		'网络技术'                                     => 'Network Technology',
		'信息采集软件'                                 => 'Data Acquisition Software',
		'查看服务'                                     => 'Explore Services',

		/* 三大主题板块 */
		'01 / 核心服务'                                => '01 / Core Service',
		'02 / 核心服务'                                => '02 / Core Service',
		'03 / 核心服务'                                => '03 / Core Service',
		'把宏观与行业数据整理成可跟踪的指标体系，输出清晰、可复核的分析结论，让数据真正服务于判断。' => 'We turn macro and industry data into trackable indicator systems and clear, verifiable conclusions, so data genuinely supports better judgment.',
		'宏观指标监测'                                 => 'Macro Indicator Monitoring',
		'行业景气研判'                                 => 'Industry Prosperity Assessment',
		'流动性与周期分析'                             => 'Liquidity & Cycle Analysis',
		'可视化报告与看板'                             => 'Visual Reports & Dashboards',
		'了解详情 &rarr;'                              => 'Learn More &rarr;',
		'演示与资源'                                   => 'Demos & Resources',
		'连接现场设备与传感器，完成数据采集、状态监测和异常预警的闭环，让现场状态看得见、管得住。' => 'Connect field devices and sensors to close the loop on data collection, condition monitoring and anomaly alerts, making field status visible and controllable.',
		'设备接入与联网'                               => 'Device Onboarding & Connectivity',
		'现场数据采集'                                 => 'Field Data Collection',
		'实时监控与告警'                               => 'Real-time Monitoring & Alerts',
		'巡检与工单流转'                               => 'Inspections & Work-order Workflow',
		'微模块实时监控演示'                           => 'Micro-module Real-time Monitoring Demo',
		'在线演示'                                     => 'Live Demo',
		'工业物联网在线演示：设备监控看板'             => 'Industrial IoT Live Demo: Equipment Monitoring Dashboard',
		'允澄部署的工业物联网实时数据看板，可在线查看设备接入、状态监测与分析。' => 'A live Industrial IoT data dashboard deployed by Yuncheng, with online access to device onboarding, status monitoring and analytics.',
		'围绕虚拟化、网络与边缘计算，提供支撑数据采集与系统集成的基础能力，让上层应用稳定、可靠地运行。' => 'Built on virtualization, networking and edge computing, we provide the foundation for data collection and system integration so upper-layer applications run stably and reliably.',
		'虚拟化与边缘部署'                             => 'Virtualization & Edge Deployment',
		'网络与设备互联'                               => 'Networking & Device Interconnection',
		'系统集成与接口'                               => 'System Integration & APIs',
		'运维与监控'                                   => 'Operations & Monitoring',
		'数据中心微模块程序化三维实时监控演示'         => 'Programmatic 3D Real-time Monitoring Demo of a Data Center Micro-module',

		/* 资源卡片 / 视频 / 文章列表 */
		'作品在线演示：行业景气与流动性分析'           => 'Live Demo: Industry Prosperity & Liquidity Analysis',
		'允澄完成的可交互作品，支持查看重点指标与趋势，国内/国外双入口。' => 'An interactive project by Yuncheng for exploring key indicators and trends, with both domestic and international access.',
		'打开演示'                                     => 'Open Demo',
		'允澄作品'                                     => 'Yuncheng Project',
		'作品在线演示：资源优选展示'                   => 'Live Demo: Resource Showcase',
		'允澄部署的资源优选展示服务，可在线查看。'     => 'A resource showcase service deployed by Yuncheng, available online.',
		'打开展示'                                     => 'Open Showcase',
		'视频介绍：行业景气度与流动性分析设计原理'     => 'Video: Design Principles of Industry Prosperity & Liquidity Analysis',
		'从数据口径到解读方法，演示一套可复用的分析流程。' => 'From data definitions to interpretation, this video demonstrates a reusable analysis workflow.',
		'观看视频'                                     => 'Watch Video',
		'最新文章'                                     => 'Latest Articles',
		'查看全部 &rarr;'                              => 'View All &rarr;',
		'文章正在整理中，敬请期待。'                   => 'Articles are being organized. Stay tuned.',
		'阅读全文 &rarr;'                              => 'Read More &rarr;',
		'编辑此页'                                     => 'Edit Page',
		'视频播放'                                     => 'Video Player',
		'首页'                                         => 'Home',
		'联系'                                         => 'Contact',

		/* 联系方式 */
		'联系我们 / GET IN TOUCH'                      => 'Contact Us / GET IN TOUCH',
		'聊聊你的数据与软件需求'                       => 'Let us talk about your data and software needs',
		'无论是经济数据分析、工业物联网改造，还是信息采集软件定制，欢迎通过以下方式联系。' => 'Whether it is economic data analysis, industrial IoT modernization, or custom data acquisition software, feel free to reach out through the channels below.',
		'邮箱'                                         => 'Email',
		'电话'                                         => 'Phone',
		'微信'                                         => 'WeChat',
		'扫码添加'                                     => 'Scan to Add',
		'地址'                                         => 'Address',
		'微信扫码联系'                                 => 'Connect via WeChat',
		'扫码添加创建者微信'                           => 'Scan to add the founder on WeChat',
		'查看微信二维码大图'                           => 'View WeChat QR Code',
		'允澄创建者微信二维码'                         => 'Yuncheng Founder WeChat QR Code',
		'长按识别，或点击查看大图'                     => 'Long-press to scan, or click to enlarge',
		'邮件联系'                                     => 'Contact by Email',
		'最快响应方式'                                 => 'Fastest Response',
		'发送邮件'                                     => 'Send Email',
		'工作日 24 小时内回复'                         => 'Reply within 24 hours on business days',

		/* 首页文章列表 */
		'文章与洞察 / INSIGHTS'                        => 'Articles & Insights / INSIGHTS',
		'最近写了什么'                                 => 'What We Have Written',
		'关于经济数据分析、工业物联网与信息采集软件的实践和思考。' => 'Practices and reflections on economic data analysis, industrial IoT and data acquisition software.',
		'还没有发布文章。在 WordPress 后台「文章 &rarr; 写文章」发布后，首页会自动展示最新 3 篇。' => 'No articles yet. Once you publish under "Posts &rarr; Add New" in the WordPress Admin, the homepage will automatically show the latest 3.',

		/* 小程序与演示（备用板块） */
		'行业景气与流动性分析'                         => 'Industry Prosperity & Liquidity Analysis',
		'产品演示'                                     => 'Product Demo',
		'中国行业景气度与流动性分析看板，可在线交互查看指标与趋势。' => 'An interactive dashboard of China industry prosperity and liquidity for exploring indicators and trends online.',
		'国内访问（推荐）'                             => 'Domestic Access (Recommended)',
		'国外备用'                                     => 'International Backup',
		'设备巡检助手'                                 => 'Equipment Inspection Assistant',
		'现场巡检记录、异常上报与工单流转，数据自动汇总。' => 'Field inspection logs, anomaly reporting and work-order workflows with automatic data aggregation.',
		'信息上报工具'                                 => 'Data Reporting Tool',
		'信息采集'                                     => 'Data Acquisition',
		'标准化表单采集，支持离线填报与批量导入。'     => 'Standardized form collection with offline entry and bulk import.',
		'指标看板'                                     => 'Indicator Dashboard',
		'可视化'                                       => 'Visualization',
		'把分析结论做成可分享的移动端看板，随时掌握变化。' => 'Turn analysis conclusions into shareable mobile dashboards to track changes anytime.',
		'产品演示 / DEMOS'                             => 'Product Demos / DEMOS',
		'随手可用的小程序与演示'                       => 'Ready-to-use Mini Programs & Demos',
		'在线演示可直接打开，微信小程序扫码即可体验。' => 'Open online demos directly, or scan the QR code to try the WeChat mini programs.',
		'国外站点访问较慢，建议优先使用国内地址'       => 'The international site can be slow; please prefer the domestic link',
		'小程序二维码占位'                             => 'mini program QR placeholder',
		'微信扫码体验'                                 => 'Scan with WeChat to try',
		'在 <code>miniapps.php</code> 中维护演示地址与小程序码；有 <code>links</code> 的卡片显示在线入口，其余显示扫码入口。' => 'Maintain demo URLs and QR codes in <code>miniapps.php</code>; cards with <code>links</code> show online entry, others show QR entry.',

		/* 视频中心（备用板块） */
		'产品演示：行业景气与流动性分析'               => 'Product Demo: Industry Prosperity & Liquidity Analysis',
		'通过微信公众号文章查看演示视频，了解看板的指标与方法。' => 'Watch the demo video via our WeChat official account article to learn the dashboard indicators and methods.',
		'外链'                                         => 'External Link',
		'工业物联网：设备数据接入现场演示'             => 'Industrial IoT: Live Demo of Device Data Onboarding',
		'展示从传感器采集到平台告警的完整链路。'       => 'Demonstrates the full chain from sensor collection to platform alerts.',
		'视频中心 / VIDEOS'                            => 'Video Center / VIDEOS',
		'用视频讲清楚怎么做'                           => 'See How It Works, on Video',
		'录制的讲解与演示视频集中在这里，点击卡片即可观看。' => 'Recorded walkthroughs and demos are collected here; click a card to watch.',
		'观看：'                                       => 'Watch: ',
		'在 <code>videos.php</code> 维护视频：直链/可嵌入页会弹窗播放；外链文章设 <code>type</code> 为 <code>link</code>，点击后新标签打开。' => 'Maintain videos in <code>videos.php</code>: direct/embeddable links play in a modal; set <code>type</code> to <code>link</code> for external articles to open in a new tab.',
		'关闭视频'                                     => 'Close Video',

		/* 核心服务（备用板块） */
		'把宏观与行业数据整理成可跟踪的指标体系，输出清晰、可复核的分析结论。' => 'We organize macro and industry data into trackable indicator systems and deliver clear, verifiable conclusions.',
		'指标监测'                                     => 'Indicator Monitoring',
		'周期与景气研判'                               => 'Cycle & Prosperity Assessment',
		'可视化报告'                                   => 'Visual Reports',
		'连接现场设备与传感器，完成数据采集、状态监测和异常预警的闭环。' => 'Connect field devices and sensors to close the loop on data collection, condition monitoring and anomaly alerts.',
		'设备接入'                                     => 'Device Onboarding',
		'实时监控'                                     => 'Real-time Monitoring',
		'异常预警'                                     => 'Anomaly Alerts',
		'面向多源异构信息，提供采集、清洗、入库与流程化上报的软件工具。' => 'Software tools for collecting, cleaning, storing and workflow-based reporting of multi-source heterogeneous information.',
		'表单与采集'                                   => 'Forms & Collection',
		'数据治理'                                     => 'Data Governance',
		'接口对接'                                     => 'API Integration',
		'核心服务 / WHAT WE DO'                        => 'Core Services / WHAT WE DO',
		'把复杂数据，变成清晰决策'                     => 'Turn Complex Data into Clear Decisions',
		'围绕经济数据分析、工业物联网与信息采集软件，提供从采集、治理到可视化交付的一体化能力。' => 'Focusing on economic data analysis, industrial IoT and data acquisition software, we provide end-to-end capabilities from collection and governance to visual delivery.',

		/* 内页与列表模板 */
		'服务项目 / SERVICE'                           => 'Services / SERVICE',
		'本页面的详细介绍正在整理中。你可以登录 WordPress 后台，在「页面」中编辑本页内容，随时补充服务能力、案例与演示入口。' => 'Detailed information for this page is being prepared. Log in to the WordPress Admin and edit this page under "Pages" to add capabilities, case studies and demo links.',
		'全部文章'                                     => 'All Articles',
		'其他服务'                                     => 'Other Services',
		'&larr; 返回首页'                              => '&larr; Back to Home',
		'返回首页'                                     => 'Back to Home',
		'切换到中文版'                                 => 'Switch to Chinese',
		'Switch to English'                            => 'Switch to English',
		'标签：'                                       => 'Tags: ',
		'文章导航'                                     => 'Post Navigation',
		'归档 / ARCHIVE'                               => 'Archive / ARCHIVE',
		'&larr; 上一页'                                => '&larr; Previous',
		'下一页 &rarr;'                                => 'Next &rarr;',
		'文章 / ARTICLES'                              => 'Articles / ARTICLES',
		'文章与洞察'                                   => 'Articles & Insights',
		'搜索 / SEARCH'                                => 'Search / SEARCH',
		'搜索：'                                       => 'Search: ',
		'找到'                                         => 'Found',
		'条结果'                                       => 'results',
		'页面未找到'                                   => 'Page Not Found',
		'你访问的页面可能已被移动或删除，试试搜索或返回首页。' => 'The page you requested may have been moved or deleted. Try searching or return to the homepage.',
		'没有找到内容'                                 => 'Nothing Found',
		'试试更换关键词，或返回首页看看。'             => 'Try different keywords or return to the homepage.',

		/* SEO / 结构化数据 */
		'允澄提供经济数据分析、工业物联网与信息采集软件服务，助力企业用数据驱动决策。' => 'Yuncheng provides economic data analysis, industrial IoT and data acquisition software services to help organizations make data-driven decisions.',
		'经济数据分析、工业物联网与信息采集软件服务。' => 'Economic data analysis, industrial IoT and data acquisition software services.',
		'允澄 - 经济数据分析 · 工业物联网 · 信息采集软件' => 'Yuncheng - Economic Data Analysis · Industrial IoT · Data Acquisition Software',
		'允澄,经济数据分析,工业物联网,信息采集软件,数据分析,小程序,Streamlit,ModelScope' => 'Yuncheng,economic data analysis,industrial IoT,data acquisition software,data analytics,mini programs,Streamlit,ModelScope',

		/* 海外站：China Sourcing Partner（牙科供应链协调） */
		'04 / 独立业务'                                => '04 / Independent Practice',
		'中国供应链合作顾问'                           => 'China Sourcing Partner',
		'服务介绍动画'                                 => 'Service Overview Video',
		'一分钟看懂中国牙科供应链协调'                 => 'China Dental Supply Chain Coordination in One Minute',
		'客户资料下载'                                 => 'Downloads for Clients',
		'病例受理与处方单模板'                         => 'Case Intake & Prescription (RX) Forms',
		'请选择对应语言版本下载填写；完成后可随合作意向一并发送。请勿填写可识别患者身份的信息（PHI）。' => 'Download the form in your preferred language and send it back with your partnership inquiry. Do not include any Protected Health Information (PHI).',
		'牙科病例受理与处方单（RX）模板'               => 'Dental Case Intake & Prescription (RX) Form',
		'中文版收单模板（RX-01，v1.0），供中文客户填写病例信息与处方需求。请勿填写可识别患者身份的信息（PHI），仅使用病例号。' => 'Chinese intake form (RX-01, v1.0) for submitting case details and prescription requirements. Do not include PHI—use the case number only.',
		'英文版收单模板（RX-01，v1.0），供海外牙科客户填写病例信息与处方需求。请勿填写可识别患者身份的信息（PHI），仅使用病例号。' => 'English intake form (RX-01, v1.0) for overseas dental clients to submit case details and prescription requirements. Do not include PHI—use the case number only.',
		'中文版'                                       => 'Chinese',
		'英文版 · English'                             => 'English',
		'点击下载'                                     => 'Download',
		'您的中国牙科供应链协调顾问'                   => 'Your China Dental Supply Chain Coordinator',
		'中国供应链协调 — 为海外牙科专业人士提供寻源、技术沟通、跟进与质检协调。' => 'China Supply Chain Coordination — sourcing, technical communication, follow-up and QC coordination for overseas dental professionals.',
		'我帮助美国与欧洲的牙科专业人士和技工所与经过筛选的中国制造伙伴沟通、协调病例，并执行结构化的出货前质量检查——让您减少追着工厂跑、处理本可避免的错误的时间。' => 'I help dental professionals and laboratories in the US and EU communicate with vetted Chinese manufacturing partners, coordinate cases, and run structured pre-shipment quality checks—so you spend less time chasing factories and resolving avoidable mistakes.',
		'我以服务费的名义提供寻源协调、技术沟通、项目跟进与质检支持。我不是牙科技工所、制造商、销售主体、进口商、临床服务提供方或法规审批机构。' => 'I provide sourcing coordination, technical communication, project follow-up and QC support for a service fee. I am not a dental laboratory, manufacturer, seller of record, importer, clinical provider, or regulatory approval body.',
		'寻源与工厂筛选'                               => 'Sourcing & Supplier Vetting',
		'技术沟通与病例协调'                           => 'Technical Communication & Case Coordination',
		'生产跟进与进度管理'                           => 'Project Follow-up & Production Tracking',
		'出货前质量检查协调'                           => 'Pre-shipment QC Coordination',
		'与我合作'                                     => 'Partner with us',
		'提交合作意向'                                 => 'Become a partner',
		'了解合作流程'                                 => 'How It Works',
		'商业合作意向表'                               => 'Partnership Inquiry',
		'面向牙科诊所、技工所与经销商'                 => 'For dental clinics, laboratories and distributors',
		'公司名称'                                     => 'Company Name',
		'国家 / 地区'                                  => 'Country / Region',
		'客户类型'                                     => 'Customer Type',
		'诊所'                                         => 'Clinic',
		'技工所 / 实验室'                              => 'Laboratory',
		'经销商'                                       => 'Distributor',
		'请选择客户类型'                               => 'Select customer type',
		'感兴趣的产品'                                 => 'Interested Products',
		'例如：氧化锆全瓷冠、贴面、种植体基台、活动义齿等' => 'E.g. zirconia crowns, veneers, implant abutments, removable dentures',
		'月订单量或预计病例量'                         => 'Monthly Order / Estimated Case Volume',
		'例如：每月 100–300 颗冠，或 20 例全口修复'    => 'E.g. 100–300 crowns/month, or 20 full-arch cases/month',
		'主要材料与修复类型'                           => 'Main Materials & Restoration Types',
		'例如：氧化锆、二硅酸锂、钛、PFM；冠、桥、嵌体、义齿' => 'E.g. zirconia, lithium disilicate, titanium, PFM; crowns, bridges, inlays, dentures',
		'现有合作工厂或痛点'                           => 'Existing Factory Partners or Pain Points',
		'例如：沟通时差与语言障碍、质量不稳定、交期延误、缺乏出货前检验' => 'E.g. language & time-zone gaps, inconsistent quality, delayed lead times, no pre-shipment inspection',
		'发送合作意向'                                 => 'Send Partnership Inquiry',
		'请填写必填项并重试。'                         => 'Please complete the required fields and try again.',
		'已收到您的合作意向，我们会尽快通过邮件与您联系。' => 'Thank you — your inquiry has been sent. We will reply by email shortly.',
		'提交失败，请稍后重试或直接发送邮件。'         => 'We could not send your inquiry. Please try again or email us directly.',
		'直接发送邮件'                                 => 'Send by email',
		'身份说明'                                     => 'Scope of Service',
		'隐私说明：您提交的信息仅用于评估合作与回复，不会用于其它用途。' => 'Privacy: your details are used only to evaluate partnership and reply to you.',
		'点击提交将打开您的默认邮件工具，内容已自动填好，收件人为' => 'Submitting opens your default email app with the details filled in, addressed to',
		'合作流程'                                     => 'How We Work',
		'服务范围、费用与权责'                         => 'Scope, Fees & Terms',
		'技术文章：设计、制造与材料'                   => 'Technical Articles: Design, Manufacturing & Materials',
		'需求梳理'                                     => 'Discovery',
		'了解您的产品范围、材料偏好、病例量与质量要求，明确合作边界。' => 'We review your product range, material preferences, case volume and quality requirements to define the scope of cooperation.',
		'工厂匹配'                                     => 'Supplier Matching',
		'结合需求筛选并推荐具备相应资质与产能的中国制造伙伴。' => 'We shortlist and recommend Chinese manufacturing partners with the right qualifications and capacity.',
		'技术沟通与跟进'                               => 'Technical Coordination & Follow-up',
		'协助规格确认、工艺沟通、打样与生产进度跟踪，减少信息失真。' => 'We help with specification review, technical communication, sample approval and production tracking to reduce miscommunication.',
		'出货前质检协调'                               => 'Pre-shipment QC Coordination',
		'按约定标准组织结构化出货前检查并反馈结果，降低到货争议。' => 'We coordinate structured pre-shipment checks against agreed standards and report findings before dispatch.',
		'中国牙科供应链协调与项目管理顾问'             => 'China Dental Supply Chain Coordination & Project Management',
	);
}

/**
 * 取译文（未收录时原样返回）
 */
function yc_t( $text ) {
	if ( ! yc_is_en() || ! is_string( $text ) || '' === $text ) {
		return $text;
	}
	$map = yc_en_strings();
	return isset( $map[ $text ] ) ? $map[ $text ] : $text;
}

/**
 * 输出已转义的译文
 */
function yc_e( $text ) {
	echo esc_html( yc_t( $text ) );
}

/**
 * 输出用于 HTML 属性的译文
 */
function yc_attr( $text ) {
	echo esc_attr( yc_t( $text ) );
}

/* ============================================================
 * 全站内容英文支持：文章 / 页面 / 分类 / 标签 / 菜单 / 配置项
 * ============================================================ */

/**
 * 读取主题配置项时，英文态优先取 *_en 设置，其次把中文默认值译为英文
 */
function yc_get_option( $key, $default = '' ) {
	return yuncheng_get_option( $key, $default );
}

/**
 * 站点标题 / 副标题英文态过滤（后台不受影响）
 */
function yc_filter_site_info( $value, $option ) {
	if ( is_admin() || ! yc_is_en() ) {
		return $value;
	}
	if ( 'blogname' === $option ) {
		$en = get_theme_mod( 'site_name_en', '' );
		return '' !== $en ? $en : 'Yuncheng';
	}
	if ( 'blogdescription' === $option ) {
		$en = get_theme_mod( 'site_desc_en', '' );
		return '' !== $en ? $en : yc_t( '允澄提供经济数据分析、工业物联网与信息采集软件服务，助力企业用数据驱动决策。' );
	}
	return $value;
}
add_filter( 'option_blogname', 'yc_filter_site_info', 10, 2 );
add_filter( 'option_blogdescription', 'yc_filter_site_info', 10, 2 );

/**
 * 标题：英文态优先使用 _yc_title_en
 */
function yc_en_the_title( $title, $post_id = 0 ) {
	if ( is_admin() || ! yc_is_en() || ! $post_id ) {
		return $title;
	}
	$en = get_post_meta( $post_id, '_yc_title_en', true );
	return ( is_string( $en ) && '' !== $en ) ? $en : $title;
}
add_filter( 'the_title', 'yc_en_the_title', 10, 2 );

/**
 * 正文：在核心格式化之前替换为英文正文（优先级 1）
 */
function yc_en_the_content( $content ) {
	if ( is_admin() || ! yc_is_en() ) {
		return $content;
	}
	$post_id = get_the_ID();
	if ( ! $post_id ) {
		return $content;
	}
	$en = get_post_meta( $post_id, '_yc_content_en', true );
	return ( is_string( $en ) && '' !== $en ) ? $en : $content;
}
add_filter( 'the_content', 'yc_en_the_content', 1 );

/**
 * 摘要：英文态优先使用 _yc_excerpt_en
 */
function yc_en_the_excerpt( $excerpt ) {
	if ( is_admin() || ! yc_is_en() ) {
		return $excerpt;
	}
	$post_id = get_the_ID();
	if ( ! $post_id ) {
		return $excerpt;
	}
	$en = get_post_meta( $post_id, '_yc_excerpt_en', true );
	return ( is_string( $en ) && '' !== $en ) ? $en : $excerpt;
}
add_filter( 'the_excerpt', 'yc_en_the_excerpt', 1 );
add_filter( 'get_the_excerpt', 'yc_en_the_excerpt', 1 );

/**
 * 分类 / 标签名称与描述：英文态优先使用 term meta
 */
function yc_en_get_term( $term, $taxonomy ) {
	if ( is_admin() || ! yc_is_en() || ! is_object( $term ) || empty( $term->term_id ) ) {
		return $term;
	}
	$en_name = get_term_meta( $term->term_id, '_yc_name_en', true );
	if ( is_string( $en_name ) && '' !== $en_name ) {
		$term->name = $en_name;
	}
	$en_desc = get_term_meta( $term->term_id, '_yc_description_en', true );
	if ( is_string( $en_desc ) && '' !== $en_desc ) {
		$term->description = $en_desc;
	}
	return $term;
}
add_filter( 'get_term', 'yc_en_get_term', 10, 2 );

/**
 * 导航菜单项：英文态优先使用 _yc_title_en，未录入时用字典自动翻译默认菜单
 */
function yc_en_nav_menu_item( $menu_item ) {
	if ( is_admin() || ! yc_is_en() || empty( $menu_item->ID ) ) {
		return $menu_item;
	}
	$en = get_post_meta( $menu_item->ID, '_yc_title_en', true );
	if ( is_string( $en ) && '' !== $en ) {
		$menu_item->title = $en;
	} elseif ( isset( $menu_item->title ) ) {
		$menu_item->title = yc_t( $menu_item->title );
	}
	return $menu_item;
}
add_filter( 'wp_setup_nav_menu_item', 'yc_en_nav_menu_item' );

/**
 * 归档标题前缀（WordPress 核心按站点 locale 输出，这里随语言同步）
 */
function yc_en_archive_title( $title ) {
	if ( is_admin() || ! yc_is_en() ) {
		return $title;
	}
	return str_replace(
		array( '分类：', '标签：', '分类档案：', '标签档案：', '类别：' ),
		array( 'Category: ', 'Tag: ', 'Category: ', 'Tag: ', 'Category: ' ),
		$title
	);
}
add_filter( 'get_the_archive_title', 'yc_en_archive_title', 20 );

/**
 * 搜索表单文案英文态替换（核心表单跟随站点 locale，这里同步英文）
 */
function yc_en_search_form( $form ) {
	if ( is_admin() || ! yc_is_en() ) {
		return $form;
	}
	return str_replace(
		array( '搜索：', '搜索 &hellip;', '搜索' ),
		array( 'Search: ', 'Search &hellip;', 'Search' ),
		$form
	);
}
add_filter( 'get_search_form', 'yc_en_search_form' );

/**
 * 传给前台 JS 的文案
 */
function yc_enqueue_js_i18n() {
	wp_localize_script(
		'yuncheng-main',
		'YC_I18N',
		array(
			'lang'       => yc_lang(),
			'menuOpen'   => yc_t( '展开菜单' ),
			'menuClose'  => yc_t( '收起菜单' ),
			'videoTitle' => yc_t( '视频播放' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'yc_enqueue_js_i18n', 20 );

/**
 * 输出 hreflang 备用语言链接
 */
function yc_hreflang_links() {
	$zh = yc_lang_switch_url( 'zh' );
	$en = yc_lang_switch_url( 'en' );
	echo '<link rel="alternate" hreflang="zh-CN" href="' . esc_url( $zh ) . '">' . "\n";
	echo '<link rel="alternate" hreflang="en" href="' . esc_url( $en ) . '">' . "\n";
	echo '<link rel="alternate" hreflang="x-default" href="' . esc_url( $zh ) . '">' . "\n";
}
add_action( 'wp_head', 'yc_hreflang_links', 4 );

require_once YUNCHENG_DIR . '/inc/i18n-admin.php';
