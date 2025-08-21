<?php

	load_library("security");
	
	if(security_check()) {
		$stamp_ids = (array)input_get("stamps");
		
		foreach($stamp_ids as $country_sort_order => $s_id) {
			$stamp = Stamp::find_by_id($s_id);
			$stamp->country_sort_order = $country_sort_order;
			$stamp->save();
			unset($stamp);
		}
	}
?>
true