<?
	// This is the default home page.
	// meta title |.....................................................................| 70 characters max
	meta("title", "Numones.com - Number One Stamps of the World");
	// meta description |.....................................................................................................................................................| 150 characters max
	meta("description", "Welcome to our website!");
	// meta keywords |.....................................................................| No more than this, probably
	meta("keywords", "website, phpgenesis, etc");
?>
<? app_include("header"); ?>
<? app_include("sidebar"); ?>
	<div id="content">
		<div class="top">
			<div class="left"></div>
			<div class="right"></div>
			<div class="center">
				<div class="heading">Latest Stamps</div>
			</div>
		</div>
		<div class="middle">
			<? foreach($stamps = Stamp::find('all', array('limit' => '12')) as $stamp): ?>
				<?=$stamp->formatted_stamp();?>
			<? endforeach; ?>
		</div>	
	</div>
<? app_include("footer"); ?>
