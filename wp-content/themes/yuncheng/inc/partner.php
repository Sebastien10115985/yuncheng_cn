<?php
/**
 * 海外站「China Sourcing Partner」合作意向表单与邮件投递
 *
 * @package Yuncheng
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 合作意向接收邮箱
 */
function yuncheng_partner_email() {
	$email = yuncheng_get_option( 'contact_email', '' );
	return is_email( $email ) ? $email : 'contact@yunchengsoft.cn';
}

/**
 * 输出合作意向表单（首页板块与详情页共用）
 */
function yuncheng_render_partner_form( $form_id = 'partner-inquiry' ) {
	$yc_sent   = isset( $_GET['partner_sent'] ) && '1' === sanitize_key( wp_unslash( $_GET['partner_sent'] ) );
	$yc_error  = isset( $_GET['partner_error'] ) ? sanitize_key( wp_unslash( $_GET['partner_error'] ) ) : '';
	$yc_path   = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ) : '/';
	$yc_return = home_url( $yc_path );
	?>
	<div class="partner-form-wrap" id="<?php echo esc_attr( $form_id ); ?>">
		<div class="partner-form-head">
			<h3><?php yc_e( '商业合作意向表' ); ?></h3>
			<p><?php yc_e( '面向牙科诊所、技工所与经销商' ); ?></p>
		</div>

		<?php if ( $yc_sent ) : ?>
			<div class="partner-notice partner-notice-ok" role="status">
				<?php yc_e( '已收到您的合作意向，我们会尽快通过邮件与您联系。' ); ?>
			</div>
		<?php elseif ( $yc_error ) : ?>
			<div class="partner-notice partner-notice-err" role="alert">
				<?php
				if ( 'required' === $yc_error ) {
					yc_e( '请填写必填项并重试。' );
				} else {
					yc_e( '提交失败，请稍后重试或直接发送邮件。' );
				}
				?>
				<a href="mailto:<?php echo esc_attr( yuncheng_partner_email() ); ?>"><?php yc_e( '直接发送邮件' ); ?></a>
			</div>
		<?php endif; ?>

		<form class="partner-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="yc_partner_inquiry">
			<input type="hidden" name="yc_partner_nonce" value="<?php echo esc_attr( wp_create_nonce( 'yc_partner_inquiry' ) ); ?>">
			<input type="hidden" name="yc_partner_redirect" value="<?php echo esc_url( $yc_return ); ?>">
			<input type="hidden" name="yc_partner_anchor" value="<?php echo esc_attr( $form_id ); ?>">
			<input class="partner-hp" type="text" name="yc_website" tabindex="-1" autocomplete="off" aria-hidden="true">

			<div class="partner-field-row">
				<label class="partner-field">
					<span><?php yc_e( '公司名称' ); ?> <em>*</em></span>
					<input type="text" name="company" required maxlength="120" autocomplete="organization">
				</label>
				<label class="partner-field">
					<span><?php yc_e( '国家 / 地区' ); ?> <em>*</em></span>
					<input type="text" name="country" required maxlength="80" autocomplete="country-name">
				</label>
			</div>

			<div class="partner-field-row">
				<label class="partner-field">
					<span><?php yc_e( '邮箱' ); ?> <em>*</em></span>
					<input type="email" name="email" required maxlength="120" autocomplete="email">
				</label>
				<label class="partner-field">
					<span><?php yc_e( '客户类型' ); ?> <em>*</em></span>
					<select name="customer_type" required>
						<option value=""><?php yc_e( '请选择客户类型' ); ?></option>
						<option value="clinic"><?php yc_e( '诊所' ); ?></option>
						<option value="lab"><?php yc_e( '技工所 / 实验室' ); ?></option>
						<option value="distributor"><?php yc_e( '经销商' ); ?></option>
					</select>
				</label>
			</div>

			<label class="partner-field">
				<span><?php yc_e( '感兴趣的产品' ); ?></span>
				<input type="text" name="products" maxlength="240" placeholder="<?php yc_attr( '例如：氧化锆全瓷冠、贴面、种植体基台、活动义齿等' ); ?>">
			</label>

			<div class="partner-field-row">
				<label class="partner-field">
					<span><?php yc_e( '月订单量或预计病例量' ); ?></span>
					<input type="text" name="volume" maxlength="160" placeholder="<?php yc_attr( '例如：每月 100–300 颗冠，或 20 例全口修复' ); ?>">
				</label>
				<label class="partner-field">
					<span><?php yc_e( '主要材料与修复类型' ); ?></span>
					<input type="text" name="materials" maxlength="240" placeholder="<?php yc_attr( '例如：氧化锆、二硅酸锂、钛、PFM；冠、桥、嵌体、义齿' ); ?>">
				</label>
			</div>

			<label class="partner-field">
				<span><?php yc_e( '现有合作工厂或痛点' ); ?></span>
				<textarea name="pain_points" rows="3" maxlength="1200" placeholder="<?php yc_attr( '例如：沟通时差与语言障碍、质量不稳定、交期延误、缺乏出货前检验' ); ?>"></textarea>
			</label>

			<div class="partner-form-actions">
				<button class="btn btn-primary partner-submit" type="submit"><?php yc_e( '发送合作意向' ); ?></button>
				<p class="partner-privacy"><?php yc_e( '隐私说明：您提交的信息仅用于评估合作与回复，不会用于其它用途。' ); ?></p>
			</div>
		</form>
	</div>
	<?php
}

/**
 * 处理合作意向提交并发送邮件至 contact@yunchengsoft.cn
 */
function yuncheng_handle_partner_inquiry() {
	if ( ! yc_is_overseas_site() ) {
		status_header( 403 );
		exit;
	}

	check_admin_referer( 'yc_partner_inquiry', 'yc_partner_nonce' );

	$redirect = isset( $_POST['yc_partner_redirect'] ) ? wp_unslash( $_POST['yc_partner_redirect'] ) : home_url( '/' );
	$redirect = wp_validate_redirect( $redirect, home_url( '/' ) );
	$anchor   = isset( $_POST['yc_partner_anchor'] ) ? sanitize_key( wp_unslash( $_POST['yc_partner_anchor'] ) ) : 'partner-inquiry';

	/* 蜜罐字段命中则静默忽略 */
	if ( ! empty( $_POST['yc_website'] ) ) {
		wp_safe_redirect( $redirect );
		exit;
	}

	$post = wp_unslash( $_POST );
	$company      = isset( $post['company'] ) ? sanitize_text_field( $post['company'] ) : '';
	$country      = isset( $post['country'] ) ? sanitize_text_field( $post['country'] ) : '';
	$email        = isset( $post['email'] ) ? sanitize_email( $post['email'] ) : '';
	$customer_type = isset( $post['customer_type'] ) ? sanitize_key( $post['customer_type'] ) : '';
	$products     = isset( $post['products'] ) ? sanitize_textarea_field( $post['products'] ) : '';
	$volume       = isset( $post['volume'] ) ? sanitize_textarea_field( $post['volume'] ) : '';
	$materials    = isset( $post['materials'] ) ? sanitize_textarea_field( $post['materials'] ) : '';
	$pain_points  = isset( $post['pain_points'] ) ? sanitize_textarea_field( $post['pain_points'] ) : '';

	$types = array(
		'clinic'      => 'Clinic',
		'lab'         => 'Laboratory',
		'distributor' => 'Distributor',
	);

	if ( '' === $company || '' === $country || ! is_email( $email ) || ! isset( $types[ $customer_type ] ) ) {
		wp_safe_redirect( add_query_arg( 'partner_error', 'required', $redirect ) . '#' . $anchor );
		exit;
	}

	$lines = array(
		'New China Sourcing Partner inquiry',
		'',
		'Company Name: ' . $company,
		'Country / Region: ' . $country,
		'Email: ' . $email,
		'Customer Type: ' . $types[ $customer_type ],
		'Interested Products: ' . ( '' !== $products ? $products : '(not specified)' ),
		'Monthly Order / Estimated Case Volume: ' . ( '' !== $volume ? $volume : '(not specified)' ),
		'Main Materials & Restoration Types: ' . ( '' !== $materials ? $materials : '(not specified)' ),
		'Existing Factory Partners or Pain Points: ' . ( '' !== $pain_points ? $pain_points : '(not specified)' ),
		'',
		'Submitted: ' . wp_date( 'Y-m-d H:i:s' ) . ' (' . wp_timezone_string() . ')',
	);
	$body  = implode( "\n", $lines );
	$to    = yuncheng_partner_email();
	$subject = sprintf( 'China Sourcing Partner Inquiry — %s (%s)', $company, $country );
	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . $email,
	);

	/* 留一份本地备份，避免邮件通道异常时丢失线索 */
	$leads = get_option( 'yc_partner_leads', array() );
	if ( ! is_array( $leads ) ) {
		$leads = array();
	}
	array_unshift( $leads, array(
		'time'          => wp_date( 'c' ),
		'company'       => $company,
		'country'       => $country,
		'email'         => $email,
		'customer_type' => $customer_type,
		'products'      => $products,
		'volume'        => $volume,
		'materials'     => $materials,
		'pain_points'   => $pain_points,
	) );
	update_option( 'yc_partner_leads', array_slice( $leads, 0, 50 ), false );

	$sent = wp_mail( $to, $subject, $body, $headers );

	if ( $sent ) {
		wp_safe_redirect( add_query_arg( 'partner_sent', '1', $redirect ) . '#' . $anchor );
	} else {
		wp_safe_redirect( add_query_arg( 'partner_error', 'mail', $redirect ) . '#' . $anchor );
	}
	exit;
}
add_action( 'admin_post_nopriv_yc_partner_inquiry', 'yuncheng_handle_partner_inquiry' );
add_action( 'admin_post_yc_partner_inquiry', 'yuncheng_handle_partner_inquiry' );
