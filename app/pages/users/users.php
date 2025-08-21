<?php
	// meta title |.....................................................................| 70 characters max
	meta("title", "Edit User - Number One Stamps of the World");
	// meta description |.....................................................................................................................................................| 150 characters max
	meta("description", "Edit User - Number One Stamps of the World.");
	
	if(!user_logged_in()) {
		redirect("/users/login/?redirect=" . $_SERVER['REQUEST_URI']);
	}
	
	load_library("form");
	
	$action = segment(0);
	
	if(user_is_admin() && segment(1) !== NULL) {
		$current_user = user_get_by_id(segment(1));
	} else {
		$current_user = user_get_by_id(user_id());
	}

	if($action == "delete") {
		user_delete_by_id($current_user['id']);
		if($current_user['id'] == user_id()) {
			redirect(segments_full() . "/logout=true");
		} else {
			redirect("/admin/users/");
		}
	}
	
	
	if(form_posted("edit_user")) {
		$update_array = array(
			"username" => form_validate("username"),
			"display_name" => form_validate("display_name"),
			"email" => form_validate("email"),
		);
		if(user_is_admin()) {
			$update_array['banned'] = form_validate_checkbox("banned", 1, 0);
			$update_array['is_admin'] = form_validate_checkbox("is_admin", 1, 0);
		}
		$profile_array = array(
			"shipping_address1" => form_validate("shipping_address1"),
			"shipping_address2" => form_validate("shipping_address2"),
			"shipping_city" => form_validate("shipping_city"),
			"shipping_state" => form_validate("shipping_state"),
			"shipping_zip" => form_validate("shipping_zip"),
			"shipping_country" => form_validate("shipping_country"),
		);
		$password = form_validate("password");
		$conf_pass = form_validate("conf_pass");
		if(form_is_valid()) {
			if($password) {
				if($password == $conf_pass) {
					if(user_set_password($current_user['id'], $password)) {
						notice_add("success", "Password was successfully changed.");
					} else {
						notice_add("error", "Error updating Password.");
					}
				} else {
					notice_add("error", "Passwords do not match, please try again.");
				}
			} else {
				notice_add("error", "Password was not updated");
			}
			if(user_update_by_id($current_user['id'], $update_array)) {
				notice_add("success", "Your changes were successfully saved.");
				
				// Refresh with latest info
				$current_user = user_get_by_id($current_user['id'], TRUE);
			} else {
				notice_add("error", "There was an error saving your changes.");
			}
			if(user_profile_update($current_user['id'], $profile_array)) {
				
			} else {
				
			}
		} else {
			notice_add("error", "Input is not valid. Please try again.");
		}
	}
	$profile = user_profile_get($current_user['id']);
?>
<? app_include("header"); ?>	
	<div id="content">
		<div id="form" class="skiny">
			<? if(user_is_admin()): ?>
				<h1>Edit User&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<small><small><a href="/admin/users/">&laquo; Back to users list</a></small></small>
			<? else: ?>
				<h1>Edit Your User
			<? endif; ?>
			</h1>
			<?=notices_show()?>
			<?=form_open("edit_user")?>
				<?=form_textbox("username", "Username: ", $current_user['username'])?>
				<?=form_textbox("display_name", "Full Name: ", $current_user['display_name'])?>
				<?=form_textbox("email", "Email: ", $current_user['email'])?>			
				<?=form_password("password", "New Password: ")?>
				<?=form_password("conf_pass", "Confirm Password: ")?>
				<? if(user_is_admin()): ?>
					<?=form_checkbox("banned", "Banned", $current_user['banned'])?>
					<?=form_checkbox("is_admin", "Admin", $current_user['is_admin'])?>
				<? endif; ?>
				<div class="cleared"></div>
				<hr />
				<?=form_textbox("shipping_address1", "Shipping Address: ", $profile['shipping_address1'])?>
				<?=form_textbox("shipping_address2", "Shipping Address2: ", $profile['shipping_address2'])?>
				<?=form_textbox("shipping_city", "Shipping City: ", $profile['shipping_city'])?>
				<?=form_textbox("shipping_state", "Shipping State: ", $profile['shipping_state'])?>
				<?=form_textbox("shipping_zip", "Shipping Zip Code: ", $profile['shipping_zip'])?>
				<?=form_textbox("shipping_country", "Shipping Country: ", $profile['shipping_country'])?>
				<?=form_button("submit", "", "Save Changes", array("control_class" => "button"))?>
				<a href="/users/delete/<?=$current_user['id'];?>" class="" onclick="return confirm('Are you sure you want to delete your user information? There is NO UNDO')">
					<? if(user_is_admin()): ?>
						Delete user
					<? else: ?>
						Delete my account
					<? endif; ?>
				</a>
				<div class="clearboth"></div>
			<?=form_close()?>
		</div>
	</div>
<? app_include("footer"); ?>