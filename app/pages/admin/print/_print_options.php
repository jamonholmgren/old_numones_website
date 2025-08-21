	<? app_include("header") ?>
		<? $stamps = Stamp::all(array("conditions" => "sold = 0 AND damaged = 0 AND active = 1")); ?>
		<h2>Print Stamps</h2>
		<div class="col-left">
			<h3>By Country:</h3>
			<div class="country-print-container">
				<a href="?country_letter=a">A</a>
				<a href="?country_letter=b">B</a>
				<a href="?country_letter=c">C</a>
				<a href="?country_letter=d">D</a>
				<a href="?country_letter=e">E</a>
				<a href="?country_letter=f">F</a>
				<a href="?country_letter=g">G</a>
				<a href="?country_letter=h">H</a>
				<a href="?country_letter=i">I</a>
				<a href="?country_letter=j">J</a>
				<a href="?country_letter=k">K</a>
				<a href="?country_letter=l">L</a>
				<a href="?country_letter=m">M</a>
				<a href="?country_letter=n">N</a>
				<a href="?country_letter=o">O</a>
				<a href="?country_letter=p">P</a>
				<a href="?country_letter=q">Q</a>
				<a href="?country_letter=r">R</a>
				<a href="?country_letter=s">S</a>
				<a href="?country_letter=t">T</a>
				<a href="?country_letter=u">U</a>
				<a href="?country_letter=v">V</a>
				<a href="?country_letter=w">W</a>
				<a href="?country_letter=x">X</a>
				<a href="?country_letter=y">Y</a>
				<a href="?country_letter=z">Z</a>
				<div class="cleared"></div>
			</div>
			<a href="?print_cover_sheet=true">Print Cover Sheet</a>
		</div>
		<div class="col-right">
			<h3>By ID:</h3>
			<table class="datatable">
				<thead>
					<tr>
						<th></th>
						<th>ID:</th>
						<th>Name:</th>
						<th>Country:</th>
					</tr>
				</thead>
				<tbody>
					<? foreach($stamps as $s): ?>
						<tr>
							<td><input type="checkbox" name="ids[<?=$s->id?>]" data-id="<?=$s->id?>" /></td>
							<td><?=$s->id?></td>
							<td><?=$s->name?></td>
							<td><?=$s->country->name?></td>
						</tr>
					<? endforeach; ?>
				</tbody>
			</table>
			<div class="cleared"></div>
			<form action="" method="get" id="print-by-id">
				<label for="print_cover_sheet">Print Cover Sheet</label>
				<input type="checkbox" name="print_cover_sheet" />
				<input type="submit" value="Print" />
			</form>
		</div>
	<? app_include("footer") ?>
