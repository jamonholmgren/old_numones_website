<?
	// This is the default home page.
	// meta title |.....................................................................| 70 characters max
	meta("title", "Stamps - Number One Stamps of the World");
	// meta description |.....................................................................................................................................................| 150 characters max
	meta("description", "View our available Number One Stamps of the World.");
	
	load_library(array("form"));

	if(form_posted("item_limit")) {
		$limit = form_validate("limit");
		if(form_validate_all()) {
			cookie("item_limit", $limit);
		}
	}

	$slug = segment(0);
	if($slug == "search") {
		$slug = NULL;
		$action = "search";
	} 
	if($slug) {
		$stamp = Stamp::find_by_slug($slug);
	}
	
?>
<? app_include("header"); ?>
	<? if($slug): ?>
		<? include("_stamp-details.php"); ?>
	<? elseif($_GET['search'] || $_GET['damaged'] || $_GET['certificate'] || $_GET['sold'] || $action == "search"): ?>
		<? include("_stamp-search.php"); ?>
	<? else: ?>
		<? include("_stamps-list.php"); ?>
	<? endif; ?>
<? app_include("footer"); ?>
