<?
	// meta title |.....................................................................| 70 characters max
	meta("title", "User Activation - Number One Stamps of the World");
	// meta description |.....................................................................................................................................................| 150 characters max
	meta("description", "Activate User - Number One Stamps of the World.");
	
	if(user_logged_in()) user_logout();
	if(ACTIVATED) redirect("/users/");
?>
<? app_include("header"); ?>
	<div id="content">
		<div id="form" class="skiny">
			<?=notices_show()?>
			<?=form_open("activate")?>
				<?=form_textbox("activation_key", "Activation Key: ", input_get("activation_key"))?>
				<? //=form_password("password", "Password: ", "")?>
				<?=form_button("submit", "", "Activate", array("control_class" => "button"))?>
			<?=form_close()?>
		</div>
	</div> <!-- end #content -->
<? app_include("footer"); ?>
