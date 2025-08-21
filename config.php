<?
	// IP restriction, for development purposes
	// Set it to false to disable IP restriction
	$restrict_ip = false;
	$allowed_ips = array(
		"xxx.xxx.xxx.xxx",
	);
	if($restrict_ip && !in_array($_SERVER['REMOTE_ADDR'], $allowed_ips)) die("Coming soon!");

	// Initial configuration - folders, etc
	// Path to app and core folders here - no trailing slash
	define("MAIN_FOLDER", dirname(__FILE__));
	define("BASE_FOLDER", MAIN_FOLDER);
	define('BASE_URL', "http://" . $_SERVER['HTTP_HOST']);					// Do not use a trailing slash

	if(strpos(BASE_URL, ".int.") === FALSE) {
		define('CORE_FOLDER', MAIN_FOLDER . "/_core_2.4.2"); 		// For csd_sites "/../dev.phpgenesis.com/_core_1.4.5"
	} else {
		define('CORE_FOLDER', MAIN_FOLDER . "/../dev.phpgenesis.com/_core_dev"); 		// For csd_sites "/../dev.phpgenesis.com/_core_1.4.5"
	}
	define("PLUGINS_FOLDER", MAIN_FOLDER . "/_plugins");	// If you don't have app-specific plugins use "/../dev.phpgenesis.com/_plugins
	define('APP_FOLDER', MAIN_FOLDER . "/app");

	define('ADMIN_PATH', "/admin");

	define('APP_URL', BASE_URL . "/app");
	define('APP_ID', "asdf");

	// Possible values: development, testing, production. maintenance
	// development = strict, testing = warnings only, production = none, maintenance = redirects to a maintenance page
	define('APP_STATUS', 'production');

	date_default_timezone_set("America/Los_Angeles");

	// WKHTMLTOPDF
	// define('WKHTMLTOPDF', 'xvfb-run -a -s "-screen 0 640x480x16" wkhtmltopdf --dpi 200');	// Use on Linux Servers
	// define('WKHTMLTOPDF', '\"c:\\Program Files\\wkhtmltopdf\\wkhtmltopdf\"'); 							// Use on Windows Servers

	// Email
	define('EMAIL', "dave@example.com");
	define('DEBUG_EMAIL', "jamon@example.com");

	// This is the main configuration -- all the different settings you require
	function app_config() {
		settings('app', 'version', "1.0");
		// Preloaded libraries (you can load them on the fly too using load_library("library_name"))
		settings('preload', 'libraries', array('segments', 'input', 'seo', 'activerecord', 'users', "form", "notice"));

		// Default pages
		settings('pages', 'home_page', 'home');								// usually 'home'
		settings('pages', '404_page', '404');									// usually '404'
		settings('pages', 'access_denied', 'access-denied');	// usually 'access-denied'
		settings('pages', 'maintenance_page', 'maintenance');	// usually 'maintenance'

		// Input sanitizer - sanitizes data when input is requested
		// Available options: 'filter' (default), 'htmlpurifier' (requires thirdparty plugin), or 'simple' (not recommended)
		settings("input", "sanitizer", "filter");
		settings("input", "htmlsanitizer", "htmlpurifier");
		settings("input", "config", array(
			'HTML.Doctype' => 'HTML 4.01 Strict', // HTML 5 not supported yet?
			'Attr.EnableID' => true,
		));

		// form library
		settings("form", "submit_unchecked_checkboxes", true);		// checkboxes, if unchecked, will still submit if this is TRUE.

		// database config db db_name value
		settings('db', 'enabled', true);									// db connection enabled (true|false)
		if(strpos(BASE_URL, ".int") === FALSE) {
			settings('db', 'log_queries', true);					// log all queries
			settings('db', 'host', "mysql.example.com"); 	// localhost or mysql.example.com
			settings('db', 'username', "asdf");			// root or other
			settings('db', 'password', "asdf");		// password
			settings('db', 'database', "numones");				// database name
		} else {
			settings('db', 'log_queries', true);						// log all queries
			settings('db', 'host', "127.0.0.1"); 						// localhost or mysql.example.com
			settings('db', 'username', "root");							// root or other
			settings('db', 'password', "");		// password
			settings('db', 'database', "asdf");				// database name
		}
		settings("activerecord", "models", APP_FOLDER . '/models/');

		// Cookies (load the "cookie" library to use)
		settings('cookie', 'path', '/');								// usually '/'
		settings('cookie', 'domain', '');								// usually ''
		settings('cookie', 'default_expire', 30);				// usually 30

		// Session (load the "session" library to use)
		settings('session', 'name', 'numones');			// change this
		settings('session', 'timeout', 3600); 					// usually 3600
		// settings('session', 'save_path', BASE_FOLDER . "/../sessions"); // optional, untested

		// reCaptcha
		settings('recaptcha', 'publickey', 'asdf');
		settings('recaptcha', 'privatekey', 'asdf');

		// Simple CMS
		settings('simplecms', 'table', 'simplecms_pages');	// database table that has the simplecms info

		// Simplelogin
		settings("simplelogin", "adminusers", array("username" => "password"));
		settings("simplelogin", "adminroot", "admin");
		settings("simplelogin", "adminlogin", "admin");
		settings("simplelogin", "adminhome", ADMIN_PATH . "/dashboard");
		settings("simplelogin", "adminusernamefield", "username"); // formname_fieldname (login_username)
		settings("simplelogin", "adminpasswordfield", "password"); // formname_fieldname (login_password)
		// load_library("simplelogin"); // Can also be put as a preloaded library

		settings('users', 'login_type', 'email'); // email|username
		settings("users", "min_password_length", 8);
		settings('users', 'last_active_frequency', 1);
		settings('users', 'remember_me_timeout', 14);
		settings('users', 'trust_timeout', 300);
		settings('users', 'login_failure_limit', 3);
		settings('users', 'password_reset_timeout', 35);
		settings('users', 'allow_registration', true);
		settings("users", "activation_email_template", array(
			"from" => EMAIL,
			"subject" => "Welcome to our website! Please activate your account.",
			"message" => "
				<p>Welcome, %display_name%! We appreciate you taking the time to register on our website. Please click the following link or paste it into your browser to activate your account.</p>
				<p><a href='" . BASE_URL . "/users/activate/?activation_key=%activation_key%'>" . BASE_URL . "/users/activate/?activation_key=%activation_key%</a></p>
			",
		));
		settings("users", "reset_password_email_template", array(
			"from" => EMAIL,
			"subject" => "Password Reset",
			"message" => "
				<p>Your password is ready to be reset. Visit the link below to set a new password.</p>
				<p><a href='" . BASE_URL . "/users/reset/?reset_key=%reset_key%'>" . BASE_URL . "/users/reset/?reset_key=%reset_key%</a></p>
			",
		));

		// authorize.net settings
		settings("authorize", "login", "asdf");
		settings("authorize", "transkey", "asdf");
		settings("authorize", "test", true);

		// Notification Settings
		settings("notice", "html", "<div class='notice %type%'>%notice%</div>");


		$GLOBALS['categories'] = array(
			"Block",
			"Complete Set",
			"Cover",
			"On piece",
			"Pair",
			"Postcard",
			"Set",
			"Sheet",
			"Short set",
			"Single",
			"Strip"
		);
		$GLOBALS['condition_codes'] = array(
			"**",
			"*H",
			"*HR",
			"*LH",
			"*NG",
			"*NGAI",
			"CTO",
			"U"
		);
		$GLOBALS['centerings'] = array(
			"XF",
			"VF",
			"F-VF",
			"F",
			"JF",
			"VG",
			"U"
		);
		$GLOBALS['currencies'] = array(
			"USD" => "$",
			"EUR" => "&euro;",
			"GBP" => "&pound;",
			"JPY" => "&yen;",
			"ANG" => "&fnof;",
			"SEK" => "SEK",
			"FRF" => "FRF",
			"CHF" => "CHF",
			"ITL" => "ITL"
		);

		//error_reporting(E_WARNING | E_PARSE);
	}
?>
