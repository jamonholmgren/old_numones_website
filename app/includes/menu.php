	<div id="menu-wrap"><!-- Menu Wrap Starts -->
		<div id="menu"><!-- Menu Starts -->
			<ul><!-- Menu Items Starts -->
				<li><a href="/" id="tab_home">Home</a></li>					
				<li><a href="/latest-stamps/" id="tab_account">Latest Stamps</a></li>	
				<li><a href="/stamps/search/" id="tab_cart">Search Stamps</a></li>	
				<li><a href="/stamps/" id="tab_other">View All Stamps</a></li>
				<li><a href="/countries/" id="tab_checkout">View Countries</a></li>	
				<li><a href="http://www.numonesidentifier.com/" target="_blank">Identifier</a></li>	
				<? if(user_logged_in()): ?>
					<li><span class="login"><a href="?logout=true&search=<?=input_get("search")?>&damaged=<?=input_get("damaged")?>&certificate=<?=input_get("certificate")?>" id="tab_login">Logout</a></span></li>
					<li><span class="login"><a href="/users/"><?=user_display_name()?></a></span></li>
					<? if(user_is_admin()): ?>
						<li><span class="login"><a href="/admin/">Admin</a></span></li>
					<? endif; ?>
				<? else: ?>
					<li><span class="login"><a href="/users/register/" id="tab_login">Register</a></span></li>
					<li><span class="login"><a href="/users/login/" id="tab_login">Log In</a></span></li>
				<? endif; ?>
			</ul><!-- Menu Items Ends -->
		</div><!-- Menu Ends -->
	</div><!-- Menu Wrap Ends -->
