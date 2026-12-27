<?php
/**
 * 首页模板
 *
 * @package Yuncheng
 */

get_header();

get_template_part( 'template-parts/home/hero' );
get_template_part( 'template-parts/home/theme-economic' );
get_template_part( 'template-parts/home/theme-iot' );
get_template_part( 'template-parts/home/theme-network' );
get_template_part( 'template-parts/home/china-sourcing-partner' );
get_template_part( 'template-parts/home/contact' );

get_footer();
