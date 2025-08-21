<?
	// meta title |.....................................................................| 70 characters max
	meta("title", "Countries - Number One Stamps of the World");
	// meta description |.....................................................................................................................................................| 150 characters max
	meta("description", "We have Number One Stamps from many countries. From Abu Dhabi to Zululand, you'll find the First Edition Stamp you are looking for here.");
	
	$slug = segment(0);
	$country = Country::find_by_slug($slug);
?>
<? app_include("header"); ?>
	<? if($slug): ?>
		<? include("_countries-stamps.php"); ?>
	<? else: ?>
		<? include("_countries-list.php"); ?>
	<? endif; ?>
<? app_include("footer"); ?>
