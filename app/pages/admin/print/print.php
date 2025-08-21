<?php 
	if(!user_is_admin()) redirect("/users/login/?redirect=" . $_SERVER['REQUEST_URI']);
?>
<? if(!input_get("ids") && !input_get("country_letter") && !input_get("print_cover_sheet")): ?>
	<? include("_print_options.php"); ?>
<? else: ?>
	<? include("_print_preview.php"); ?>
<? endif; ?>