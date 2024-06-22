<?php
function lamond_menu_admin_page($custom_css, $display_cart)
{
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
							<th scope="row">Logo transparent</th>
							<td>
								<div class='logo-preview-wrapper'>
									<img id='logo-transparent-preview' src='' width='100' height='100'
										style='max-height: 100px; width: 100px;'><br/>
									<span class="logo-path" id='logo-transparent-path'></span>
								</div>
								<input id="upload_logo_transparent_button" type="button" class="button"
									value="<?php _e('Upload logo transparent'); ?>" />
								<input type='hidden' name='logo_transparent_attachment_id'
									id='logo_transparent_attachment_id' value=''>
							</td>
						</tr>

						<tr>
							<th scope="row">Logo sticky</th>
							<td>
								<div class='logo-preview-wrapper'>
									<img id='logo-sticky-preview' src='' width='100' height='100'
										style='max-height: 100px; width: 100px;'><br/>
										<span class="logo-path" id='logo-sticky-path'></span>
								</div>
								<input id="upload_logo_sticky_button" type="button" class="button"
									value="<?php _e('Upload logo sticky'); ?>" />
								<input type='hidden' name='logo_sticky_attachment_id' id='logo_sticky_attachment_id'
									value=''>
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