<?php
/**
 * 多语言后台录入：文章/页面英文内容、分类标签英文名称、菜单英文标题、英文版主题配置项
 *
 * @package Yuncheng
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- 文章 / 页面英文内容 ---------- */

function yc_add_en_content_metabox() {
	$types = get_post_types_by_support( 'editor' );
	foreach ( $types as $type ) {
		add_meta_box(
			'yc_en_content',
			'英文内容（English Content）',
			'yc_render_en_content_metabox',
			$type,
			'normal',
			'default'
		);
	}
}
add_action( 'add_meta_boxes', 'yc_add_en_content_metabox' );

function yc_render_en_content_metabox( $post ) {
	wp_nonce_field( 'yc_save_en_content', 'yc_en_content_nonce' );
	$title   = get_post_meta( $post->ID, '_yc_title_en', true );
	$excerpt = get_post_meta( $post->ID, '_yc_excerpt_en', true );
	$content = get_post_meta( $post->ID, '_yc_content_en', true );
	?>
	<p class="description">切换到英文版时优先显示这里的内容；留空则回退中文内容。切换语言请点右上角「EN / 中文」按钮。</p>
	<p>
		<label for="yc_title_en"><strong>英文标题（Title）</strong></label><br>
		<input type="text" id="yc_title_en" name="yc_title_en" value="<?php echo esc_attr( $title ); ?>" class="widefat" placeholder="English title">
	</p>
	<p>
		<label for="yc_excerpt_en"><strong>英文摘要（Excerpt）</strong></label><br>
		<textarea id="yc_excerpt_en" name="yc_excerpt_en" rows="3" class="widefat" placeholder="English excerpt"><?php echo esc_textarea( $excerpt ); ?></textarea>
	</p>
	<p><label for="yc_content_en"><strong>英文正文（Content）</strong></label></p>
	<?php
	wp_editor(
		$content,
		'yc_content_en',
		array(
			'textarea_name' => 'yc_content_en',
			'textarea_rows' => 12,
			'media_buttons' => false,
		)
	);
}

function yc_save_en_content( $post_id ) {
	if ( ! isset( $_POST['yc_en_content_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['yc_en_content_nonce'] ) ), 'yc_save_en_content' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields = array(
		'yc_title_en'   => '_yc_title_en',
		'yc_excerpt_en' => '_yc_excerpt_en',
		'yc_content_en' => '_yc_content_en',
	);
	foreach ( $fields as $input => $meta_key ) {
		if ( ! isset( $_POST[ $input ] ) ) {
			continue;
		}
		$raw = wp_unslash( $_POST[ $input ] );
		$val = ( '_yc_content_en' === $meta_key ) ? wp_kses_post( $raw ) : sanitize_text_field( $raw );
		update_post_meta( $post_id, $meta_key, $val );
	}
}
add_action( 'save_post', 'yc_save_en_content' );

/* ---------- 分类 / 标签英文名称与描述 ---------- */

function yc_en_term_fields( $taxonomy ) {
	?>
	<div class="form-field">
		<label for="yc_name_en">英文名称（English Name）</label>
		<input type="text" name="yc_name_en" id="yc_name_en" value="" placeholder="English name">
		<p class="description">切换到英文版时显示；留空则回退中文名称。</p>
	</div>
	<div class="form-field">
		<label for="yc_description_en">英文描述（English Description）</label>
		<textarea name="yc_description_en" id="yc_description_en" rows="3" placeholder="English description"></textarea>
	</div>
	<?php
}
add_action( 'category_add_form_fields', 'yc_en_term_fields' );
add_action( 'post_tag_add_form_fields', 'yc_en_term_fields' );

function yc_en_term_edit_fields( $term, $taxonomy ) {
	$name = get_term_meta( $term->term_id, '_yc_name_en', true );
	$desc = get_term_meta( $term->term_id, '_yc_description_en', true );
	?>
	<tr class="form-field">
		<th scope="row"><label for="yc_name_en">英文名称（English Name）</label></th>
		<td>
			<input type="text" name="yc_name_en" id="yc_name_en" value="<?php echo esc_attr( $name ); ?>" class="regular-text" placeholder="English name">
			<p class="description">切换到英文版时显示；留空则回退中文名称。</p>
		</td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="yc_description_en">英文描述（English Description）</label></th>
		<td><textarea name="yc_description_en" id="yc_description_en" rows="3" class="regular-text" placeholder="English description"><?php echo esc_textarea( $desc ); ?></textarea></td>
	</tr>
	<?php
}
add_action( 'category_edit_form_fields', 'yc_en_term_edit_fields', 10, 2 );
add_action( 'post_tag_edit_form_fields', 'yc_en_term_edit_fields', 10, 2 );

function yc_save_en_term( $term_id ) {
	if ( isset( $_POST['yc_name_en'] ) ) {
		update_term_meta( $term_id, '_yc_name_en', sanitize_text_field( wp_unslash( $_POST['yc_name_en'] ) ) );
	}
	if ( isset( $_POST['yc_description_en'] ) ) {
		update_term_meta( $term_id, '_yc_description_en', sanitize_textarea_field( wp_unslash( $_POST['yc_description_en'] ) ) );
	}
}
add_action( 'created_category', 'yc_save_en_term' );
add_action( 'edited_category', 'yc_save_en_term' );
add_action( 'created_post_tag', 'yc_save_en_term' );
add_action( 'edited_post_tag', 'yc_save_en_term' );

/* ---------- 菜单项英文标题 ---------- */

function yc_en_menu_item_fields( $item_id, $item ) {
	$en = get_post_meta( $item_id, '_yc_title_en', true );
	?>
	<p class="description description-wide">
		<label for="yc_menu_title_en-<?php echo esc_attr( $item_id ); ?>">英文标题（English Label）<br>
			<input type="text" id="yc_menu_title_en-<?php echo esc_attr( $item_id ); ?>" class="widefat" name="yc_menu_title_en[<?php echo esc_attr( $item_id ); ?>]" value="<?php echo esc_attr( $en ); ?>" placeholder="留空则用字典自动翻译">
		</label>
	</p>
	<?php
}
add_action( 'wp_nav_menu_item_custom_fields', 'yc_en_menu_item_fields', 10, 2 );

function yc_save_en_menu_item( $menu_item_db_id ) {
	if ( ! isset( $_POST['yc_menu_title_en'][ $menu_item_db_id ] ) ) {
		return;
	}
	$val = sanitize_text_field( wp_unslash( $_POST['yc_menu_title_en'][ $menu_item_db_id ] ) );
	update_post_meta( $menu_item_db_id, '_yc_title_en', $val );
}
add_action( 'update_nav_menu_item', 'yc_save_en_menu_item' );

/* ---------- 自定义器：英文版内容 ---------- */

function yc_en_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'yuncheng_en', array(
		'title'    => __( '英文版内容', 'yuncheng' ),
		'priority' => 33,
	) );

	$en_fields = array(
		'site_name_en'      => array( '英文站点标题', 'text', '' ),
		'site_desc_en'      => array( '英文站点副标题', 'textarea', '' ),
		'hero_title_en'     => array( '英文首屏标题', 'text', 'See trends through data, connect the field with software' ),
		'hero_subtitle_en'  => array( '英文首屏描述', 'textarea', 'Yuncheng focuses on economic data analysis, industrial IoT and data acquisition software, turning data into actionable decisions.' ),
		'footer_tagline_en' => array( '英文页脚标语', 'text', 'Data-driven · Field-connected · Continuous delivery' ),
		'seo_keywords_en'   => array( '英文 SEO 关键词', 'text', 'Yuncheng,economic data analysis,industrial IoT,data acquisition software,data analytics,mini programs,Streamlit,ModelScope' ),
		'contact_wechat_en' => array( '英文微信号显示', 'text', '' ),
		'contact_address_en' => array( '英文地址', 'text', '' ),
	);

	foreach ( $en_fields as $id => $field ) {
		$wp_customize->add_setting( $id, array(
			'default'           => $field[2],
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( $id, array(
			'label'   => $field[0],
			'section' => 'yuncheng_en',
			'type'    => $field[1],
		) );
	}
}
add_action( 'customize_register', 'yc_en_customize_register', 20 );
