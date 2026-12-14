<?php
/**
 * 首页模板
 *
 * @package Yuncheng
 */

get_header();

get_template_part( 'template-parts/home/hero' );
get_template_part( 'template-parts/home/services' );
get_template_part( 'template-parts/home/miniapps' );
get_template_part( 'template-parts/home/videos' );
get_template_part( 'template-parts/home/articles' );
get_template_part( 'template-parts/home/links' );
get_template_part( 'template-parts/home/contact' );

get_footer();
