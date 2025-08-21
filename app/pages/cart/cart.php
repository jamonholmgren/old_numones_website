<?
	// meta title |.....................................................................| 70 characters max
	meta("title", "Cart - Number One Stamps of the World");
	// meta description |.....................................................................................................................................................| 150 characters max
	meta("description", "Shopping Cart - Number One Stamps of the World.");

	load_library(array("form"));

	$action = segment(0);
	$id = segment(1);

	if(!user_logged_in()) redirect("/users/login/?redirect=" . $_SERVER['REQUEST_URI']);

	if($action == "in_usa") {
		user_profile_update(user_id(), array("in_usa" => 1));
		redirect("/cart/");
	} elseif($action == "not_in_usa") {
		user_profile_update(user_id(), array("in_usa" => 0));
		redirect("/cart/");
	} elseif($action == "add") {
		// If there's a current order, use that. Current orders are those that are not placed.
		$order = Order::find_by_user_id_and_placed(user_id(), NULL);
		if(!$order) {
			// No order, so create one.
			$order = new Order();
			$order->user_id = user_id();
			$order->save();
		}

		// Make sure the stamp exists.
		$stamp = Stamp::find_by_id($id);
		if($stamp) {
			if($stamp->sold == 0 && $stamp->reserved_until < time()) {
				$stamp->reserved_until = strtotime("+3 days");
				$stamp->save();

				// Verify that the item isn't already added.
				$cart_item = Order_item::find_by_order_id_and_stamp_id($order->id, $stamp->id);
				if(!$cart_item) {
					$cart_item = new Order_item();
					$cart_item->order_id = $order->id;
					$cart_item->stamp_id = $stamp->id;
					$cart_item->price = $stamp->price;
					$cart_item->name = $stamp->name . " - " . $stamp->description;
					$cart_item->save();

					// TODO: Instead of doing this, call a function that totals the cart_items in that order.
					$order->sub_total = $order->sub_total + $cart_item->price;
					$order->save();

					notice_add("success", "Added item to your cart. You may continue shopping or check out.");
				} else {
					notice_add("error", "You have already added this stamp to your cart.");
				}
			} else {
				if($stamp->sold) {
					notice_add("error", "That stamp has already been sold.");
				} else {
					notice_add("error", "That stamp has been reserved and will be available after " . date("n/j/Y", $stamp->reserved_until) . ".");
				}
			}
		} else {
			notice_add("error", "That stamp doesn't exist.");
		}
		redirect("/cart/"); // Now refresh
	} elseif($action == "remove") {
		$order = Order::find_by_user_id_and_placed(user_id(), NULL);
		if($id == "all") {
			$cart_items = Order_item::find_all_by_order_id($order->id);
		} else {
			$cart_item = Order_item::find_by_id($id);
		}
		if(($order && $cart_item) || ($order && $cart_items)) {
			// TODO: just run $order->update_sub_total()
			$order->calculate_subtotal();
			$order->save();
			if($cart_items) {
				foreach($cart_items as $cart_item) {
					$cart_item->delete();
					// mark item as available
					$stamp = Stamp::find_by_id($cart_item->stamp_id);
					if($stamp) {
						$stamp->reserved_until = time();
						$stamp->save();
					}
				}
			} else {
				$cart_item->delete();

				// mark item as available
				$stamp = Stamp::find_by_id($cart_item->stamp_id);
				if($stamp) {
					$stamp->reserved_until = time();
					$stamp->save();
				}
			}

			notice_add("success", "Removed item from your cart.");
		}

		redirect("/cart/");
	} else {
		// List items in the current cart
		$order = Order::find_by_user_id_and_placed(user_id(), NULL);

		if($order) {
			if(form_posted("shipping")) {
				$profile_array = array(
					"shipping_address1" => form_validate("shipping_address1"),
					"shipping_address2" => form_validate("shipping_address2"),
					"shipping_city" => form_validate("shipping_city"),
					"shipping_state" => form_validate("shipping_state"),
					"shipping_zip" => form_validate("shipping_zip"),
					"shipping_country" => form_validate("shipping_country"),
				);
				if($profile_array['shipping_address1'] && $profile_array['shipping_city'] && $profile_array['shipping_state'] && $profile_array['shipping_zip'] && $profile_array['shipping_country']) {
					user_profile_update(user_id(), $profile_array);
					$order->shipping_method = form_validate("shipping_method");
					$order->insurance_method = form_validate("insurance_method");
					$order->insurance = $order->calculate_insurance();
					notice_add("success", "Updated Shipping Information.");
				} else {
					notice_add("error", "Some required fields were left blank. Fill out all required fields and try again.");
				}
			}
			$order->insurance_method = form_validate("insurance_method");
			$order->calculate_insurance();
			$order->calculate_total();
			$order->save();

			$cart_items = Order_item::find_all_by_order_id($order->id);
			// $order->shipping_options();
		}
	}

	$shipping_options = $order->shipping_options();
	$insurance_options = $order->insurance_options();
?>
<? app_include("header"); ?>
	<? if($action == "" || $action == "list"): ?>
		<div id="content">
			<div class="top">
				<div class="center">
					<div class="heading">Shopping Cart</div>
				</div>
			</div>
			<div class="middle">
				<?=notices_show()?>
				<? if(count($cart_items) > 0): ?>
					<table class="cart">
						<thead>
							<th>Name: </th>
							<th>Image: </th>
							<th>Price: </th>
							<th>Actions: </th>
						</thead>
						<tbody>
							<? foreach($cart_items as $item): ?>
								<? $cart_stamp = Stamp::find_by_id($item->stamp_id); ?>
								<? if($cart_stamp && $cart_stamp->sold == 0): ?>
									<tr class="even">
										<td>
											<a href="/stamps/<?=$cart_stamp->slug?>/"><?=$cart_stamp->name?></a>
											<? if($cart_stamp->country->disable_paypal): ?>
												<div class="notice error">PayPal will not process payments for this item. You may pay via a check drawn on a US bank or some other method.</div>
											<? endif; ?>
										</td>
										<td><a href="/stamps/<?=$cart_stamp->slug?>/"><img src="/uploads/stamp_images/front/<?=$cart_stamp->friendly_front_img_filename()?>" width="75px" /></a></td>
										<td><?=str_money($cart_stamp->price)?></td>
										<td><a href="/cart/remove/<?=$item->id?>/" class="confirm" data-confirm="Are you sure you want to remove this stamp?">Remove</a></td>
									</tr>
								<? else: $cart_stamp->delete(); // Stamp doesn't exist or is already sold, so remove it from the cart ?>
								<? endif; ?>
							<? endforeach; ?>
						</tbody>
					</table>
					<div class="cart-total">
						<div class="cart-left" id="form">
							<?=form_open("shipping")?>
								<? $profile = user_profile(); ?>
								<?=form_textbox("shipping_address1", "Shipping Address: ", $profile['shipping_address1'], array("required" => "This field is required"))?>
								<?=form_textbox("shipping_address2", "Shipping Address2: ", $profile['shipping_address2'])?>
								<?=form_textbox("shipping_city", "Shipping City: ", $profile['shipping_city'], array("required" => "This field is required"))?>
								<?=form_textbox("shipping_state", "Shipping State: ", $profile['shipping_state'], array("required" => "This field is required"))?>
								<?=form_textbox("shipping_zip", "Shipping Zip/Postal Code: ", $profile['shipping_zip'], array("required" => "This field is required"))?>
								<?=form_textbox("shipping_country", "Shipping Country: ", $profile['shipping_country'], array("required" => "This field is required"))?>
								<?if($shipping_options): ?>
									<?=form_select("shipping_method", "Shipping Method: ", $order->shipping_method, $shipping_options, array("option_label" => array("name", " ($", "value", ")"), "option_id" => "name", "option_default" => "Not Selected", "required" => "This field is required"))?>
								<? else: ?>
									<?=form_select("shipping_method", "Shipping Method: ", $order->shipping_method, $shipping_options, array("option_label" => array("name", " ($", "value", ")"), "option_id" => "name", "option_default" => "Save Shipping Info to see Methods & Pricing"))?>
								<? endif; ?>
								<?if($insurance_options): ?>
									<?=form_select("insurance_method", "Insured Mail: ", $order->insurance_method, $insurance_options, array("option_label" => array("name", " ($", "value", ")"), "option_id" => "name", "option_default" => "Not Selected", "required" => "This field is required"))?>
								<? else: ?>
									<?=form_select("insurance_method", "Insured Mail: ", $order->insurance_method, $insurance_options, array("option_label" => array("name", " ($", "value", ")"), "option_id" => "name", "option_default" => "Save Shipping Info to see Methods & Pricing"))?>
								<? endif;?>
								<span class="is-form-dirty" data-dirty-form="false"></span>
								<?=form_button("submit", "", "Save Shipping Info", array("control_class" => "button"))?>
							<?=form_close()?>
						</div>
						<div class="cart-right">
							<span align="right"><b>Sub-Total:</b> <?=str_money($order->calculate_subtotal())?></span><br />
							<span align="right"><b>Shipping:</b> <?=str_money($order->calculate_shipping())?></span><br />
							<span align="right"><b>Insurance:</b> <?=str_money($order->calculate_insurance())?></span><br />
							<span align="right"><b>Discount:</b> <?=str_money($order->calculate_discount())?></span><br />
							<span align="right"><b>Total:</b> <?=str_money($order->calculate_total())?></span>
						</div>
					</div>
					<div class="buttons">
						<table>
							<tbody>
								<tr>
									<td align="left"><a class="button" href="/"><span>Continue Shopping</span></a></td>
									<td align="center"><a class="button confirm" href="/cart/remove/all/" data-confirm="Are you sure you want to remove all stamps?"><span>Remove All</span></a></td>
									<td align="right">
										<a class="button checkout" href="/cart/checkout/" data-user_id="<?=user_id()?>" data-order_id="<?=$order->id?>"><span>Check Out</span></a>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
				<? else: ?>
					<p>Sorry, you don't have any items in your cart.</p>
				<? endif; ?>
			</div>
		</div>
	<? endif; ?>
<? app_include("footer"); ?>
