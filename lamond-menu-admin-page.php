<?php
function lamond_menu_admin_page()
{
	$custom_css = loadCustomCss();
    $display_cart = get_option('lamond_menu_display_cart');
	$image_logo = get_option('lamond_menu_image_logo');
	$logo_header = get_option('lamond_menu_logo_header');
	$logo_description = get_option('lamond_menu_logo_description');

	?>
	<div class="lamond-menu-homescreen">
		<div class="lamond-menu-homescreen-column">
			<h1>LaMond menu settings</h1>

			<form method="post" action="admin-post.php">
				<input type="hidden" name="action" value="lamond_menu_form_submit">
				<?php wp_nonce_field('lamond_menu_plugin_settings'); ?>

				<table class="form-table">
					<tbody>
						<tr>
							<th scope="row">Use image logo<br/><i>Either image logo or text logo can be used.</i></th>
							<td>
								<input id="image_logo_toggle" type="checkbox" name="lamond_menu_image_logo" value="1" <?php echo checked(1, $image_logo, false); ?>>
							</td>
						</tr>
						<tr>
							<th scope="row">Logo transparent</th>
							<td>
								<div class='lamond-menu-logo-preview-wrapper'>
									<img id='lamond-menu-logo-transparent-preview' src='' width='100' height='100'
										style='max-height: 100px; width: 100px;'><br/>
									<span class="lamond-menu-logo-path" id='lamond-menu-logo-transparent-path'></span>
								</div>
								<input id="upload_logo_transparent_button" type="button" class="button"
									value="<?php _e('Upload logo transparent'); ?>" />
								<input type='hidden' name='lamond-menu-logo_transparent_attachment_id'
									id='lamond-menu-logo_transparent_attachment_id' value=''>
							</td>
						</tr>

						<tr>
							<th scope="row">Logo sticky</th>
							<td>
								<div class='lamond-menu-logo-preview-wrapper'>
									<img id='lamond-menu-logo-sticky-preview' src='' width='100' height='100'
										style='max-height: 100px; width: 100px;'><br/>
										<span class="lamond-menu-logo-path" id='lamond-menu-logo-sticky-path'></span>
								</div>
								<input id="upload_logo_sticky_button" type="button" class="button"
									value="<?php _e('Upload logo sticky'); ?>" />
								<input type='hidden' name='lamond-menu-logo_sticky_attachment_id' id='lamond-menu-logo_sticky_attachment_id'
									value=''>
							</td>
						</tr>

						<tr>
							<th scope="row">Logo header</th>
							<td>
								<input id="logo_header" type="text" name="lamond_menu_logo_header" value="<?php echo $logo_header ?>">
							</td>
						</tr>

						<tr>
							<th scope="row">Logo description</th>
							<td>
								<input id="logo_description" type="text" name="lamond_menu_logo_description" value="<?php echo $logo_description ?>">
							</td>
						</tr>

						<tr>
							<th scope="row">Custom CSS</th>
							<td>
							<textarea name="custom_css" rows="30" cols="50" class="large-text"><?php echo esc_textarea($custom_css)?></textarea>
							</td>
						</tr>

						<tr>
							<th scope="row">Display woocommerce cart</th>
							<td>
							<input type="checkbox" name="display_cart" value="1" <?php echo checked(1, $display_cart, false); ?>>
							</td>
						</tr>
					</tbody>
				</table>

				<p><input type="submit" class="button-primary" value="Save settings"></p>
			</form>

		</div>
	</div>

	<?php
}

function loadCustomCss() {
	$custom_css = get_option('lamond_menu_custom_css');
	if (empty($custom_css)) {
		$custom_css = file_get_contents(LAMOND_MENU_DIR . 'assets/css/lamond-default-custom-styles.css');
	} else {
		$custom_css = stripslashes($custom_css);
	}

	return $custom_css;
}