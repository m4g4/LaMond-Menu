<?php
function lamond_menu_admin_page()
{
	$custom_css = lamond_menu_load_custom_css();
	$display_cart = get_option('lamond_menu_display_cart');
	$display_user_login = get_option('lamond_menu_display_user_login');
	$user_login_path = get_option('lamond_menu_user_login_page');
	$image_logo = get_option('lamond_menu_image_logo');
	$logo_header = get_option('lamond_menu_logo_header');
	$logo_description = get_option('lamond_menu_logo_description');
	$image_logo_description = get_option('lamond_menu_image_logo_description');

	?>
	<div class="lamond-menu-settings">
		<div class="lamond-menu-settings-inner">

			<header class="lamond-menu-settings-header">
				<h1><?php _e('LaMond menu settings', 'lamond-menu'); ?></h1>
				<p><?php _e('Configure the menu header, logo and icons displayed across the site.', 'lamond-menu'); ?></p>
			</header>

			<form method="post" action="admin-post.php">
				<input type="hidden" name="action" value="lamond_menu_form_submit">
				<?php wp_nonce_field('lamond_menu_plugin_settings'); ?>

				<div class="lamond-menu-card">
					<div class="lamond-menu-card-header">
						<div>
							<h2><?php _e('Logo', 'lamond-menu'); ?></h2>
							<p><?php _e('Choose between a text logo or an image logo.', 'lamond-menu'); ?></p>
						</div>
						<label class="lamond-menu-toggle">
							<input type="checkbox" id="image_logo_toggle" name="lamond_menu_image_logo" value="1" <?php echo checked(1, $image_logo, false); ?>>
							<span class="lamond-menu-toggle-slider"></span>
							<span class="lamond-menu-toggle-label"><?php _e('Use image logo', 'lamond-menu'); ?></span>
						</label>
					</div>

					<div class="lamond-menu-card-body">

						<div class="lamond-menu-field-group" data-logo-group="text">
							<div class="lamond-menu-field">
								<label for="logo_header"><?php _e('Logo header', 'lamond-menu'); ?></label>
								<input id="logo_header" type="text" name="lamond_menu_logo_header" value="<?php echo esc_attr($logo_header); ?>">
								<span class="lamond-menu-hint"><?php _e('Main title of the text logo.', 'lamond-menu'); ?></span>
							</div>

							<div class="lamond-menu-field">
								<label for="logo_description"><?php _e('Logo description', 'lamond-menu'); ?></label>
								<input id="logo_description" type="text" name="lamond_menu_logo_description" value="<?php echo esc_attr($logo_description); ?>">
								<span class="lamond-menu-hint"><?php _e('Small subtitle shown below the title.', 'lamond-menu'); ?></span>
							</div>
						</div>

						<div class="lamond-menu-field-group" data-logo-group="image">
							<div class="lamond-menu-field-row">
								<div class="lamond-menu-upload-field">
									<label><?php _e('Logo transparent', 'lamond-menu'); ?></label>
									<div class="lamond-menu-logo-preview-wrapper">
										<img id="lamond-menu-logo-transparent-preview" src=""
											style="display: none;">
										<span class="lamond-menu-logo-path" id="lamond-menu-logo-transparent-path"></span>
									</div>
									<input id="upload_logo_transparent_button" type="button" class="button"
										value="<?php _e('Upload logo transparent', 'lamond-menu'); ?>" />
									<input type="hidden" name="lamond-menu-logo_transparent_attachment_id"
										id="lamond-menu-logo_transparent_attachment_id" value="">
								</div>

								<div class="lamond-menu-upload-field">
									<label><?php _e('Logo sticky', 'lamond-menu'); ?></label>
									<div class="lamond-menu-logo-preview-wrapper">
										<img id="lamond-menu-logo-sticky-preview" src=""
											style="display: none;">
										<span class="lamond-menu-logo-path" id="lamond-menu-logo-sticky-path"></span>
									</div>
									<input id="upload_logo_sticky_button" type="button" class="button"
										value="<?php _e('Upload logo sticky', 'lamond-menu'); ?>" />
									<input type="hidden" name="lamond-menu-logo_sticky_attachment_id"
										id="lamond-menu-logo_sticky_attachment_id" value="">
								</div>
							</div>

							<div class="lamond-menu-field">
								<label for="image_logo_description"><?php _e('Image logo description', 'lamond-menu'); ?></label>
								<input id="image_logo_description" type="text" name="lamond_menu_image_logo_description" value="<?php echo esc_attr($image_logo_description); ?>">
								<span class="lamond-menu-hint"><?php _e('Optional text shown below the logo image.', 'lamond-menu'); ?></span>
							</div>
						</div>

					</div>
				</div>

				<div class="lamond-menu-card">
					<div class="lamond-menu-card-header">
						<div>
							<h2><?php _e('Custom CSS', 'lamond-menu'); ?></h2>
							<p><?php _e('Adjust the header styling to match your theme.', 'lamond-menu'); ?></p>
						</div>
					</div>
					<div class="lamond-menu-card-body">
						<div class="lamond-menu-field">
							<label for="custom_css"><?php _e('Custom styles', 'lamond-menu'); ?></label>
							<textarea id="custom_css" name="custom_css" rows="18" class="large-text lamond-menu-textarea"><?php echo esc_textarea($custom_css); ?></textarea>
							<span class="lamond-menu-hint"><?php _e('Applies to the header, sticky and mobile menu.', 'lamond-menu'); ?></span>
						</div>
					</div>
				</div>

				<div class="lamond-menu-card">
					<div class="lamond-menu-card-header">
						<div>
							<h2><?php _e('Header icons', 'lamond-menu'); ?></h2>
							<p><?php _e('Choose which icons appear next to the navigation.', 'lamond-menu'); ?></p>
						</div>
					</div>
					<div class="lamond-menu-card-body">

						<div class="lamond-menu-row">
							<div class="lamond-menu-row-text">
								<span class="lamond-menu-row-title"><?php _e('Display woocommerce cart', 'lamond-menu'); ?></span>
								<span class="lamond-menu-hint"><?php _e('Show the cart icon with item count in the header.', 'lamond-menu'); ?></span>
							</div>
							<label class="lamond-menu-toggle">
								<input type="checkbox" name="lamond_menu_display_cart" value="1" <?php echo checked(1, $display_cart, false); ?>>
								<span class="lamond-menu-toggle-slider"></span>
							</label>
						</div>

						<div class="lamond-menu-row">
							<div class="lamond-menu-row-text">
								<span class="lamond-menu-row-title"><?php _e('Display user login icon', 'lamond-menu'); ?></span>
								<span class="lamond-menu-hint"><?php _e('Show the login and account icon in the header.', 'lamond-menu'); ?></span>
							</div>
							<label class="lamond-menu-toggle">
								<input type="checkbox" id="lamond_menu_display_user_login" name="lamond_menu_display_user_login" value="1" <?php echo checked(1, $display_user_login, false); ?>>
								<span class="lamond-menu-toggle-slider"></span>
							</label>
						</div>

						<div class="lamond-menu-field" data-dependent="user_login">
							<label for="lamond_menu_user_login_page"><?php _e('User login page', 'lamond-menu'); ?></label>
							<?php lamond_menu_display_select($user_login_path, 'lamond_menu_user_login_page'); ?>
							<span class="lamond-menu-hint"><?php _e('Page where the users are sent to log in.', 'lamond-menu'); ?></span>
						</div>

					</div>
				</div>

				<div class="lamond-menu-submit">
					<button type="submit" class="button button-primary button-hero lamond-menu-save-button">
						<?php _e('Save settings', 'lamond-menu'); ?>
					</button>
				</div>
			</form>

		</div>
	</div>

	<?php
}

function lamond_menu_display_select($selected_post_id = null, $select_id){
	$pages = get_pages();

	// Start the select element
	echo '<select name="' . $select_id . '" id="' . $select_id . '" class="lamond-menu-select">';

	$empty_selected = !isset($selected_post_id) ? 'selected="selected"' : '';
	echo '<option ' . $empty_selected . '> --- Nevybrané --- </option>';

	foreach ($pages as $page) {
		$selected = (isset($selected_post_id) && $selected_post_id == $page->ID) ? 'selected="selected"' : '';

		$parent_title = '';
		if ($page->post_parent) {
			$parent_post = get_post($page->post_parent);
			if ($parent_post) {
				$parent_title = $parent_post->post_title . ' - ';  // Prepend parent title
			}
		}

		echo '<option value="' . esc_attr($page->ID) . '" ' . $selected . '>' . esc_html($parent_title . $page->post_title) . '</option>';
	}

	echo '</select>';
}

function lamond_menu_load_custom_css() {
	$custom_css = get_option('lamond_menu_custom_css');
	if (empty($custom_css)) {
		$custom_css = file_get_contents(LAMOND_MENU_DIR . 'assets/css/lamond-default-custom-styles.css');
	} else {
		$custom_css = stripslashes($custom_css);
	}

	return $custom_css;
}