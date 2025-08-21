<?
	if(!function_exists("app_stamp_count_rounded")) {
		function app_stamp_count_rounded() {
			if(!session_isset("stamp_count_rounded")) {
				$stamp_count = Stamp::count(array("conditions" => "sold = 0"));;
				$stamp_count = round($stamp_count, -2, PHP_ROUND_HALF_DOWN);
				session("stamp_count_rounded", $stamp_count);
			}
			return session("stamp_count_rounded");
		}
	}
?>