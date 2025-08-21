<?
	$stamps = Stamp::all(array("conditions" => "sold = 0 AND damaged = 0 AND active = 1 AND country_id = {$country->id}", "order" => "country_sort_order asc, name asc"));
?>
<div id="content">
	<div class="top">
		<div class="center">
			<div class="heading">
				Number One Stamps from <?=$country->name?>
				<p>Click on any stamp image to enlarge and show details</p>
			</div>
		</div>
	</div>
	<? if($country->disable_paypal): ?>
		<div class="notice error">PayPal will not process payments for these items. You may pay via a check drawn on a US bank or some other method.</div>
	<? endif; ?>
	<div class="middle">
		<? if(count($stamps)): ?>
			<? foreach($stamps as $stamp): ?>
				<?=$stamp->formatted_stamp();?>
			<? endforeach; ?>
			<div class="cleared"></div>
		<? else: ?>
			<p class="information">We currently don't have any stamps for <?=$country->name?>.</p>
		<? endif; ?>
	</div>	
</div>