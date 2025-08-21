<?
	load_library("form");
	load_library("pager");
		
	$pager_limit_string = "16|32|128";
		
	$stamp_count = Stamp::count(array('conditions' => "sold = 0 AND damaged = 0 AND active = 1"));
	
	$stamps = Stamp::find('all', array('limit' => pager_page_size($pager_limit_string), 'offset' => pager_offset(1, $pager_limit_string), 'order' => 'c.sort_order asc, c.name asc, name asc', 'conditions' => 'sold = 0 AND damaged = 0 AND active = 1', 'joins' => 'LEFT JOIN countries c ON(c.id = stamps.country_id)'));
	$stamp_total_count = Stamp::count(array('conditions' => 'sold = 0 AND damaged = 0 AND active = 1'));
?>

<div id="content">
	<div class="top">
		<div class="center">
			<div class="heading">View All Stamps (<?=$stamp_count?>)</div>
				<p>Click on any stamp image to enlarge and show details</p>
		</div>
	</div>
	<div class="middle">
		<? if(count($stamps)): ?>
			<?=pager($stamp_total_count, TRUE, $pager_limit_string)?>
			<? foreach($stamps as $stamp): ?>
				<?=$stamp->formatted_stamp();?>
				<? $count++; ?>
				<? $total_price += $stamp->price; ?>
				<? $total_cv += $stamp->catalog_value; ?>
				<? if($stamp->damaged) $damaged += 1; ?>
			<? endforeach; ?>
			<div class="cleared"></div>
			<?=pager($stamp_total_count, TRUE, $pager_limit_string)?>
			<? if(user_is_admin()): ?>
				<p>Total Stamps: <?=$count?> - Total Value: <?=str_money($total_price)?> - Total CV: <?=str_money($total_cv)?> - # Damaged: <?=$damaged?></p>
			<? endif; ?>
		<? else: ?>
			<p>Sorry, we couldn't find any stamps</p>
		<? endif; ?>
	</div>	
</div>