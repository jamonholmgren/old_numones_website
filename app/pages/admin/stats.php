<?php 
	if(!user_is_admin()) redirect("/users/login/?redirect=" . $_SERVER['REQUEST_URI']);
	$sound_stamps = Stamp::find("all", array("conditions" => "damaged = 0 AND sold = 0"));
	foreach($sound_stamps as $ss) {
		$sound['total'] += $ss->price;
		$sound['cv'] += $ss->catalog_value;
		if($ss->category == "Single") $sound['single_count']++;
		if($ss->created_at > 0) $year[$ss->created_at->format("Y")] += 1;
	}
	$damaged_stamps = Stamp::find("all", array("conditions" => "damaged = 1 AND sold = 0"));
	foreach($damaged_stamps as $ds) {
		$damaged['total'] += $ds->price;
		$damaged['cv'] += $ds->catalog_value;
		if($ds->category == "Single") $damaged['single_count']++;
		if($ds->created_at > 0) $damaged_year[$ds->created_at->format("Y")] += 1;
	}
	$sold_stamps = Stamp::find("all", array("conditions" => "damaged = 0 AND sold = 1"));
	foreach($sold_stamps as $ss2) {
		$sold['total'] += $ss2->price;
		$sold['cv'] += $ss2->catalog_value;
		if($ss2->category == "Single") $sold['single_count']++;
		if($ss2->created_at > 0) $year[$ss2->created_at->format("Y")] += 1;
	}
	$sold_damaged_stamps = Stamp::find("all", array("conditions" => "damaged = 1 AND sold = 1"));
	foreach($sold_damaged_stamps as $sds) {
		$sold_damaged['total'] += $sds->price;
		$sold_damaged['cv'] += $sds->catalog_value;
		if($sds->category == "Single") $sold_damaged['single_count']++;
		if($sds->created_at > 0) $damaged_year[$sds->created_at->format("Y")] += 1;
	}
?>
<? app_include("header") ?>
	<div id="content">
		<p>This page may take 20-30 seconds to load. It recalculates all these numbers every time you load the page.</p>
		<div class="half-left">
			<h2>Sound Stamps</h2>
			<ul class="large-font">
				<li>Count: <?=count($sound_stamps);?></li>
				<li>Total Price: <?=str_money($sound['total'])?></li>
				<li>Catalog Value: <?=str_money($sound['cv'])?></li>
				<li>#1 Singles: <?=$sound['single_count']?></li>
			</ul>
		</div>
		<div class="half-right">
			<h2>Damaged Stamps</h2>
			<ul class="large-font">
				<li>Count: <?=count($damaged_stamps);?></li>
				<li>Total Price: <?=str_money($damaged['total'])?></li>
				<li>Catalog Value: <?=str_money($damaged['cv'])?></li>
				<li>#1 Singles: <?=$damaged['single_count']?></li>
			</ul>			
		</div>
		<div class="half-left">
			<h2>Sold Stamps</h2>
			<ul class="large-font">
				<li>Count: <?=count($sold_stamps);?></li>
				<li>Total Price: <?=str_money($sold['total'])?></li>
				<li>Catalog Value: <?=str_money($sold['cv'])?></li>
				<li>#1 Singles: <?=$sold['single_count']?></li>
			</ul>
		</div>
		<div class="half-right">
			<h2>Sold Damaged Stamps</h2>
			<ul class="large-font">
				<li>Count: <?=count($sold_damaged_stamps);?></li>
				<li>Total Price: <?=str_money($sold_damaged['total'])?></li>
				<li>Catalog Value: <?=str_money($sold_damaged['cv'])?></li>
				<li>#1 Singles: <?=$sold_damaged['single_count']?></li>
			</ul>			
		</div>
		<div class="half-left">
			<h2>Added Stamps</h2>
			<ul class="large-font">
				<? for($i = 2011; $i < date("Y", strtotime("next year")); $i++): ?>
					<li><strong><?=$i?></strong>: <?=(int)$year[$i]?></li>
				<? endfor; ?>
			</ul>
		</div>
		<div class="half-right">
			<h2>Added Damaged Stamps</h2>
			<ul class="large-font">
				<? for($i = 2011; $i < date("Y", strtotime("next year")); $i++): ?>
					<li><strong><?=$i?></strong>: <?=(int)$damaged_year[$i]?></li>
				<? endfor; ?>
			</ul>
		</div>
		<div class="cleared"></div>
	</div>
<? app_include("footer") ?>