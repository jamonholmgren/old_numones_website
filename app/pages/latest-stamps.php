<?
	// meta title |.....................................................................| 70 characters max
	meta("title", "Latest Stamps - Number One Stamps of the World");
	// meta description |.....................................................................................................................................................| 150 characters max
	meta("description", "Latest Number One Stamps of the World.");
	
	load_library("pager");
		
	$pager_limit_string = "16|32|128";

	$stamps = Stamp::find('all', array('limit' => pager_page_size($pager_limit_string), 'offset' => pager_offset(1, $pager_limit_string), 'order' => 'id desc', "conditions" => "damaged = 0 AND active = 1"));
	$stamp_total_count = 700;

?>
<? app_include("header"); ?>
	<div id="content">
		<div class="top">
			<div class="center">
				<div class="heading">Latest Stamps</div>
				<p>Click on any stamp image to enlarge and show details</p>
			</div>
		</div>
		<div class="middle">
			<?=pager($stamp_total_count, TRUE, $pager_limit_string)?>
			<? foreach($stamps as $stamp): ?>
				<?=$stamp->formatted_stamp();?>
				<? $count++; ?>
				<? $total_price += $stamp->price; ?>
				<? $total_cv += $stamp->catalog_value; ?>
				<? if($stamp->damaged) $damaged += 1; ?>
			<? endforeach; ?>
		</div>
		<div class="cleared"></div>
		<?=pager($stamp_total_count, TRUE, $pager_limit_string)?>
		<? if(user_is_admin()): ?>
			<p>Total Stamps: <?=$count?> - Total Value: <?=str_money($total_price)?> - Total CV: <?=str_money($total_cv)?> - # Damaged: <?=$damaged?></p>
		<? endif; ?>
	</div>
<? app_include("footer"); ?>
