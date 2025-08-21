<?
	if(user_is_admin()) {
		$id = input_get("id");
		$status = input_get("val");
		$stamp = Stamp::find_by_id($id);
		$stamp->active = $status;
		echo $stamp->save();
	}
?>