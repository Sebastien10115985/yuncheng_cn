<?php
/**
 * SEO 输出：meta / Open Graph / canonical / JSON-LD
 *
 * @package Yuncheng
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 统一获取页面描述，供 meta 与 OG 共用
 */
function yuncheng_get_meta_description() {
	$description = '';

	if ( is_front_page() ) {
		$description = get_bloginfo( 'description', 'display' );
		if ( ! $description ) {
			$description = yc_t( '允澄提供经济数据分析、工业物联网与信息采集软件服务，助力企业用数据驱动决策。' );
		}
	} elseif ( is_singular() ) {
		$object_id   = get_queried_object_id();
		$description = get_post_field( 'post_excerpt', $object_id );
		if ( ! $description ) {
			$description = wp_trim_words( wp_strip_all_tags( get_post_field( 'post_content', $object_id ) ), 80, '' );
		}
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$description = term_description();
	}

	$description = wp_strip_all_tags( (string) $description );
	$description = str_replace( '经济基本面分析', '经济数据分析', $description );
	$description = preg_replace( '/\s+/', ' ', $description );

	return trim( $description );
}

/**
 * meta description / keywords / robots
 */
function yuncheng_meta_tags() {
	$description = yuncheng_get_meta_description();

	if ( $description ) {
		echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	}

	$keywords = yuncheng_get_option( 'seo_keywords', '允澄,经济数据分析,工业物联网,信息采集软件,数据分析,小程序,Streamlit,ModelScope' );
	$keywords = str_replace( '经济基本面分析', '经济数据分析', $keywords );
	echo '<meta name="keywords" content="' . esc_attr( $keywords ) . '">' . "\n";
	echo '<meta name="robots" content="index,follow">' . "\n";
}
add_action( 'wp_head', 'yuncheng_meta_tags', 5 );

/**
 * canonical 链接
 */
function yuncheng_canonical_url() {
	$url = '';

	if ( is_front_page() ) {
		$url = home_url( '/' );
	} elseif ( is_singular() ) {
		$url = get_permalink();
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( $term && ! is_wp_error( $term ) ) {
			$url = get_term_link( $term );
		}
	} elseif ( is_post_type_archive() ) {
		$url = get_post_type_archive_link( get_post_type() );
	} elseif ( is_author() ) {
		$url = get_author_posts_url( get_the_author_meta( 'ID' ) );
	} elseif ( is_search() ) {
		$url = add_query_arg( 's', get_search_query(), home_url( '/' ) );
	}

	if ( is_wp_error( $url ) ) {
		$url = '';
	}

	if ( $url ) {
		echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'yuncheng_canonical_url', 6 );

/**
 * Open Graph / Twitter Card
 */
function yuncheng_open_graph() {
	$title       = wp_get_document_title();
	$description = yuncheng_get_meta_description();
	$url         = is_singular() ? get_permalink() : home_url( '/' );
	$locale      = yc_is_en() ? 'en_US' : get_locale();
	$type        = is_singular( 'post' ) ? 'article' : 'website';

	echo '<meta property="og:type" content="' . esc_attr( $type ) . '">' . "\n";
	echo '<meta property="og:locale" content="' . esc_attr( $locale ? $locale : 'zh_CN' ) . '">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	if ( $description ) {
		echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
	}
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";

	if ( is_singular() && has_post_thumbnail() ) {
		$image = get_the_post_thumbnail_url( get_queried_object_id(), 'full' );
		if ( $image ) {
			echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
		}
	}

	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";
	if ( $description ) {
		echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'yuncheng_open_graph', 7 );

/**
 * JSON-LD 结构化数据：WebSite / Organization / Article / BreadcrumbList
 */
function yuncheng_json_ld() {
	$schema = array(
		'@context' => 'https://schema.org',
		'@graph'   => array(),
	);

	$schema['@graph'][] = array(
		'@type'       => 'WebSite',
		'@id'         => home_url( '/#website' ),
		'url'         => home_url( '/' ),
		'name'        => get_bloginfo( 'name' ),
		'description' => yuncheng_get_meta_description(),
		'inLanguage'  => yc_is_en() ? 'en-US' : 'zh-CN',
		'publisher'   => array( '@id' => home_url( '/#organization' ) ),
	);

	$schema['@graph'][] = array(
		'@type'       => 'Organization',
		'@id'         => home_url( '/#organization' ),
		'name'        => yc_t( '允澄' ),
		'url'         => home_url( '/' ),
		'description' => yc_t( '经济数据分析、工业物联网与信息采集软件服务。' ),
		'email'       => yuncheng_get_option( 'contact_email', 'contact@yunchengsoft.cn' ),
	);

	if ( is_singular( 'post' ) ) {
		$article = array(
			'@type'            => 'Article',
			'headline'         => get_the_title(),
			'datePublished'    => get_the_date( 'c' ),
			'dateModified'     => get_the_modified_date( 'c' ),
			'mainEntityOfPage' => array(
				'@type' => 'WebPage',
				'@id'   => get_permalink(),
			),
			'author'           => array( '@type' => 'Organization', 'name' => yc_t( '允澄' ) ),
			'publisher'        => array( '@id' => home_url( '/#organization' ) ),
			'inLanguage'       => yc_is_en() ? 'en-US' : 'zh-CN',
		);
		if ( has_post_thumbnail() ) {
			$article['image'] = get_the_post_thumbnail_url( null, 'full' );
		}
		$schema['@graph'][] = $article;
	}

	if ( ! is_front_page() ) {
		$crumbs   = array(
			array(
				'@type'    => 'ListItem',
				'position' => 1,
					'name'     => yc_t( '首页' ),
					'item'     => home_url( '/' ),
			),
		);
		$position = 2;

		if ( is_singular() ) {
			$crumbs[] = array(
				'@type'    => 'ListItem',
				'position' => $position,
				'name'     => get_the_title(),
				'item'     => get_permalink(),
			);
		} elseif ( is_archive() ) {
			$crumbs[] = array(
				'@type'    => 'ListItem',
				'position' => $position,
				'name'     => wp_strip_all_tags( get_the_archive_title() ),
			);
		} elseif ( is_search() ) {
			$crumbs[] = array(
				'@type'    => 'ListItem',
				'position' => $position,
				'name'     => yc_t( '搜索：' ) . get_search_query(),
			);
		} elseif ( is_404() ) {
			$crumbs[] = array(
				'@type'    => 'ListItem',
				'position' => $position,
				'name'     => yc_t( '页面未找到' ),
			);
		}

		$schema['@graph'][] = array(
			'@type'           => 'BreadcrumbList',
			'@id'             => home_url( '/#breadcrumb' ),
			'itemListElement' => $crumbs,
		);
	}

	$json = wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
	if ( $json ) {
		$json = str_replace( array( '<', '>', '&' ), array( '\u003C', '\u003E', '\u0026' ), $json );
		echo '<script type="application/ld+json">' . $json . '</script>' . "\n";
	}
}
add_action( 'wp_head', 'yuncheng_json_ld', 8 );

/**
 * 兼容数据库中尚未迁移的旧站点副标题，避免页面标题出现旧称
 */
function yuncheng_filter_document_title( $title ) {
	return str_replace( '经济基本面分析', '经济数据分析', $title );
}
add_filter( 'wp_get_document_title', 'yuncheng_filter_document_title' );
