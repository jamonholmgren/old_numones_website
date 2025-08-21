<?
	// meta title |.....................................................................| 70 characters max
	meta("title", "Contact - Number One Stamps of the World");
	// meta description |.....................................................................................................................................................| 150 characters max
	meta("description", "Number One Stamps of the World. Contact us to learn more about our stamps or David Olson.");

	load_library(array("form", "notice", "email"));
	if(form_posted("contact")) {
		$name = form_validate("name");
		$email = form_validate("email");
		$subject = form_validate("subject");
		$message = "From: " . $name . "<br />";
		$message .= "Message: " . form_validate("message");

		if(form_is_valid()) {
			if(email(EMAIL, $subject, $message, $email)) {
				notice_add("sucess", "Message Sent. Thank you for your email!");
			} else {
				notice_add("error", "Could not send message. Please try again. #2");
			}
		} else {
			notice_add("error", "Could not send message. Please try again. #1");
		}
	}
?>
<? app_include("header"); ?>
	<div id="content">
		<div class="top">
			<div class="center">
				<div class="heading">Contact Me</div>
			</div>
		</div>
		<div class="middle">
			<div class="floatleft">
				<address>
					David Olson<br/>
					P.O. Box 287<br />
					Rindge, NH 03461<br />
					Phone:	603 831 8596<br />
					Email: <label for="contact_name">Email Me!</label>
				</address>
			</div>
			<div id="form" class="floatright">
				<?=notices_show()?>
				<?=form_open("contact")?>
					<?=form_textbox("name", "Name: ", user_display_name(), array("control_class" => "long-field"))?>
					<?=form_textbox("email", "Email: ", "", array("control_class" => "long-field"))?>
					<?=form_textbox("subject", "Subject: ", "", array("control_class" => "long-field"))?>
					<?=form_textarea("message", "Message: ", "", array("rows" => "6", "cols" => "33"))?>
					<?=form_button("submit", "", "Send Message", array("control_class" => "button"))?>
				<?=form_close()?>
			</div>
		</div>
	</div>
<? app_include("footer"); ?>
