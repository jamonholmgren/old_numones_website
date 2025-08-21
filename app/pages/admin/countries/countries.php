<?php 
	if(!user_is_admin()) redirect("/users/login/?redirect=" . $_SERVER['REQUEST_URI']);

	load_libraries(array("form", "notice"));
	
	$action = segment(0);
	$id = segment(1);
	
	if(($action == "edit" && $id) || $action == "add") {
		$country = Country::find_by_id($id);
		if(form_posted("edit-country")) {
			if(!$country) $country = new Country;
			$country->name = form_validate("name");
			$country->disable_paypal = form_validate_checkbox("disable_paypal", 1, 0);
			if(form_is_valid()) {
				// update slug
				$country->create_slug();
				$country->save();
				notice_add("success", "Saved Country");
				if($action == "add") redirect("/admin/countries/edit/" . $country->id . "/");
			} else {
				notice_add("error", "Could not save country. Please try again.");
			}
		}
	} elseif($action == "delete") {
		$country = Country::find_by_id($id);
		$country->delete();
		notice_add("success", "Deleted Country");
		redirect("/admin/countries/");
	} else {
		$countries = Country::find_by_sql("
			SELECT c.*, COUNT(s.id) AS stamp_count
			FROM countries c
				LEFT JOIN stamps s ON s.country_id = c.id
			GROUP BY c.id
			ORDER BY c.name ASC
		");
	}
	
	app_include("header");
?>
	<div id="content">
		<? if($action == "edit" || $action == "add"): ?>
			<div id="form" class="skiny">
				<h2>Edit Country <small><a href="/admin/countries/">&laquo; Back to Countries</a></small></h2>
				<?=notices_show()?>
				<?=form_open("edit-country")?>
					<?=form_textbox("name", "Name", $country->name)?>
					<?=form_textbox("slug", "Slug", $country->slug, "", FORM_DISABLED)?>
					<?=form_checkbox("disable_paypal", "Disable PayPal?", $country->disable_paypal, array("class" => "inline-field"))?>
					<?=form_button("submit", "", "Save")?> <a href="/admin/countries/delete/<?=$country->id?>/" class="confirm" data-confirm="Are you really sure you want to delete this country?">Delete Country</a>
				<?=form_close()?>
				<? $stamps = Stamp::find_all_by_country_id($country->id, array("conditions" => "sold = 0", "order" => "sold asc, country_sort_order asc, name asc")); ?>
			</div>
			<p><strong>Stamps</strong></p>
			<table class="cart" id="country-stamp-list">
				<thead>
					<th></th>
					<th>Name: </th>
					<th>Image: </th>
					<th>Price: </th>
				</thead>
				<tbody>
					<? foreach($stamps as $stamp): ?>
						<? if($stamp->sold && !$sold_stamps):?>
							<tr>
								<td colspan="4"><h2><u>Sold Stamps</u></h2></td>
							</tr>
							<? $sold_stamps = 1; ?>
						<? endif; ?>
						<tr id="stamps_<?=$stamp->id?>">
							<td><img src="<?=APP_URL?>/media/images/move.png" /></td>
							<td><?=$stamp->simple_formated_stamp(50)?></td>
							<td><img src="/uploads/stamp_images/front/<?=$stamp->friendly_front_img_filename()?>" width="75px" /></td>
							<td><?=str_money($stamp->price)?></td>
						</tr>
					<? endforeach; ?>
				</tbody>
			</table>
		<? else: ?>
			<h1>Countries <small class="back"><a href="/admin/countries/add/">+ Add Country</a></small></h1>
			<?=notices_show()?>
			<? if(count($countries)): ?>
				<? $countries = array_split($countries, 2); ?>
				<ul id="left-list">
					<? foreach($countries[0] as $country): ?>
						<li>
							<a href="/countries/<?=$country->slug?>/stamps/"><?=str_abbr($country->name, 30)?> (<?=$country->stamp_count?>)</a>
							<? if(user_is_admin()): ?>
								 - <a href="/admin/countries/edit/<?=$country->id?>/" class="admin-link">Edit</a>
							<? endif; ?>
						</li>
					<? endforeach; ?>
				</ul>
				<ul id="right-list">
					<? foreach($countries[1] as $country): ?>
						<li>
							<a href="/countries/<?=$country->slug?>/stamps/"><?=str_abbr($country->name, 30)?> (<?=$country->stamp_count?>)</a>
							<? if(user_is_admin()): ?>
								 - <a href="/admin/countries/edit/<?=$country->id?>/" class="admin-link">Edit</a>
							<? endif; ?>
						</li>
					<? endforeach; ?>
				</ul>
				<div class="cleared"></div>
			<? else: ?>
				<? // no countries, what the heck? ?>
			<? endif; ?>
		<? endif; ?>
	</div>
<? app_include("footer"); ?>