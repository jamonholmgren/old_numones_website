<?
	load_library("security");
	if(!security_check()) redirect("/cart/");

	$user_id = input_post("user_id");
	$order_id = input_post("order_id");

	load_library("users");

	$user = user_get_by_id($user_id);
	$profile = user_profile($user_id);
	$order = Order::find($order_id);

	if($order->shipping_method && $order->insurance_method && $profile['shipping_address1'] && $profile['shipping_city']) {
		echo "true";
	} else {
		echo "false";
	}
?>
