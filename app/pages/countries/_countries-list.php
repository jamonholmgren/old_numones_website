<?
	$countries = Country::find_by_sql("
		SELECT c.*, COUNT(s.id) AS stamp_count
		FROM countries c
			JOIN stamps s ON s.country_id = c.id
		WHERE s.sold = 0 AND damaged = 0 AND active = 1
		GROUP BY c.id
		ORDER BY c.sort_order ASC, c.name ASC
	");
?>
	<div id="content">
		<div class="top">
			<div class="left"></div>
			<div class="right"></div>
			<div class="center">
				<div class="heading">Countries</div>
			</div>
		</div>
		<div class="middle">
			<? if(count($countries)): ?>
				<? $countries = array_split($countries, 2); ?>
				<ul id="left-list">
					<? foreach($countries[0] as $country): ?>
						<li>
							<a href="/countries/<?=$country->slug?>/stamps/"><?=str_abbr($country->name, 30)?> (<?=$country->stamp_count?>)</a>
							<? if(user_is_admin()): ?>
								 - <a href="/admin/countries/edit/<?=$country->id?>/" class="admin-link">Edit Country</a>
							<? endif; ?>
						</li>
					<? endforeach; ?>
				</ul>
				<ul id="right-list">
					<? foreach($countries[1] as $country): ?>
						<li>
							<a href="/countries/<?=$country->slug?>/stamps/"><?=str_abbr($country->name, 30)?> (<?=$country->stamp_count?>)</a>
							<? if(user_is_admin()): ?>
								 - <a href="/admin/countries/edit/<?=$country->id?>/" class="admin-link">Edit Country</a>
							<? endif; ?>
						</li>
					<? endforeach; ?>
				</ul>
			<div class="cleared"></div>
			<p class="error">Damaged stamps are excluded from this page. Please visit the <a href="/stamps/?damaged=on">Damaged Stamps</a> page to see our damaged and discounted stamps.</p>
			<? else: ?>
				<? // no countries, what the heck? ?>
			<? endif; ?>
		</div>	
	</div>