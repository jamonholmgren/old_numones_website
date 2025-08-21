<?
	load_library("pager");
	$pager_limit_string = "16|32|128";

	$conditions = 'featured = 1 AND damaged = 0 AND sold = 0 AND active = 1';
	$stamp_count = Stamp::count(array('conditions' => $conditions));

	$stamps = Stamp::all(array('conditions' => $conditions, 'order' => 'updated_at desc, name asc'));
	$stamp_total_count = Stamp::count(array('conditions' => $conditions));

	// meta title |.....................................................................| 70 characters max
	meta("title", "Home - Number One Stamps of the World");
	// meta description |.....................................................................................................................................................| 150 characters max
	meta("description", "Number One Stamps of the World. We collect and sell stamps from the whole world, but not necessarily every stamp that ever was issued.");

	$week = date("W");
	$count = 0;
	$i = $week % $stamp_count;
	while($count < 16) {
		if($stamps[$i]) {
			$rotate_stamps[] = $stamps[$i];
			$i++;
			$count++;
		} else { // start over with the first stamp in the array
			$i = 0;
			// Do not add one to count because nothing was set this loop.
		}
	}
?>
<? app_include("header"); ?>
	<div id="content">
		<div class="top">
			<div class="center">
				<div class="heading">Featured Stamps</div>
				<p>Click on any stamp image to enlarge and show details</p>
			</div>
		</div>
		<div class="middle">
			<? //foreach($stamps = Stamp::all(array('conditions' => 'featured = 1 AND damaged = 0', 'limit' => '16', 'order' => 'updated_at desc, name asc')) as $stamp): ?>
			<? if(count($rotate_stamps)): ?>
				<? foreach($rotate_stamps as $stamp): ?>
					<?=$stamp->formatted_stamp();?>
					<? //=$stamp->id;?>
					<? $count++; ?>
					<? $total_price += $stamp->price; ?>
					<? $total_cv += $stamp->catalog_value; ?>
					<? if($stamp->damaged) $damaged += 1; ?>
				<? endforeach; ?>
				<div class="cleared"></div>
				<? if(user_is_admin()): ?>
					<p>Total Stamps: <?=$count?> - Total Value: <?=str_money($total_price)?> - Total CV: <?=str_money($total_cv)?> - # Damaged: <?=$damaged?></p>
				<? endif; ?>
			<? else: ?>
				<p>No featured stamps.</p>
			<? endif; ?>
		</div>
	</div>
<? app_include("footer"); ?>
