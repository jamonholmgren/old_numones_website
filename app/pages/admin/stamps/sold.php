<?php 
	if(!user_is_admin()) redirect("/users/login/");

	load_libraries(array("form", "notice"));
	
	$action = segment(0);
	$id = segment(1);
	
	if($action == "delete") {
		redirect("/admin/stamps/{$action}/{$id}/");
	} elseif($action == "edit" || $action == "add") {
		redirect("/admin/stamps/{$action}/{$id}/");
	} else {
		$stamps = Stamp::all(array(
			'select' => 's.*, c.name AS country_name',
			'from' => 'stamps AS s',
			'joins' => 'LEFT JOIN countries as c ON c.id = s.country_id',
			'order' => 'c.sort_order asc, c.name asc, s.name asc',
			'conditions' => 'sold = 1'
		));
		// $stamps = Stamp::all(array("select" => "id, slug, name", "order" => "name asc"));
	}
	$countries = Country::all(array("order" => "sort_order asc, name asc"));
	if($stamp->price == 0) $stamp->price = NULL;
	
	app_include("header");
?>
	<div id="content">
		<? if($action == "edit" || $action == "add"): ?>
		<? else: ?>
			<h1>Stamps <small class="back"><a href="/admin/stamps/add/">+ Add Stamp</a></small></h1>
			<?=notices_show()?>
			<? if(count($stamps)): ?>
				<? $stamps = array_split($stamps, 2); ?>
				<ul id="left-list">
					<? foreach($stamps[0] as $stamp): ?>
						<li>
							<?=$stamp->simple_formated_stamp();?>
						</li>
					<? endforeach; ?>
				</ul>
				<ul id="right-list">
					<? foreach($stamps[1] as $stamp): ?>
						<li>
							<?=$stamp->simple_formated_stamp();?>
						</li>
					<? endforeach; ?>
				</ul>
				<div class="cleared"></div>
			<? else: ?>
				<? // no stamps, what the heck? ?>
			<? endif; ?>
		<? endif; ?>
	</div>
<? app_include("footer"); ?>