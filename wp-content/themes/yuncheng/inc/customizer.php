<?php
/**
 * 主题自定义项：联系方式与首页文案
 *
 * @package Yuncheng
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 读取主题配置项
 */
function yuncheng_get_option( $key, $default = '' ) {
	if ( function_exists( 'yc_is_en' ) && yc_is_en() ) {
		$en = get_theme_mod( $key . '_en', '' );
		if ( is_string( $en ) && '' !== $en ) {
			return $en;
		}
		if ( '' !== $default ) {
			return yc_t( $default );
		}
	}
	return get_theme_mod( $key, $default );
}

/**
 * 注册自定义项
 */
function yuncheng_customize_register( $wp_customize ) {

	/* ---------- 联系方式 ---------- */
	$wp_customize->add_section( 'yuncheng_contact', array(
		'title'    => __( '联系方式', 'yuncheng' ),
		'priority' => 30,
	) );

	$contact_fields = array(
		'contact_email'   => array( '邮箱', 'contact@yunchengsoft.cn', 'email' ),
		'contact_phone'   => array( '电话', '', 'text' ),
		'contact_wechat'  => array( '微信号（可选）', '', 'text' ),
		'contact_address' => array( '地址', '', 'text' ),
		'icp'             => array( 'ICP 备案号', '', 'text' ),
	);

	foreach ( $contact_fields as $id => $field ) {
		$wp_customize->add_setting( $id, array(
			'default'           => $field[1],
			'sanitize_callback' => ( 'email' === $field[2] ) ? 'sanitize_email' : 'sanitize_text_field',
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( $id, array(
			'label'   => $field[0],
			'section' => 'yuncheng_contact',
			'type'    => $field[2],
		) );
	}

	/* 微信二维码：默认使用主题内置图片，可在后台替换 */
	$wp_customize->add_setting( 'contact_wechat_qr', array(
		'default'           => YUNCHENG_URI . '/assets/images/wechat-creator.png',
		'sanitize_callback' => 'esc_url_raw',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( new WP_Customize_Image_Control(
		$wp_customize,
		'contact_wechat_qr',
		array(
			'label'    => __( '微信二维码', 'yuncheng' ),
			'section'  => 'yuncheng_contact',
			'settings' => 'contact_wechat_qr',
		)
	) );

	/* ---------- SEO 关键词 ---------- */
	$wp_customize->add_section( 'yuncheng_seo', array(
		'title'    => __( 'SEO 设置', 'yuncheng' ),
		'priority' => 31,
	) );
	$wp_customize->add_setting( 'seo_keywords', array(
		'default'           => '允澄,经济数据分析,工业物联网,信息采集软件,数据分析,小程序,Streamlit,ModelScope',
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'seo_keywords', array(
		'label'       => __( '关键词（逗号分隔）', 'yuncheng' ),
		'description' => __( '供部分搜索引擎与 AI 抓取参考，主要排名仍取决于标题与正文内容。', 'yuncheng' ),
		'section'     => 'yuncheng_seo',
		'type'        => 'text',
	) );

	/* ---------- 首页文案 ---------- */
	$wp_customize->add_section( 'yuncheng_home', array(
		'title'    => __( '首页文案', 'yuncheng' ),
		'priority' => 32,
	) );

	$home_fields = array(
		'hero_title'     => array( '首屏标题', '用数据看清趋势，用软件连接现场', 'text' ),
		'hero_subtitle'  => array( '首屏描述', '允澄专注经济数据分析、工业物联网与信息采集软件，让数据成为可执行的决策依据。', 'textarea' ),
		'footer_tagline' => array( '页脚标语', '数据驱动 · 连接现场 · 持续交付', 'text' ),
	);

	foreach ( $home_fields as $id => $field ) {
		$wp_customize->add_setting( $id, array(
			'default'           => $field[1],
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( $id, array(
			'label'   => $field[0],
			'section' => 'yuncheng_home',
			'type'    => $field[2],
		) );
	}

	/* 企业 Logo：默认使用主题内置 Logo，可留空改回文字品牌 */
	$wp_customize->add_setting( 'brand_logo', array(
		'default'           => YUNCHENG_URI . '/assets/images/logo.png',
		'sanitize_callback' => 'esc_url_raw',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( new WP_Customize_Image_Control(
		$wp_customize,
		'brand_logo',
		array(
			'label'    => __( '企业 Logo', 'yuncheng' ),
			'section'  => 'yuncheng_home',
			'settings' => 'brand_logo',
		)
	) );
}
add_action( 'customize_register', 'yuncheng_customize_register' );
