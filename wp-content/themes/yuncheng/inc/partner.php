<?php
/**
 * 海外站「China Sourcing Partner」合作意向表单
 *
 * 由于服务器出站邮件 (25) 到收件方 MX 被阻断，表单改为在浏览器端
 * 组装邮件内容并唤起访客默认邮件工具（mailto:），确保合作意向可可靠发出。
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
 * 输出合作意向表单（详情页使用；首页默认不展示）
 */
function yuncheng_render_partner_form( $form_id = 'partner-detail-inquiry' ) {
	$yc_email = yuncheng_partner_email();
	?>
	<div class="partner-form-wrap" id="<?php echo esc_attr( $form_id ); ?>">
		<div class="partner-form-head">
			<h3><?php yc_e( '商业合作意向表' ); ?></h3>
			<p><?php yc_e( '面向牙科诊所、技工所与经销商' ); ?></p>
		</div>

		<form class="partner-form" data-partner-email="<?php echo esc_attr( $yc_email ); ?>" action="mailto:<?php echo esc_attr( $yc_email ); ?>" method="post" enctype="text/plain">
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
				<p class="partner-privacy"><?php yc_e( '点击提交将打开您的默认邮件工具，内容已自动填好，收件人为' ); ?> <a href="mailto:<?php echo esc_attr( $yc_email ); ?>"><?php echo esc_html( $yc_email ); ?></a>。</p>
			</div>
		</form>
	</div>
	<script>
	(function () {
		var wrap = document.getElementById(<?php echo wp_json_encode( $form_id ); ?>);
		if (!wrap) return;
		var form = wrap.querySelector('form.partner-form');
		if (!form) return;
		var to = form.getAttribute('data-partner-email') || 'contact@yunchengsoft.cn';
		var typeMap = { clinic: 'Clinic', lab: 'Laboratory', distributor: 'Distributor' };
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			if (typeof form.reportValidity === 'function' && !form.reportValidity()) return;
			var val = function (name) {
				var el = form.elements.namedItem(name);
				return el ? String(el.value || '').trim() : '';
			};
			var company = val('company');
			var country = val('country');
			var email = val('email');
			var customerType = val('customer_type');
			if (!company || !country || !email || !customerType) return;
			var lines = [
				'New China Sourcing Partner inquiry',
				'',
				'Company Name: ' + company,
				'Country / Region: ' + country,
				'Email: ' + email,
				'Customer Type: ' + (typeMap[customerType] || customerType),
				'Interested Products: ' + (val('products') || '(not specified)'),
				'Monthly Order / Estimated Case Volume: ' + (val('volume') || '(not specified)'),
				'Main Materials & Restoration Types: ' + (val('materials') || '(not specified)'),
				'Existing Factory Partners or Pain Points: ' + (val('pain_points') || '(not specified)')
			];
			var subject = 'China Sourcing Partner Inquiry - ' + company + ' (' + country + ')';
			window.location.href = 'mailto:' + to + '?subject=' + encodeURIComponent(subject) + '&body=' + encodeURIComponent(lines.join('\n'));
		});
	})();
	</script>
	<?php
}
