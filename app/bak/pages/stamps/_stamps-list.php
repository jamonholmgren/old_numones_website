	<div id="content">
		<div class="top">
			<div class="left"></div>
			<div class="right"></div>
			<div class="center">
				<div class="heading">Stamps</div>
			</div>
		</div>
		<div class="middle">
			<ul>
			<? foreach($stamps = Stamp::find('all', array('limit' => '12')) as $stamp): ?>
				<?=$stamp->formatted_stamp();?>
			<? endforeach; ?>
			</ul>
		</div>	
	</div>
