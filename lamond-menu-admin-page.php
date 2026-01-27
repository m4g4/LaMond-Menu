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
							<th scope="row"><?php _e('Use image logo', 'lamond-menu'); ?><br/><i><?php _e('Either image logo or text logo can be used.', 'lamond-menu'); ?></i></th>
							<td>
								<input id="image_logo_toggle" type="checkbox" name="lamond_menu_image_logo" value="1" <?php echo checked(1, $image_logo, false); ?>>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php _e('Logo transparent', 'lamond-menu'); ?></th>
							<td>
								<div class='lamond-menu-logo-preview-wrapper'>
									<img id='lamond-menu-logo-transparent-preview' src='' width='100' height='100'
										style='max-height: 100px; width: 100px;'><br/>
									<span class="lamond-menu-logo-path" id='lamond-menu-logo-transparent-path'></span>
								</div>
								<input id="upload_logo_transparent_button" type="button" class="button"
									value="<?php _e('Upload logo transparent', 'lamond-menu'); ?>" />
								<input type='hidden' name='lamond-menu-logo_transparent_attachment_id'
									id='lamond-menu-logo_transparent_attachment_id' value=''>
							</td>
						</tr>

						<tr>
							<th scope="row"<?php _e('Logo transparent', 'lamond-menu'); ?>>Logo sticky</th>
							<td>
								<div class='lamond-menu-logo-preview-wrapper'>
									<img id='lamond-menu-logo-sticky-preview' src='' width='100' height='100'
										style='max-height: 100px; width: 100px;'><br/>
										<span class="lamond-menu-logo-path" id='lamond-menu-logo-sticky-path'></span>
								</div>
								<input id="upload_logo_sticky_button" type="button" class="button"
									value="<?php _e('Upload logo sticky', 'lamond-menu'); ?>" />
								<input type='hidden' name='lamond-menu-logo_sticky_attachment_id' id='lamond-menu-logo_sticky_attachment_id'
									value=''>
							</td>
						</tr>

						<tr>
							<th scope="row"><?php _e('Logo header', 'lamond-menu'); ?></th>
							<td>
								<input id="logo_header" type="text" name="lamond_menu_logo_header" value="<?php echo $logo_header ?>">
							</td>
						</tr>

						<tr>
							<th scope="row"><?php _e('Logo description', 'lamond-menu'); ?></th>
							<td>
								<input id="logo_description" type="text" name="lamond_menu_logo_description" value="<?php echo $logo_description ?>">
							</td>
						</tr>

						<tr>
							<th scope="row"><?php _e('Custom CSS', 'lamond-menu'); ?></th>
							<td>
							<textarea name="custom_css" rows="30" cols="50" class="large-text"><?php echo esc_textarea($custom_css)?></textarea>
							</td>
						</tr>

						<tr>
							<th scope="row"><?php _e('Display woocommerce cart', 'lamond-menu'); ?></th>
							<td>
							<input type="checkbox" name="lamond_menu_display_cart" value="1" <?php echo checked(1, $display_cart, false); ?>>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php _e('Display user login icon', 'lamond-menu'); ?></th>
							<td>
							<input type="checkbox" id="lamond_menu_display_user_login" name="lamond_menu_display_user_login" value="1" <?php echo checked(1, $display_user_login, false); ?>>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php _e('User login page', 'lamond-menu'); ?></th>
							<td>
							<?php lamond_menu_display_select($user_login_path, 'lamond_menu_user_login_page')?>
							</td>
						</tr>
					</tbody>
				</table>

				<p><input type="submit" class="button-primary" value="<?php _e('Save settings', 'lamond-menu'); ?>"></p>
			</form>

		</div>
	</div>

	<?php
}

function lamond_menu_display_select($selected_post_id = null, $select_id){
	$pages = get_pages();
		
	// Start the select element
	echo '<select name="' . $select_id . '" id="' . $select_id . '">';
	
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