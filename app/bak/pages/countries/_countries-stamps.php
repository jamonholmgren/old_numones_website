	<div id="content">
		<div class="top">
			<div class="left"></div>
			<div class="right"></div>
			<div class="center">
				<div class="heading">Number One Stamps from <?=$country->name?></div>
			</div>
		</div>
		<div class="middle">
				<? foreach($stamps = Stamp::find_all_by_country_id($country->id) as $stamp): ?>
					<?=$stamp->formatted_stamp();?>
				<? endforeach; ?>
		</div>	
	</div>
