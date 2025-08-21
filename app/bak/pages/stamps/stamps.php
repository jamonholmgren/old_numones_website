<?
	// This is the default home page.
	// meta title |.....................................................................| 70 characters max
	meta("title", "Numones.com - Number One Stamps of the World");
	// meta description |.....................................................................................................................................................| 150 characters max
	meta("description", "Welcome to our website!");
	// meta keywords |.....................................................................| No more than this, probably
	meta("keywords", "website, phpgenesis, etc");
	
	$slug = segment(0);
	$stamp = Stamp::find_by_slug($slug);	
	
?>
<? app_include("header"); ?>
<? app_include("sidebar"); ?>
<? if(!$slug): ?>
	<? include("_stamps-list.php"); ?>
<? else: ?>
	<? include("_stamp-details.php"); ?>
<? endif; ?>
<? app_include("footer"); ?>
