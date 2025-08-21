<? app_include("functions"); app_include("authentication"); ?>
<!DOCTYPE html>
<html lang="en" class="no-js">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
		<title><?=meta('title')?></title>
		<meta name="keywords" content="<?=meta('keywords')?>" />
		<meta name="description" content="<?=meta('description')?>" />
		<meta name="viewport" content="width=device-width; initial-scale=1.0; maximum-scale=1.0;">
		<link rel="apple-touch-icon" href="/apple-touch-icon.png">
		<link rel="shortcut icon" href="/favicon.ico">
		<?=canonical()?>
		
		<? register_css("style-reset", "style/reset.css", "all", 1); ?>
		<? register_css("style", "style/style.css", "all", 2); ?>
		<? register_css("stamp", "style/stamp.css", "all", 3); ?>
		<? register_css("slimbox", "http://api.devcsd.com/js/slimbox/css/slimbox2.css", "all", 10); ?>
		<? register_css("jquery-ui", "style/jquery-ui.css", "all", 11); ?>
		<? register_css("dataTables", "style/plugins/jquery.dataTables.css", "all", 12); ?>
		<? // optional handheld stylesheet // register_css("style-handheld", "style/handheld.css", "all", 3); ?>
		<? // optional ie-only stylesheet // register_css("style-ie", "style/ie.css", "all", 6, "ie"); ?>
		<? // optional ie6 and below stylesheet // register_css("style-ie6", "style/ie6.css", "all", 7, "lt ie 7"); ?>
		
		<? register_javascript("jquery", "http://ajax.googleapis.com/ajax/libs/jquery/1/jquery.min.js", 1, false, false); ?>
		<? register_javascript("jquery-ui", "http://ajax.googleapis.com/ajax/libs/jqueryui/1/jquery-ui.min.js", 2, false, false); ?>
		<? register_javascript("dataTables", "javascript/plugins/jquery.dataTables.js", 3, false, false); ?>
		<? register_javascript("slimbox", "http://api.devcsd.com/js/slimbox/js/slimbox2.js", 15, false, false); ?>
		<? register_javascript("fontsizer", "javascript/plugins/jquery.jfontsizer.js", 20, false, false); ?>
		<? // optional jquery-fancybox // register_javascript("fancybox", "http://api.devcsd.com/js/jquery/jquery.fancybox.pack.js", 2, false, false); ?>
		<? // optional modernizer // register_javascript("modernizer", "javascript/plugins/modernizr-1.5.min.js", 8, false, false); ?>
		<? register_javascript("print", "javascript/print.js", 4444, false, false); ?>
		<? register_javascript("onload", "javascript/onload.js", 9999, false, false); ?>
		
		<script type="text/javascript">
			var _gaq = _gaq || [];
			_gaq.push(['_setAccount', 'UA-22381783-1']);
			_gaq.push(['_trackPageview']);
			(function() {
				var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
				ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
				var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
			})();
		</script>
		<script type="text/javascript">
			var _gaq = _gaq || [];
			_gaq.push(['_setAccount', 'UA-22285600-1']);
			_gaq.push(['_trackPageview']);
			(function() {
				var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
				ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
				var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
			})();
		</script>
		
		<? head_hook(); ?>
	</head>
	<? $body_id = (meta('body_id') <> "") ? meta('body_id') : str_replace("/", "-",  segments_full()); $body_class = (meta('body_class') <> "") ? meta('body_class') : str_replace("/", "-",  segments_page()); ?>
	<!--[if lt IE 7 ]> <body id="body-<?=$body_id?>" class="body-<?=$body_class?> ie6"> <![endif]-->
	<!--[if IE 7 ]>    <body id="body-<?=$body_id?>" class="body-<?=$body_class?> ie7"> <![endif]-->
	<!--[if IE 8 ]>    <body id="body-<?=$body_id?>" class="body-<?=$body_class?> ie8"> <![endif]-->
	<!--[if IE 9 ]>    <body id="body-<?=$body_id?>" class="body-<?=$body_class?> ie9"> <![endif]-->
	<!--[if (gt IE 9)|!(IE)]><!--> <body id="body-<?=$body_id?>" class="body-<?=$body_class?>"> <!--<![endif]-->

<? $count = app_stamp_count_rounded(); ?>
<div id="wrapper"><!-- Wrapper Starts -->
	<div id="header" class="clearfix"><!-- Header Starts -->
		<div class="logo">	<!-- Logo Starts -->
			<h1><a href="/">David Olson - Number Ones of the World</a></h1>
			<h2>over <?=$count?> first issue stamps available</h2>
		</div><!-- Logo Ends -->
	</div><!-- Header Ends -->
	<? app_include("menu");?>
	<div id="container-wrap"><!-- Container Starts -->
		<div id="container" class="cleared">
