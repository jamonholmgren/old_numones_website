<?
	class Order extends ActiveRecord\Model {
		function calculate_subtotal() {
			$cart_items = Order_item::find_all_by_order_id($this->id);
			$this->sub_total = 0;
			if($cart_items) {
				foreach($cart_items as $c) {
					$this->sub_total = $this->sub_total + $c->price;
				}
			}
			return $this->sub_total;
		}
		function shipping_options() {
			$this->calculate_subtotal();
			if($this->sub_total == 0) return array("N/A" => 0.00);

			$user_profile = user_profile();
			switch(strtolower($user_profile['shipping_country'])) {
				case "us":
				case "usa":
				case "united states":
				case "united states of america":
					if($this->sub_total >= 25.00) {
						$shipping['First Class'] = array("name" => "First Class", "value" => number_format(0.00, 2));
					} else {
						$shipping['First Class'] = array("name" => "First Class", "value" => number_format(1.00, 2));
					}
					break;
				default:
					if($this->sub_total >= 50.00) {
						$shipping['First Class'] = array("name" => "First Class", "value" => number_format(0.00, 2));
						$shipping['Registered'] = array("name" => "Registered", "value" => number_format(16.00, 2));
					} else {
						$shipping['First Class'] = array("name" => "First Class", "value" => number_format(3.00, 2));
						$shipping['Registered'] = array("name" => "Registered", "value" => number_format(16.00, 2));
					}
			}
			return $shipping;
		}
		function insurance_options() {
			$this->calculate_subtotal();
			if($this->sub_total == 0) return array("N/A" => 0.00);

			$user_profile = user_profile();
			// TODO: Refactor this switch statement along with shipping_option above
			switch(strtolower($user_profile['shipping_country'])) {
				case "us":
				case "usa":
				case "united states":
				case "united states of america":
					$usa_insurance = $this->sub_total * 0.02; // 2%
					$insurance['Not Insured'] = array("name" => "Not Insured", "value" => number_format(0, 2));
					$insurance['USA Insured Mail - 2% Sub-Total'] = array("name" => "USA Insured Mail - 2% Sub-Total", "value" => number_format($usa_insurance, 2));
					break;
				default:
					$internation_insurance = $this->sub_total * 0.03; // 3%
					$insurance['Not Insured'] = array("name" => "Not Insured", "value" => number_format(0, 2));
					$insurance['International Insured Mail - 3% Sub-Total'] = array("name" => "International Insured Mail - 3% Sub-Total", "value" => number_format($internation_insurance, 2));
			}
			return $insurance;
		}
		function calculate_shipping() {
			$options = $this->shipping_options();
			if(isset($options[$this->shipping_method])) {
				$this->shipping = $options[$this->shipping_method]["value"];
			} else {
				$this->shipping = 0;
			}
			return $this->shipping;
		}

		function calculate_insurance() {
			$options = $this->insurance_options();
			if(isset($options[$this->insurance_method])) {
				$this->insurance = $options[$this->insurance_method]["value"];
			} else {
				$this->insurance = 0;
			}
			return $this->insurance;
		}

		function calculate_discount() {
			if($this->discount_percent() != 0) {
				$discount = ($this->calculate_subtotal() * $this->discount_percent());
			} else {
				$discount = 0;
			}
			return $discount;
		}
		function discount_percent() {
			// if($this->calculate_subtotal() >= 1000) {
			// 	$discount_percent = 0.15;
			if($this->calculate_subtotal() >= 500) {
				$discount_percent = 0.10;
			} else {
				$discount_percent = 0;
			}
			return $discount_percent;
		}

		function calculate_total() {
			$this->total = $this->calculate_subtotal() + $this->calculate_shipping() + $this->calculate_insurance() - $this->calculate_discount();
			return $this->total;
		}
	}
?>
