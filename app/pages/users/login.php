<?
	// meta title |.....................................................................| 70 characters max
	meta("title", "User Login - Number Ones of the World");
	// meta description |.....................................................................................................................................................| 150 characters max
	meta("description", "User Login - Number One Stamps of the World.");
?>
<? app_include("header"); ?>
<?
	if(user_logged_in()) {
		$redirect = "/";
		if(input_get("redirect")) {
			$redirect = input_get("redirect");
		}
		redirect($redirect);
	}
?>
	<div id="content">
		<div id="form" class="skiny">
			<? if(user_logged_in()): ?>
				<p><a href="/users/?logout=true">Log Out</a></p>
			<? else: ?>
				<h1>Log in</h1>
				<?=notices_show()?>
				<?=form_open("login")?>
					<?=form_textbox("username", "Email Address", form_value("username"))?>
					<?=form_password("password", "Password")?>
					<?=form_checkbox("remember", "Remember me", form_validate_checkbox("remember"), array("class" => "inline-field"))?>
					<?=form_button("submit", "", "Log In", array("control_class" => "button"))?> <a href="/users/reset/" class="remember-me">Forgot Password?</a> | <a href="/users/register/?redirect=<?=input_get("redirect")?>">Register</a>
				<?=form_close()?>
			<? endif; ?>
		</div>
	</div> <!-- end #content -->
<? app_include("footer"); ?>
