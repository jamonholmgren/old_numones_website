<?
	// meta title |.....................................................................| 70 characters max
	meta("title", "User Registration - Number One Stamps of the World");
	// meta description |.....................................................................................................................................................| 150 characters max
	meta("description", "Register User - Number One Stamps of the World.");
	
?>
<? app_include("header"); ?>
	<div id="content">
		<div id="form" class="skiny">
			<? if(user_logged_in()): ?>
				<?=notices_show()?>
				<p><a href="/">&rarr; Start browsing stamps</a></p>
				<p><a href="/users/?logout=true">&rarr; Log Out</a></p>
			<? else: ?>
				<h1>Register</h1>
			<?=notices_show()?>
				<?=form_open("register")?>
					<?=form_textbox("display_name", "Full Name: ", form_value("display_name"))?>
					<?=form_textbox("email", "Email: ", form_value("email"))?>
					<? if(settings('users', 'login_type') == "username"): ?>
						<?=form_textbox("username", "Username: ", form_value("username"))?>
					<? endif; ?>
					<?=form_password("password", "Password: ", "")?>
					<?=form_password("conf_pass", "Confirm: ", "")?>
					<?=form_textbox("captcha", "What is 5 + 4?", "")?>
					<?=form_button("submit", "", "Register", array("control_class" => "button"))?>
				<?=form_close()?>
			<? endif; ?>
		</div>
	</div> <!-- end #content -->
<? app_include("footer"); ?>


