<? app_include("header-plain"); ?>
<?
	if(!user_logged_in()) redirect("/users/login/?redirect=" . $_SERVER['REQUEST_URI']);
	$order = Order::find_by_user_id_and_placed(user_id(), NULL);
	if($order) {
		// $order->calculate_subtotal();
		// $order->calculate_shipping();
		// $order->save();
		$message = "<p>{$user['display_name']} just placed a new order. {$match_warning} Details:</p><hr />";
		$details = "";
		$cart_items = Order_item::find_all_by_order_id($order->id);
		if($cart_items) {
			foreach($cart_items as $c) {
				$stamp = Stamp::find_by_id($c->stamp_id);
				if($stamp) {
					$details .= "<p>Stamp " . $c->id . ": <a href='" . BASE_URL . "/stamps/" . $stamp->slug . "/' target='_blank'>" . $c->name . "</a> for " . str_money($c->price) . "</p>";

					$stamp->sold = 1;
					$stamp->reserved_until = time();
					$stamp->save();
				}
			}
			$order->payment_method = "Pay By Mail";
			$order->placed = time();
			$order->save();

			$details .= "<p>Shipping: {$order->shipping_method} for " . str_money($order->shipping) . ".</p>";
			$details .= "<p>Insurance {$order->insurance_method} for " . str_money($order->insurance) . ".</p>";
			$details .= "<p>Total: " . str_money($order->total) . "</p>";
			$details .= "<p><a href='" . BASE_URL . "/admin/orders/edit/" . $order->id ."/'>Review Order " . $order->id ."</a></p>";

			email_send(EMAIL, "New Numones.com Order Placed", $message . $details, EMAIL);

		}
	}
?>
	<? if($cart_items): ?>
		<h2 class="notice success">Order Placed. Please mail your payment as soon as possible. Please <a href="#" onClick="window.print()" class="button">print this page</a> for your records.</h2>
		<div id="content">
			<div class="top">
				<div class="center">
					<div class="heading">Receipt</div>
				</div>
			</div>
			<div class="middle">
				<p>Make payment to: <br />
					<address>
						David Olson<br />
						PO Box 287<br />
						Rindge, NH 03461
					</address>
				</p>
				<p></p>
				<table class="cart">
					<thead>
						<th>Name: </th>
						<th>Image: </th>
						<th>Price: </th>
					</thead>
					<tbody>
						<? foreach($cart_items as $item): ?>
							<? $cart_stamp = Stamp::find_by_id($item->stamp_id); ?>
							<? if($cart_stamp && $cart_stamp->sold == 1): ?>
								<tr class="even">
									<td><a href="/stamps/<?=$cart_stamp->slug?>/"><?=$cart_stamp->name?></a></td>
									<td><a href="/stamps/<?=$cart_stamp->slug?>/"><img src="/uploads/stamp_images/front/<?=$cart_stamp->friendly_front_img_filename()?>" width="75px" /></a></td>
									<td><?=str_money($cart_stamp->price)?></td>
								</tr>
							<? endif; ?>
						<? endforeach; ?>
					</tbody>
				</table>
				<p>
					<strong>Sub-Total:</strong> <?=str_money($order->calculate_subtotal())?><br />
					<strong>Shipping:</strong> <?=str_money($order->calculate_shipping())?><br />
					<strong>Insurance:</strong> <?=str_money($order->calculate_insurance())?><br />
					<strong>Discount:</strong> <?=str_money($order->calculate_discount())?><br />
					<strong>Order Total: </strong><?=str_money($order->calculate_total())?>
				</p>
			</div>
		</div>
	<? else: ?>
		<p class="notice error">There are no items in your cart. Please add an item to your cart before attempting to complete your order.</p>
		<a href="/">&lt; Go back</a>
	<? endif; ?>
<? app_include("footer-plain"); ?>
