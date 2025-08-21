	<div id="content">
		<div class="top">
			<div class="left"></div>
			<div class="right"></div>
			<div class="center">
				<div class="heading">Countries</div>
			</div>
		</div>
		<div class="middle">
			<p><?=$count = Country::count(); ?></p>
			<ul>
				<? foreach($countries = Country::all() as $country): ?>
					<li><a href="/countries/<?=$country->slug?>/stamps/"><?=$country->name?></a></li>
				<? endforeach; ?>
			</ul>
		</div>	
	</div>
