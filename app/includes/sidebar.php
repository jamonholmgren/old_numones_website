<div id="column_right">
	<? if(!user_logged_in()): ?>
		<div class="box">
			<div class="top">
				<img src="<?=APP_URL?>/media/images/special.png" alt="" />User Account
			</div>
			<div class="middle">
				<?=notices_show(NULL, "login")?>
				<?=form_open("login")?>
					<?=form_textbox("username", "Email Address", form_value("username"))?>
					<?=form_password("password", "Password")?>
					<?=form_checkbox("remember", "Remember me", form_validate_checkbox("remember"), array("class" => "inline-field"))?>
					<?=form_button("submit", "", "Log In", array("control_class" => "button"))?> <a href="/users/reset/" class="remember-me">Forgot Password?</a> | <a href="/users/register/?redirect=<?=input_get("redirect")?>">Register</a>
				<?=form_close()?>
			</div>
			<div class="bottom">
				&nbsp;
			</div>
		</div>
	<? endif; ?>
	<div class="box">
		<div class="top">
			<img src="<?=APP_URL?>/media/images/category.png" alt="" />Categories
		</div>
		<div id="category" class="middle">
			<ul>
				<li><a href="/stamps/?damaged=on">Damaged Stamps</a></li>
				<li><a href="/stamps/?certificate=on">Stamps with Certificate</a></li>
				<li><a href="/countries/1-stamps-on-stamps/stamps/">#1 Stamps on Stamps</a></li>
				<? if(user_is_admin()): ?><li><a href="/stamps/?sold=on">Sold Stamps</a></li><? endif; ?>
			</ul>
		</div>
		<div class="bottom">
			&nbsp;
		</div>
	</div>
	<div id="module_cart" class="box">
		<div class="top">
			<img src="<?=APP_URL?>/media/images/basket.png" alt="" />Shopping Cart
		</div>
		<div class="middle">
			<?
				$order = Order::find_by_user_id_and_placed(user_id(), NULL);
				$count = (int)Order_item::count_by_order_id($order->id);
				$suffix = ""; if($count != 1) $suffix = "s"
			?>
			<a href="/cart/"><?=$count?> stamp<?=$suffix?> (<?=str_money($order->total)?>)</a>
		</div>
		<div class="bottom">
			&nbsp;
		</div>
	</div>
	<div class="box">
		<div class="top">
			<img src="<?=APP_URL?>/media/images/information.png" alt="" />Information
		</div>
		<div id="information" class="middle">
			<ul>
				<li><a href="/about/">About Us</a></li>
				<!--li><a href="/privacy/">Privacy Policy</a></li-->
				<li><a href="/terms/">Terms &amp; Conditions</a></li>
				<li><a href="/contact/">Contact Me</a></li>
				<li><a href="/sitemap/">Site Map</a></li>
			</ul>
		</div>
		<div class="bottom">
			&nbsp;
		</div>
	</div>
	<div class="box">
		<div class="top">
			<img src="<?=APP_URL?>/media/images/information.png" alt="" />Font Size
		</div>
		<div id="fontsizer" class="middle">
			<a class="" id="fs_sml">A</a><a class="" id="fs_med">A</a><a class="fsactive" id="fs_lrg">A</a>
		</div>
		<div class="bottom">
			&nbsp;
		</div>
	</div>
</div>
