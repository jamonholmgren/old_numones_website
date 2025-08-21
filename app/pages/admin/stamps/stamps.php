<?php 
	if(!user_is_admin()) redirect("/users/login/");

	load_libraries(array("form", "notice"));
	
	$action = segment(0);
	$id = segment(1);
	
	if($action == "delete") {
		$stamp = Stamp::find_by_id($id);
		if($stamp) {
			safe_unlink(BASE_FOLDER . "/uploads/stamp_images/front/{$stamp->friendly_front_img_filename()}");
			safe_unlink(BASE_FOLDER . "/uploads/stamp_images/front/{$stamp->friendly_back_img_filename()}");
			if($stamp->delete()) {
				notice_add("success", "Successfully deleted that stamp.");
				redirect("/admin/stamps/");
			} else {
				notice_add("error", "Couldn't delete that stamp.");
			}
		} else {
			notice_add("error", "Couldn't find that stamp.");
		}
	} elseif($action == "edit" || $action == "add") {
		if($id > 0) $stamp = Stamp::find_by_id($id);
		if(!$stamp) $stamp = new Stamp;
		if($stamp && form_posted("edit-stamp")) {
			$country_id = (int)form_validate("country_id", "trim|val_int");
			$country = Country::find_by_id($country_id);
			if($country) {
				$stamp->country_id = $country_id;
				$updated = form_validate_all(array_keys($stamp->attributes()), array(
					"name" => array("val_required", "addslashes"),
					"year_issued" => "val_required",
					"id" => FALSE,
					"sold" => FALSE,
					"active" => FALSE,
					"certificate" => FALSE,
					"featured" => FALSE,
					"damaged" => FALSE,
					"country_id" => FALSE,
				));
				$stamp->sold = form_validate_checkbox("sold", 1, 0);
				$stamp->active = form_validate_checkbox("active", 1, 0);
				$stamp->certificate = form_validate_checkbox("certificate", 1, 0);
				$stamp->featured = form_validate_checkbox("featured", 1, 0);
				$stamp->damaged = form_validate_checkbox("damaged", 1, 0);
				$stamp->update_attributes($updated);
				
				if(strlen($stamp->name) == 0) {
					$stamp->create_name();
				}
				if(strlen($stamp->slug) == 0) {
					$stamp->create_slug();
				}
				
				$valid_extensions = array("jpg", "gif", "png");
				
				if(form_validate_checkbox("delete_front_img")) {
					safe_unlink(BASE_FOLDER . "/uploads/stamp_images/front/" . $stamp->friendly_front_img_filename());
					$stamp->front_img_filename = "";
				}
				$front_img = form_get_file("front_img");
				if(strlen($front_img['tmp_name']) > 0) {
					$fileinfo = pathinfo($front_img['name']);
					if(in_array(strtolower($fileinfo['extension']), $valid_extensions)) {
						for($f = 0; $f <= 9; $f += 1) {
							$basename = $fileinfo['filename'] . "-{$f}.jpg";
							$new_path_and_file = BASE_FOLDER . "/uploads/stamp_images/front/" . $basename;
							if(!file_exists($new_path_and_file)) break;
						}
						load_library("image");
						image_resize($front_img['tmp_name'], $new_path_and_file, 960, 700, "scale", "jpg");
						$stamp->front_img_filename = $basename;
					} else {
						notice_add("error", "Wrong file type!");
					}
				}
				
				if(form_validate_checkbox("delete_back_img")) {
					safe_unlink(BASE_FOLDER . "/uploads/stamp_images/back/" . $stamp->friendly_back_img_filename());
					$stamp->back_img_filename = "";
				}
				$back_img = form_get_file("back_img");
				if(strlen($back_img['tmp_name']) > 0) {
					$fileinfo = pathinfo($back_img['name']);
					if(in_array(strtolower($fileinfo['extension']), $valid_extensions)) {
						for($f = 0; $f <= 9; $f += 1) {
							$basename = $fileinfo['filename'] . "-{$f}.jpg";
							$new_path_and_file = BASE_FOLDER . "/uploads/stamp_images/back/" . $basename;
							if(!file_exists($new_path_and_file)) break;
						}
						
						load_library("image");
						image_resize($back_img['tmp_name'], $new_path_and_file, 960, 700, "scale", "jpg");
						$stamp->back_img_filename = $basename;
					}
				}
				if(form_is_valid()) {
					if($stamp->save()) {
						$stamp->create_slug();
						$stamp->save();
						notice_add("success", "Saved Stamp.");
					}
					redirect("/admin/stamps/edit/{$stamp->id}/");
				} else {
					if($country) {
						notice_add("error", "Could not save stamp. Please try again.");
					} else {
						notice_add("error", "Please choose a valid country.");
					}
				}
			} else {
				notice_add("error", "Please choose a valid country.");
			}
		}
	} else {
		$stamps = Stamp::all(array(
			'select' => 's.*, c.name AS country_name',
			'from' => 'stamps AS s',
			'conditions' => 'sold = 0',
			'joins' => 'LEFT JOIN countries as c ON c.id = s.country_id',
			'order' => 'c.sort_order asc, c.name asc, s.name asc'
		));
		// $stamps = Stamp::all(array("select" => "id, slug, name", "order" => "name asc"));
	}
	$countries = Country::all(array("order" => "sort_order asc, name asc"));
	if($stamp->price == 0) $stamp->price = NULL;
	
	app_include("header");
?>
	<div id="content">
		<? if($action == "edit" || $action == "add"): ?>
			<div id="form">
				<h1><?=ucwords($action)?> Stamp <small><a href="/admin/stamps/">&laquo; Back to Stamps</a></small></h1>
				<? if($action == "edit"): ?>
					<p><a href="/admin/stamps/delete/<?=$stamp->id?>/" class="confirm" data-confirm="Are you really sure you want to delete this stamp?">Delete this stamp</a></p>
				<? endif; ?>
				<?=notices_show()?>
				<?=form_open("edit-stamp")?>
					<div class="stamp-detail">
						<?=form_textbox("id", "ID", $stamp->id, array("control_class" => "long-field"), FORM_DISABLED)?>
						<?=form_textbox("name", "Name", $stamp->name, array("control_class" => "long-field"))?>
						<?=form_textbox("slug", "Slug", $stamp->slug, array("control_class" => "long-field"), FORM_DISABLED)?>
						<?=form_select("country_id", "Country", $stamp->country_id, $countries, array("option_default" => "None selected", "option_id" => "id", "option_label" => "name", "control_class" => "long-field"))?>
						<?=form_textarea("description", "Description", $stamp->description, array("rows" => "8", "cols" => "30"))?>
						<?=form_select("category", "Category", $stamp->category, $GLOBALS['categories'], array("key_same_as_label" => "true", "option_default" => "None Selected"))?>
						<?=form_button("submit", "", "Save", array("control_class" => "button"))?>
						<?=form_textbox("year_issued", "Year", $stamp->year_issued)?>
						<?=form_select("condition_code", "Condition Code", $stamp->condition_code, $GLOBALS['condition_codes'], array("key_same_as_label" => "true", "option_default" => "None Selected"))?>
						<?=form_select("centering", "Centering", $stamp->centering, $GLOBALS['centerings'], array("key_same_as_label" => "true", "option_default" => "None Selected"))?>
						<?=form_textbox("price", "Price", $stamp->price)?>
						<?=form_textbox("cat_num", "Catalog Number", $stamp->cat_num)?>
						<?=form_select("catalog_currency", "Catalog Currency", $stamp->catalog_currency, $GLOBALS['currencies'], array("option_id" => "key", "option_label" => "value"))?>
						<?=form_textbox("catalog_value", "Catalog Value", $stamp->catalog_value)?>
						<?=form_checkbox("sold", "Sold", $stamp->sold, array("class" => "inline-field"))?>
						<?=form_checkbox("active", "Active", $stamp->active, array("class" => "inline-field"))?>
						<?=form_checkbox("certificate", "Certificate?", $stamp->certificate, array("class" => "inline-field"))?>
						<?=form_checkbox("featured", "Featured?", $stamp->featured, array("class" => "inline-field"))?>
						<?=form_checkbox("damaged", "Damaged?", $stamp->damaged, array("class" => "inline-field"))?>
					</div>
					<div class="stamp-image">
						<?=form_file("front_img", "Front Image", array("control_class" => "file-input"))?>
						<? if($stamp->front_img_filename && file_exists(BASE_FOLDER . "/uploads/stamp_images/front/{$stamp->friendly_front_img_filename()}")): ?>
							<img src="/uploads/stamp_images/front/<?=$stamp->friendly_front_img_filename()?>" class="detail-img-large" />
							<?=form_checkbox("delete_front_img", "Delete Existing Front Image?", "", array("class" => "inline-field"))?>
						<? endif; ?>
						<?=form_file("back_img", "Back Image", array("control_class" => "file-input"))?>
						<? if($stamp->back_img_filename && file_exists(BASE_FOLDER . "/uploads/stamp_images/back/{$stamp->friendly_back_img_filename()}")): ?>
							<img src="/uploads/stamp_images/back/<?=$stamp->friendly_back_img_filename()?>" class="detail-img-large" />
							<?=form_checkbox("delete_back_img", "Delete Back Image?", "", array("class" => "inline-field"))?>
						<? endif; ?>
						<div class="cleared"></div>
						<? if($stamp->sold): ?>
							<h3>Order Information</h3>
							<? $item = Order_item::find_by_stamp_id($stamp->id); ?>
							<a href="/admin/orders/edit/<?=$item->order_id?>/" class="admin-link">View/Edit Order</a>
						<? endif; ?>
					</div>
				<?=form_close()?>
			</div>
		<? else: ?>
			<h1>Stamps <small class="back"><a href="/admin/stamps/add/">+ Add Stamp</a></small></h1>
			<?=notices_show()?>
			<? if(count($stamps)): ?>
				<? $stamps = array_split($stamps, 2); ?>
				<ul id="left-list">
					<? foreach($stamps[0] as $stamp): ?>
						<li>
							<input type="checkbox" id="<?=$stamp->id?>" class="active-stamp-checkbox" <?=($stamp->active)?"checked='checked'":"";?> />
							<?=$stamp->simple_formated_stamp();?>
						</li>
					<? endforeach; ?>
				</ul>
				<ul id="right-list">
					<? foreach($stamps[1] as $stamp): ?>
						<li>
							<input type="checkbox" id="<?=$stamp->id?>" class="active-stamp-checkbox" <?=($stamp->active)?"checked='checked'":"";?> />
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