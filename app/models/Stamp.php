<?
	class Stamp extends ActiveRecord\Model {
		private $country;
		static $belongs_to = array(array("country"));
		
		function create_name() {
			$this->country = Country::find_by_id($this->country_id);
			$this->name = "{$this->year_issued} {$this->country->name} {$this->category} {$this->cat_num}";
		}
		
		function create_slug() {
			if(strlen($this->name) == 0) {
				$this->create_name();
			}
			$this->slug = slugify($this->name) . "-{$this->id}";		
		}
		
		function simple_formated_stamp($length = 30) {
			if(strlen($this->name) == 0) {
				$this->create_name();
				$this->save();
			}
			if(strlen($this->slug) == 0) {
				$this->create_slug();
				$this->save();
			}
			$info = "
				<span class='stamp_info'>
					&nbsp;&nbsp;&nbsp;&nbsp;{$this->condition_code}, {$this->centering}, <span class='blue'>ID: {$this->id}{$admin_link}</span>
				</span>
			";
			$link = "<a href='/stamps/{$this->slug}/'>" . str_abbr($this->name, $length) . "</a>";
			if(user_is_admin()) {
				$link .= " - <a href='/admin/stamps/edit/{$this->id}/' class='admin-link'>Edit</a>";
			}
			return $link . "<br>" . $info;
		}		
		
		function formatted_stamp($display_sold = FALSE) { // ********************************** LIST VIEW ****************************************** //
			if(!$this->sold || ($display_sold && user_is_admin())) {
				if(isset($this->id) && $this->id > 0 && strlen($this->slug) == 0) {
					$this->create_slug();
					$this->save();
				}
				
				$admin_link = "";
				if(user_is_admin()) $admin_link = " - <a href='/admin/stamps/edit/{$this->id}/' class='admin-link'>Edit Stamp</a>";
				
				$image = "";
				if(file_exists(BASE_FOLDER . "/uploads/stamp_images/front/{$this->friendly_front_img_filename()}")) {
					$image = "
						<a href='/stamps/{$this->slug}/'>
							<img src='/uploads/stamp_images/front/{$this->friendly_front_img_filename()}' class='stamp_img' title='Click for more details' alt='{$this->name}' />
						</a>
					";
				} else {
					$image = "<a href='/stamps/{$this->slug}/'>No image uploaded.</a>";
				}
				
				$name = "
					<span class='stamp_name'>
						<a href='/stamps/{$this->slug}/'>{$this->name}</a>
					</span>
				";
				
				$info = "
					<span class='stamp_info'>
						{$this->condition_code}, {$this->centering}, <span class='blue'>ID: {$this->id}{$admin_link}</span>
					</span>
				";
				if($this->damaged) {
					$info .= "<span class='wait'>Damaged</span>";
				}
				
				if($this->sold && user_is_admin()) {
					$order_item = Order_item::find_by_stamp_id($this->id);
					$order = Order::find($order_item->order_id);
					if($order->user_id) $user = user_get_by_id($order->user_id);
					if($user) {
						$link = "<p>This item is already sold to " . $user['display_name'] . ".</p>";
					} else {
						$link = "<p>This item is already sold.</p>";
					}
				}elseif($this->sold) {
					$link = "<p>This item is already sold.</p>";
				}elseif($this->reserved_until > time()) {
					$link = "<span class='plain'>- Item is reserved</span>";
				} else {
					$link = "<a href='/cart/add/{$this->id}/' class='add-to-cart'>Add to Cart</a>";
				}
				
				$price = "
					<span class='stamp_price'>
						{$this->friendly_price()} 
						{$link}
					</span>
				";
				return "<div class='stamp'>{$image} {$name} {$info} {$price}</div>";
			} else {
				return "";
			}
		}
		
		/**
		 *	Returns just the filename portion of the image string
		 */
		private function friendly_filename($fullpath, $back=false) {
			if(strlen($fullpath)) {
				$exp = explode("/", $fullpath);
				return array_last($exp);
			} else {
				if($back == false) {
					return "blank.jpg";
				} else {
					return FALSE;
				}
			}
		}
		function friendly_front_img_filename() {
			return $this->friendly_filename($this->front_img_filename);
		}
		function friendly_back_img_filename() {
			return $this->friendly_filename($this->back_img_filename, TRUE);
		}
		
		function stamp_detail() { // ************************************* DETAIL VIEW ************************************* //
			if(!$this->country) $this->country = Country::find_by_id($this->country_id);
			
			$name = "<h1>{$this->name}</h1><hr />";
			$description = "<p class='description'>{$this->description}</p>";
			$table = "
				<table class='cart'>
					<tr>
						<td><strong>Year Issued: </strong></td>
						<td>{$this->year_issued}</td>
					</tr>
					<tr>
						<td><strong>Country: </strong></td>
						<td><a href='/countries/{$this->country->slug}/'>{$this->country->name}</a></td>
					</tr>
					<tr>
						<td><strong>Category: </strong></td>
						<td>{$this->category}</td>
					</tr>
					<tr>
						<td><strong>Catalog #: </strong></td>
						<td>{$this->cat_num}</td>
					</tr>
					<tr>
						<td><strong>Condition Code: </strong></td>
						<td>{$this->condition_code}</td>
					</tr>
					<tr>
						<td><strong>Centering: </strong></td>
						<td>{$this->centering}</td>
					</tr>
					<tr>
						<td><strong>ID: </strong></td>
						<td>{$this->id}</td>
					</tr>
					<tr>
						<td><strong>Certificate: </strong></td>
						<td>{$this->friendly_certificate()}</td>
					</tr>
					<tr>
						<td><strong>Catalog Value: </strong></td>
						<td>{$this->friendly_catalog_value()}</td>
					</tr>
					<tr>
						<td><strong>Price: </strong></td>
						<td>{$this->friendly_price()}</td>
					</tr>
				</table>
			";
			if($this->sold && user_is_admin()) {
				$order_item = Order_item::find_by_stamp_id($this->id);
				$order = Order::find($order_item->order_id);
				$user = user_get_by_id($order->user_id);
				if($user) {
					$link = "<p>This item is already sold to " . $user['display_name'] . ".</p>";
				} else {
					$link = "<p>This item is already sold.</p>";
				}
			} elseif($this->sold) {
				$link = "<p>This item is already sold.</p>";
			} elseif($this->reserved_until > time()) {
				$link = "<p>This item is reserved until " . date("n/j/Y", $this->reserved_until) . ".</p>";
			} else {
				if($this->country->disable_paypal) {
					$link = "<div class='clear notice error'>PayPal will not process payments for this item. You may pay via a check drawn on a US bank or some other method.</div>";
				}
				$link .= "<a href='/cart/add/{$this->id}/' id='add_to_cart' class='button'><span>Add to Cart</span></a>";
			}
			
			$damaged = "";
			if($this->damaged) {
				$damaged = "<div class='cleared'></div><p class='wait'>This stamp is damaged and the price is reduced.</p>";
			}
			
			$images = "";
			if($this->front_img_filename && file_exists(BASE_FOLDER . "/uploads/stamp_images/front/" . $this->friendly_front_img_filename())) {
				$images .= "<a rel='lightbox' class='lightbox' href='/uploads/stamp_images/front/" . $this->friendly_front_img_filename() . "'><img src='/uploads/stamp_images/front/" . $this->friendly_front_img_filename() . "' class='detail-img-large'/></a>";
			}
			if($this->back_img_filename && file_exists(BASE_FOLDER . "/uploads/stamp_images/back/" . $this->friendly_back_img_filename())) {
				$images .= "<a rel='lightbox' class='lightbox' href='/uploads/stamp_images/back/" . $this->friendly_back_img_filename() . "'><img src='/uploads/stamp_images/back/" . $this->friendly_back_img_filename() . "' class='detail-img-small' /></a>";
			}
			return "<div class='stamp-detail'>{$name} {$description} {$table} {$damaged} {$link}</div><div class='stamp-image'>{$images}</div>";
		}
		
		function friendly_certificate($lowercase = false) {
			$yes = "Yes"; if($lowercase) $yes = "yes";
			$no = "No"; if($lowercase) $no = "no";
			if($this->certificate >= 1) return $yes;
			return $no;
		}
		
		function friendly_price() { return str_money($this->price); }

		function friendly_catalog_value() { return str_money($this->catalog_value, "", $GLOBALS['currencies'][$this->catalog_currency]); }

		function paginate($where) {
			$count = Stamp::count(array("condition" => $where));
			$pages = round($count / 12) + 1;
			return $count;
		}


		function printable_stamp() {
			if(!$this->sold && $this->active != 0) {
				if(isset($this->id) && $this->id > 0 && strlen($this->slug) == 0) {
					$this->create_slug();
					$this->save();
				}
								
				$image = "";
				if(file_exists(BASE_FOLDER . "/uploads/stamp_images/front/{$this->friendly_front_img_filename()}")) {
					$image = "<img src='/uploads/stamp_images/front/{$this->friendly_front_img_filename()}' class='stamp_img' title='Click for more details' alt='{$this->name}' /><br/>";
				} else {
					$image = "No image uploaded.";
				}
				
				$name = "
					<span class='stamp_name'>
						{$this->name}
					</span><br />
				";

				$cv = ($this->catalog_value) ? "CV: " . $this->friendly_catalog_value() : "CV: No CV price";
				
				$info = "
					<span class='stamp_info'>
						{$this->condition_code}, {$this->centering}, <span class='blue'>ID: {$this->id}<br />
						{$cv}
					</span>
				";
								
				$price = "
					<span class='stamp_price'>
						{$this->friendly_price()} 
					</span>
				";

				$description = ($this->description && $this->description !== "") ? "<span>Description online.</span>" : "";
				return "<div class='stamp'>{$image} {$name} {$info} {$price} {$description}</div>";
			} else {
				return "";
			}
		}

	}
?>