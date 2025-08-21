<!DOCTYPE html>
<html lang="en" class="no-js">
	<head>
		<? register_css("style", "style/stamp.css", "all", 1); ?>
		<? register_css("print", "style/print.css", "print", 2); ?>
		<? head_hook(); ?>
	</head>
	<body>
		<div class="print-invisible"><a href="/admin/print/">Back</a></div>
		<? $stamps = array(); ?>
		<? if(input_get("ids")): ?>
			<? if(is_array(input_get("ids"))): ?>
				<? foreach(input_get("ids") as $k => $v): ?>
					<? $stamps = array_merge($stamps, array(Stamp::find_by_id($k, array("conditions" => "sold = 0 AND damaged = 0 AND active = 1")))); ?>
				<? endforeach; ?>
			<? else: ?>
				<? $stamps = Stamp::all(array("conditions" => array("id IN (?) AND sold = 0 AND damaged = 0 AND active = 1", array(input_get("ids"))))); ?>
			<? endif; ?>
		<? elseif(input_get("country_letter")): ?>
			<? $countries = Country::all(array("conditions" => "name LIKE '" . input_get("country_letter") . "%'")); ?>
			<? foreach($countries as $c): ?>
				<? $stamps = array_merge($stamps, Stamp::find_all_by_country_id($c->id, array("conditions" => array("sold = 0 AND damaged = 0 AND active = 1")))); ?>
			<? endforeach;?>
		<? endif; ?>
		<? $i = 1; ?>
		<? if(input_get("print_cover_sheet")): ?>
			<div class="cover-page">
				<h2>NumOnes.com</h2>
				<h3>Number Ones of the World &mdash; David Olson</h3>
			</div>
			<div class="cleared"></div>
			<div class="page-break"></div>
		<? endif; ?>
		<? if(is_array(array_first($stamps)) || is_object(array_first($stamps))): ?>
			<? foreach($stamps as $s): ?>
				<? if(!$s->sold && !$s->damaged && $s->active): ?>
					<? if($i == 1): ?><div class="print-row"><? endif; ?>
					<?=$s->printable_stamp();?>
					<? if($i % 4 == 0 && $i != 0): ?>
						</div>
						<div class="cleared"></div>
						<div class="print-row">
					<? endif; ?>
					<? if($i % 12 == 0 && $i != 0): ?>
						<div class="page-break"></div>
					<? endif; ?>
					<? $i++; ?>
				<? endif; ?>
			<? endforeach; ?>
		<? else: ?>
			<p class="print-invisible">Couldn't find any of your selected stamps</p>
		<? endif; ?>
	</body>
</html>
