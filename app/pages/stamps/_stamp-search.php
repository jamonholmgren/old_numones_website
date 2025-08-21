<?
	if($_GET['search'] || $_GET['damaged'] || $_GET['certificate'] || $_GET['sold']) {
		if(strlen(input_get("search")) > 0) {
			$search_array = explode(" ", addslashes(trim(input_get('search'))));
			if(array_count($search_array) > 0) {
				$conditions = "(";
				foreach($search_array as $search) {
					$conditions .= "(s.name LIKE '%{$search}%' OR (s.year_issued = '{$search}' AND '{$search}' > 1000) OR s.description LIKE '%{$search}%' OR (s.id = '{$search}' AND '{$search}' > 1)) AND";
				}
				$conditions = rtrim($conditions, " AND");
				$conditions .= ")";
			} else {
				$conditions = "(1 = 2)"; // don't show anything
			}
		} else {
			$conditions = "(1 = 1)";
		}
		
		if($_GET['damaged'] == "on") {
			$conditions .= " AND s.damaged = 1";
		} else {
			$conditions .= " AND s.damaged = 0";
		}
		if($_GET['certificate'] == "on") $conditions .= " AND s.certificate = 1";
		if($_GET['sold'] == "on" && user_is_admin()) {
			$conditions .= " AND s.sold = 1";
		} else {
			$conditions .= " AND s.sold = 0";
		}
		$conditions .= " AND active = 1";
		
		load_library("pager");
		
		$pager_limit_string = "16|32|128";
		
		$stamps = Stamp::all(array(
			'select' => 's.*, c.name AS country_name',
			'from' => 'stamps AS s',
			'joins' => 'LEFT JOIN countries as c ON c.id = s.country_id',
			'conditions' => $conditions,
			'limit' => pager_page_size($pager_limit_string), 'offset' => pager_offset(1, $pager_limit_string),
			'order' => 'c.name asc, s.name asc'
		));
		$stamp_total_count = Stamp::count(array('from' => 'stamps AS s', 'conditions' => $conditions));
		// echo "<pre>" . Stamp::table()->last_sql . "</pre>"; // show query for debugging
	}
?>
<div id="content">
	<div class="top">
		<div class="center">
			<div class="heading">
				Search Stamps <?=(count($stamps)) ? '<small class="back"><a href="/stamps/search/">&laquo;Back to Search</a></small>' : ""; ?>
				<p class="search">Click on any stamp image to enlarge and show details</p>
			</div>
		</div>
	</div>
	<div class="middle">
		<div class="search">
			<form action="/stamps/" method="get">
				<div class="form-left">
					<input type="text" name="search" class="search-input" placeholder="Search" value="<?=input_get("search")?>" />
				</div>
				<div class="form-right">
					<button type="submit" name="submit" class="button">Search</button>
				</div>
				<div class="cleared"></div>
				<div class="checkboxes">
					<input type="checkbox" name="damaged" id="damaged" class="search-checkbox" <?=($_GET['damaged']) ? "checked='checked'" : "" ?>  />
					<label for="damaged" class="search-checkbox">Damaged</label>
					<input type="checkbox" name="certificate" id="certificate" class="search-checkbox" <?=($_GET['certificate']) ? "checked='checked'" : "" ?> />
					<label for="certificate" class="search-checkbox">Certificate</label>
					<? if(user_is_admin()): ?>
						<input type="checkbox" name="sold" id="sold" class="search-checkbox" <?=($_GET['sold']) ? "checked='checked'" : "" ?> />
						<label for="sold" class="search-checkbox">Sold</label>
					<? endif; ?>
				</div>
			</form>
		</div>
		<? if($_GET['sold'] == "on"): ?>
			
		<? endif; ?>
		<? if($stamp_total_count > 0): ?>
			<?=pager($stamp_total_count, TRUE, $pager_limit_string)?>
			<? foreach($stamps as $stamp): ?>
				<?=$stamp->formatted_stamp($_GET['sold']);?>
			<? endforeach; ?>
			<div class="cleared"></div>
			<? if($_GET['damaged'] != "on"): ?>
				<p class="error">Damaged stamps are excluded from this page. Please visit the <a href="/stamps/?damaged=on">Damaged Stamps</a> page to see our damaged and discounted stamps.</p>
			<? endif; ?>
			<?=pager($stamp_total_count, TRUE, $pager_limit_string)?>
		<? elseif(!$_GET['search'] && !$_GET['damaged'] && !$_GET['certificate'] && !$_GET['sold']): ?>
			<? // do nothing ?>
		<? else: ?>
			<p class="error">Sorry, no stamps found</p>
		<? endif; ?>
	</div>	
</div>