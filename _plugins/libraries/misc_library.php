<?
	function str_money($mixed, $thousands = "", $symbol = "$") {
		$mixed = (float)$mixed;
		if(!$symbol) $symbol = "$";
		return $symbol . number_format($mixed, 2, ".", $thousands);
	}
?>