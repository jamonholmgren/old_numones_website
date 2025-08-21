<?
	// meta title |.....................................................................| 70 characters max
	meta("title", "Check Out :: Numones.com - Number One Stamps of the World");
	// meta description |.....................................................................................................................................................| 150 characters max
	meta("description", "Check Out - Number One Stamps of the World.");
?>
<?
	if(segment(0) == "verify" && segment(1) == "FDSkjlfSDmvvAA") { // If Paypal has returned the user successfully
		load_library("paypal");
		load_library("email");

		$paypal_try = "Paypal Attempt " . time();
		$debugging = FALSE;

		if($debugging) email_send(DEBUG_EMAIL, $paypal_try, "Starting." . nl2br(print_r($_POST, true)), EMAIL); // debugging

		$user_id = (int)input_get("user_id");
		$order_id = (int)input_get("order_id");

		$user = user_get_by_id($user_id);
		$order = Order::find_by_id($order_id);

		if($_POST['payment_status'] == "Completed") {
			if($order->user_id == $user_id) {
				if($debugging) {
					email_send(DEBUG_EMAIL, $paypal_try, "Before IPN.", EMAIL); // debugging
					ob_start();
					echo "Starting....";
					error_reporting(E_ALL);
					ini_set("display_errors", "On");
				}
				$ipn_valid = paypal_ipn_valid();
				if($debugging) {
					echo "...ending.";
					$any_errors = ob_get_contents();
					ob_end_clean();
					email_send(DEBUG_EMAIL, $paypal_try, "<p>After IPN, result: " . (($ipn_valid) ? "True" : "False") . "</p><p>Completed Details: {$any_errors}</p>", EMAIL); // debugging
				}
				if($ipn_valid) {
					if($debugging) {
						/****************************************** Catch Exceptions ************************************/
						function temp_exception_handler($e) {
							echo "<pre>Exception Thrown";
							print_r($e);
							$any_errors = ob_get_contents();
							ob_end_clean();
							email_send(DEBUG_EMAIL, $paypal_try, "<p>Thrown Exception. " . $e->getMessage() . "</p><p>Completed Details: {$any_errors}</p>", EMAIL); // debugging
						}
						set_exception_handler('temp_exception_handler');
						/****************************************** Catch Exceptions ************************************/

						ob_start();
						echo "Starting app processing....";
						error_reporting(E_ALL);
						ini_set("display_errors", "On");
					}
					$payment_amount = (float)$_POST['payment_gross'];

					$amount_matches = (str_money($payment_amount) == str_money($order->total));

					$match_warning = "";
					if(!$amount_matches) $match_warning = "The amount they paid may not match the order total -- they paid " . str_money($payment_amount) . " and we expected " . str_money($order->total) . ". ";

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
					}

					$details .= "<p>Shipping: {$order->shipping_method} for " . str_money($order->shipping) . ".</p>";
					$details .= "<p>Insurance: {$order->insurance_method} for " . str_money($order->insurance) . ".</p>";
					$details .= "<p>Total: " . str_money($order->total) . "</p>";
					$details .= "<p><a href='" . BASE_URL . "/admin/orders/edit/" . $order->id ."/'>Review Order " . $order->id ."</a></p>";

					$order->paid_in_full = time();
					$order->placed = time();
					$order->payment_method = "PayPal";
					$order->save();

					email_send(EMAIL, "New Numones.com Order Placed", $message . $details, EMAIL);
					email_send($user['email'], "Numones.com Payment Successful", "<p>Thank you for your recent order! We appreciate your business.</p><h3>Details:</h3>" . $details, EMAIL);
					if($debugging) email_send(DEBUG_EMAIL, $paypal_try, "Somehow, some way, this appeared to work. Wow.", EMAIL); // debugging

					die();
				} else {
					email_send(DEBUG_EMAIL, $paypal_try, "The recent order with Numones failed.</p><p>Details:</p>" .  nl2br(print_r($_POST, true)), EMAIL); // debugging
					email_send($user['email'], "<p>Numones.com Payment Failed", "Sorry, looks like your recent order with us failed. Please contact support at " . BASE_URL . "/contact/. </p>", EMAIL);
					die();
				}
			} else {
				if($debugging) email_send(DEBUG_EMAIL, $paypal_try, "Order user id doesn't match login user id: Order {$order->user_id} User {$user_id}.<br /><hr />" .  nl2br(print_r($_POST, true)), EMAIL);
				die();
			}
		} else {
			// email_send(DEBUG_EMAIL, "Numones debug issue - non-Completed", "Paypal is notifying of a different type of status.<hr />" .  nl2br(print_r($_POST, true)), EMAIL);
			// Probably some refund or something. We'll just die here.
			die();
		}
	}
?>
<? app_include("header"); ?>
<?
	if(!user_logged_in()) redirect("/users/login/?redirect=" . $_SERVER['REQUEST_URI']);
	$order = Order::find_by_user_id_and_placed(user_id(), NULL);
	$profile = user_profile_get(user_id());
	if(!$order->shipping_method || !$profile['shipping_address1']) {
		notice_add("error", "Please choose a Shipping Method and enter a valid shipping address");
		redirect("/cart/");
	}
	if($order) {
		$order->calculate_subtotal();
		$order->calculate_shipping();
		$order->calculate_insurance();
		$order->save();
		$cart_items = Order_item::find_all_by_order_id($order->id);

		$disable_paypal = false;
		foreach($cart_items as $i => $c) {
			$stamp = Stamp::find_by_id($c->stamp_id);
			if($stamp->country->disable_paypal) $disable_paypal = true;
		}
	}
?>
	<div id="content">
		<div class="top">
			<div class="center">
				<div class="heading">Check Out</div>
			</div>
		</div>
		<div class="middle">
			<? if($cart_items): ?>
				<h2>Pay via PayPal</h2>
				<? if(!$disable_paypal): ?>
					<p>
						We utilize Paypal as our payment method. You do not need a Paypal account to complete the purchase.
					</p>
					<ol>
						<li>Click the button at the bottom labeled &quot;Pay securely at Paypal&quot;.</li>
						<li>Choose your payment method.</li>
						<li>Fill out your credit card information in the secure form.</li>
						<li>Complete the purchase.</li>
						<li>Remember to click the "Return to Merchant" button when you are done or your order will not be processed.</li>
					</ol>
					<p>Ready to purchase your <?=(count($cart_items) > 1) ? count($cart_items) . " stamps" : "stamp"?>?</p>
					<form method="post" enctype="multipart/form-data" action="https://www.paypal.com/cgi-bin/wbscr">
						<input type="hidden" name="cmd" value="_cart">
						<input type="hidden" name="upload" value="1">
						<input type="hidden" name="business" value="<?=EMAIL?>">
						<input type="hidden" name="lc" value="US">
						<? foreach($cart_items as $index => $c): ?>
							<? if($order->discount_percent() > 0): ?>
								<? $price = $c->price - ($c->price * $order->discount_percent()); ?>
							<? else: ?>
								<? $price = $c->price; ?>
							<? endif; ?>
							<input type="hidden" name="item_number_<?=$index + 1?>" value="<?=$c->stamp_id?>">
							<input type="hidden" name="item_name_<?=$index + 1?>" value="<?=trim($c->name)?>">
							<input type="hidden" name="amount_<?=$index + 1?>" value="<?=($price)?>">
						<? endforeach; ?>
						<input type="hidden" name="shipping_1" value="<?=$order->shipping + $order->insurance ?>" />
						<input type="hidden" name="currency_code" value="USD">
						<input type="hidden" name="notify_url" value="<?=BASE_URL?>/cart/checkout/verify/FDSkjlfSDmvvAA/?user_id=<?=user_id()?>&order_id=<?=$order->id?>">
						<input type="hidden" name="cancel_return" value="<?=BASE_URL?>/cart/cancel/">
						<input type="hidden" name="no_note" value="0">

						<button type="submit" class="checkout-button">Pay securely at Paypal</button> <a href="/cart/" class="checkout-button-cancel">No thanks -- take me back to my shopping cart.</a>
					</form>
				<? else: ?>
					<div class="notice error">PayPal will not process payments for this item. You may pay via a check drawn on a US bank or some other method. If you would like to purchase the other items via PayPal, return to your cart and remove the stamp, complete your order, and then create a separate order for that stamp.</div>
				<? endif; ?>
				<hr />
				<h2>Other Payment Options</h2>
				<p>Want to pay by mail? Please send payment to:
					<address>
						David Olson<br />
						PO Box 287<br />
						Rindge, NH 03461
					</address>
				</p>
				<p>To mark your order as complete and pending mail payment please click the "Pay by Mail" button below.</p>
				<a href="/cart/pay-by-mail/" class="checkout-button">Pay by Mail</a> <a href="/cart/" class="checkout-button-cancel">No thanks -- take me back to my shopping cart.</a>
			<? else: ?>
				<p>Sorry, you don't appear to have anything in your cart! <a href="/cart/" class="checkout-button-cancel">Return to shopping cart.</a></p>
			<? endif; ?>
		</div>
	</div>
<? app_include("footer"); ?>
