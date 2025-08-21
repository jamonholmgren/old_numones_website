<?
	class Country extends ActiveRecord\Model {
		// static $table_name = 'countries';
		static $has_many = array(array("stamps"));
		
		function create_slug() {
			$this->slug = slugify($this->name);
		}
	}
?>