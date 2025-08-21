<?
	// meta title |.....................................................................| 70 characters max
	meta("title", "Numones.com - Number One Stamps of the World");
	// meta description |.....................................................................................................................................................| 150 characters max
	meta("description", "Welcome to our website!");

	if(!user_is_admin()) redirect("/users/login/?redirect=" . $_SERVER['REQUEST_URI']);

	$action = segment(0);
	$id = segment(1);
	if($action == "edit") { //////////////////////////// Edit
		$order = Order::find_by_id($id);
		$cart_items = Order_item::find_all_by_order_id($order->id);

		if(!$order->placed) $disabled = FORM_DISABLED;

		if(form_posted("manage-order")) {
			if(form_validate("canceled")) $order->canceled = strtotime(form_validate("canceled"));
			if($order->canceled > 0) {
				foreach($cart_items as $item) {
					$stamp = Stamp::find_by_id($item->stamp_id);
					$stamp->sold = 0;
					$stamp->reserved_until = time();
					$stamp->save();
				}
			}
			if(form_validate_checkbox("placed", time(), 0)) { // Manually mark order as placed.
				$order->placed = form_validate_checkbox("placed", time(), 0);
				foreach($cart_items as $item) { // Mark stamps in order as sold
					$stamp = Stamp::find_by_id($item->stamp_id);
					$stamp->sold = 1;
					$stamp->save();
				}
			}
			$order->paid_in_full = strtotime(form_validate("paid_in_full"));
			$order->shipped = strtotime(form_validate("shipped"));
			$order->save();
		}
	} elseif($action == "delete") { ////////////////// Delete
		$order = Order::find_by_id($id);
		$delete_cart_items = Order_item::find_all_by_order_id($order->id);
		foreach($delete_cart_items as $item) {
			$stamp = Stamp::find($item->stamp_id);
			$stamp->reserved_until = time();
			$stamp->save();
		}
		$order->delete();
		redirect("/admin/orders/");
	} else { ///////////////////////////////////////// List
		$start = strtotime("-30 days");
		$end = time();
		if(input_get("start")) $start = max(strtotime(input_get("start")), strtotime("1/1/2000"));
		if(input_get("end")) $end = max(strtotime(input_get("end")), $start);
		$orders = Order::all(array("conditions" => "placed >= {$start} AND placed <= {$end}"));
	}
?>
<? app_include("header"); ?>
	<div id="content">
		<div class="top">
			<div class="center">
				<div class="heading">Orders <?=($action=="edit")?'<small><a href="/admin/orders/">&laquo; Back to Orders</a></small>': "<small class='back'><a href='/admin/'>&laquo; Back to Admin</a></small>"?></div>
			</div>
		</div>
		<div class="middle">
			<? if($action == "edit"): /************************ Edit *************************/ ?>
				<? if(count($cart_items) > 0): ?>
					<div class="cart-left">
						<p>
							<strong>Client Name: </strong><?=user_display_name($order->user_id)?><br />
							<strong>Last Updated: </strong><?=$order->updated_at->format("n/j/Y")?><br />
							<strong>Payment Method: </strong><?=$order->payment_method?>
						</p>
					</div>
					<div class="cart-right">
						<p>
							<strong>Order Date: </strong><?=($order->placed) ? date("n/j/Y", $order->placed) : "Shopping Cart - Not Placed"; ?><br />
							<strong>Paid in Full: </strong><?=($order->paid_in_full) ? "Yes" : "No"?><br />
							<strong>Ship Date: </strong><?=($order->shipped) ? date("n/j/Y", $order->shipped) : "Not shipped yet"; ?>
						</p>
					</div>
					<table class="cart">
						<thead>
							<th>ID: </th>
							<th>Name: </th>
							<th>Description: </th>
							<th>Image: </th>
							<th>Price: </th>
						</thead>
						<tbody>
							<? foreach($cart_items as $item): ?>
								<? $cart_stamp = Stamp::find_by_id($item->stamp_id); ?>
								<? if($cart_stamp): ?>
									<tr class="even">
										<td><?=$cart_stamp->id?></td>
										<td><a href="/stamps/<?=$cart_stamp->slug?>/"><?=$cart_stamp->name?></a></td>
										<td><?=$cart_stamp->description?></td>
										<td><a href="/stamps/<?=$cart_stamp->slug?>/"><img src="/uploads/stamp_images/front/<?=$cart_stamp->friendly_front_img_filename()?>" width="75px" /></a></td>
										<td><?=str_money($cart_stamp->price)?></td>
									</tr>
								<? endif; ?>
							<? endforeach; ?>
						</tbody>
					</table>
					<div class="cart-total">
						<div class="cart-left" id="form">
							<? $profile = user_profile($order->user_id); ?>
							<table>
								<tr><td>Address:</td><td><?=$profile['shipping_address1']?></td></tr>
								<tr><td>Address2: </td><td><?=$profile['shipping_address2']?></td></tr>
								<tr><td>City: </td><td><?=$profile['shipping_city']?></td></tr>
								<tr><td>State: </td><td><?=$profile['shipping_state']?></td></tr>
								<tr><td>Zip Code: </td><td><?=$profile['shipping_zip']?></td></tr>
								<tr><td>Country: </td><td><?=$profile['shipping_country']?></td></tr>
								<tr><td>Shipping Method: </td><td><?=$order->shipping_method?></td></tr>
							</table>
						</div>
						<div class="cart-right">
							<span align="right"><b>Sub-Total:</b> <?=str_money($order->sub_total)?></span><br />
							<span align="right"><b>Shipping:</b> <?=str_money($order->shipping)?></span><br />
							<span align="right"><b>Insurance:</b> <?=str_money($order->insurance)?></span><br />
							<span align="right"><b>Total:</b> <?=str_money(($order->shipping + $order->insurance + $order->sub_total))?></span>
							<hr />
							<div id="form">
								<? if($disabled): ?>
									<p class="error">Sorry, you can't make changes to this order until it is placed.</p>
								<? endif; ?>
								<?=form_open("manage-order")?>
									<?
										if($order->canceled) $canceled = date("n/j/Y", $order->canceled);
										if($order->paid_in_full) $paid_in_full = date("n/j/Y", $order->paid_in_full);
										if($order->shipped) $shipped = date("n/j/Y", $order->shipped);
									?>
									<?
										if(!$order->placed) {
											echo form_checkbox("placed", "Manually mark as placed");
										}
									?>
									<?=form_textbox("canceled", "Canceled", $canceled, array("control_class" => "datepicker"), $disabled)?>
									<?=form_textbox("paid_in_full", "Paid In Full", $paid_in_full, array("control_class" => "datepicker"), ($paid_in_full) ? $disabled : FORM_ENABLED)?>
									<?=form_textbox("shipped", "Shipped", $shipped, array("control_class" => "datepicker"), $disabled)?>
									<?=form_button("submit", "", "Save", array("control_class" => "button"))?>
								<?=form_close()?>
							</div>
						</div>
					</div>
				<? else: ?>
					<p class="error">This order is empty or does not exist</p>
				<? endif; ?>

			<? else: /*********************************** ORDERS LIST *********************************/ ?>
					<form action="/admin/orders/" method="get">
						<input type="text" value="<?=date("n/j/Y", $start)?>" name="start" class="datepicker" />
						<input type="text" value="<?=date("n/j/Y", $end)?>" name="end" class="datepicker" />
						<button type="submit" class="button">Filter</button>
					</form>
				<hr>
				<? if($orders): ?>
					<table class="cart">
						<thead>
							<th>User Name: </th>
							<th>Order Price: </th>
							<th>Order Date: </th>
							<th>Payment Method</th>
							<th>Action: </th>
						</thead>
						<tbody>
							<? foreach($orders as $order): ?>
								<? if(!$order->canceled): ?>
									<tr>
										<td><a href="/admin/orders/edit/<?=$order->id?>/"><?=user_display_name($order->user_id)?></a></td>
										<td><?=str_money($order->total)?></td>
										<td><?=date("n/j/Y", $order->placed)?></td>
										<td><?=$order->payment_method?></td>
										<td><a href="/admin/orders/delete/<?=$order->id?>/"  class="confirm" data-confirm="Are you really sure you want to delete this order?">Delete</a></td>
									</tr>
								<? endif; ?>
								<? /*$order_items = Order_item::find_all_by_order_id($order->id); ?>
								<? if($order_items): ?>
									<tr>
										<td colspan="3">
											<ul>
												<li>Items:
													<ul>
														<? foreach($order_items as $item): ?>
															<li><?=$item->name?> - <?=$item->description?> - <?=str_money($item->price)?></li>
														<? endforeach; ?>
													</ul>
												</li>
											</ul>
										</td>
									</tr>
								<? endif; */?>
							<? endforeach; ?>
						</tbody>
					</table>
				<? else: ?>
					<p>No recent orders found in the specified time period.</p>
				<? endif; ?>
				<? /******************************************  SHOPPING CARTS  **********************************************/ ?>
				<? $carts =  Order::all(array("conditions" => "placed IS NULL")); ?>
				<h1>Shopping Carts</h1>
				<? if($carts): ?>

					<table class="cart">
						<thead>
							<th>User Name: </th>
							<th>Cart Price: </th>
							<th>Cart Updated Date: </th>
							<th>Action: </th>
						</thead>
						<tbody>
							<? foreach($carts as $cart): ?>
								<? $cart_items = Order_item::find_all_by_order_id($cart->id); ?>
									<? if($cart_items): ?>
										<tr>
											<td><a href="/admin/orders/edit/<?=$cart->id?>/"><?=user_display_name($cart->user_id)?></a></td>
											<td><?=str_money($cart->total)?></td>
											<td><?=$order->updated_at->format("n/j/Y")?></td>
											<td><a href="/admin/orders/delete/<?=$cart->id?>/"  class="confirm" data-confirm="Are you really sure you want to delete this order?">Delete</a></td>
										</tr>
										<!--tr>
											<td colspan="3">
												<ul>
													<li>Items:
														<ul>
															<? foreach($cart_items as $item): ?>
																<li><?=$item->name?> - <?=$item->description?> - <?=str_money($item->price)?></li>
															<? endforeach; ?>
														</ul>
													</li>
												</ul>
											</td>
										</tr-->
									<? endif; ?>
								</li>
							<? endforeach; ?>
						</tbody>
					</table>
				<? else: ?>
					<p>No recent carts found in the specified time period.</p>
				<? endif; ?>
				<? /**********************************  CANCELED ORDERS  ********************************************/ ?>
				<? $canceled_orders = Order::all(array("conditions" => "canceled IS NOT NULL AND ((placed >= {$start} AND placed <= {$end}) OR (canceled >= {$start} AND canceled <= {$end}))")); ?>
				<? if($canceled_orders): ?>
					<h1>Canceled Orders</h1>
					<table class="cart">
						<thead>
							<th>User Name: </th>
							<th>Order Price: </th>
							<th>Order Canceled Date: </th>
							<th>Action: </th>
						</thead>
						<tbody>
							<? foreach($canceled_orders as $order): ?>
								<? $canceled_items = Order_item::find_all_by_order_id($order->id); ?>
									<? if($canceled_items): ?>
										<tr>
											<td><a href="/admin/orders/edit/<?=$order->id?>/"><?=user_display_name($order->user_id)?></a></td>
											<td><?=str_money($order->total)?></td>
											<td><?=date("n/j/Y", $order->canceled)?></td>
											<td><a href="/admin/orders/delete/<?=$order->id?>/"  class="confirm" data-confirm="Are you really sure you want to delete this order?">Delete</a></td>
										</tr>
										<!--tr>
											<td colspan="3">
												<ul>
													<li>Items:
														<ul>
															<? foreach($canceled_items as $item): ?>
																<li><?=$item->name?> - <?=$item->description?> - <?=str_money($item->price)?></li>
															<? endforeach; ?>
														</ul>
													</li>
												</ul>
											</td>
										</tr-->
									<? endif; ?>
								</li>
							<? endforeach; ?>
						</tbody>
					</table>
				<? endif; ?>
			<? endif; ?>
		</div>
	</div>
<? app_include("footer"); ?>
