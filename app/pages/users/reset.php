<?
	// meta title |.....................................................................| 70 characters max
	meta("title", "Reset Password - Number One Stamps of the World");
	// meta description |.....................................................................................................................................................| 150 characters max
	meta("description", "Password Reset - Number One Stamps of the World.");
	
?>
<? app_include("header"); ?>
	<div id="content">
		<div id="form" class="skiny">
			<?=notices_show()?>
			<? if(input_get("reset_key") === NULL): ?>
				<?=form_open("forgot_password")?>
					<?=form_textbox("email", "Email: ", form_value("email"))?>
					<?=form_button("submit", "", "Send Reset Link", array("control_class" => "button"))?>
				<?=form_close()?>
			<? else: ?>
				<?=form_open("reset_password")?>
					<?=form_textbox("reset_key", "Reset Password Key: ", input_get("reset_key"))?>
					<?=form_password("password", "Password: ", "")?>
					<?=form_password("conf_pass", "Confirm: ", "")?>
					<?=form_button("submit", "", "Reset Password", array("control_class" => "button"))?>
				<?=form_close()?>
			<? endif; ?>
		</div>
	</div> <!-- end #content -->
<? app_include("footer"); ?>
