<?php 
	if(!user_is_admin()) redirect("/users/login/?redirect=" . $_SERVER['REQUEST_URI']);
?>
<? app_include("header") ?>
	<div id="content">
		<div class="skiny">
			<ul class="large-font">
				<li><a href="/admin/users/">Edit Users</a></li>
				<li><a href="/admin/orders/">Edit Orders</a></li>
				<li><a href="/admin/stamps/">Edit Stamps</a></li>
				<li><a href="/admin/stamps/sold/">Sold Stamps</a></li>
				<li><a href="/admin/countries/">Edit Countries</a></li>
				<li><a href="/admin/print/">Print Stamp list</a></li>
				<li><a href="/admin/stats/">View Stats (may take 20-30 seconds to load)</a></li>
			</ul>
		</div>
	</div>
<? app_include("footer") ?>