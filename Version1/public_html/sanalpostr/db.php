<?php
		if (!defined('DB_USER')) {
			define('DB_USER', 'bizimdb');
		}
		if (!defined('DB_PASSWORD')) {
			define('DB_PASSWORD', 'Godad34285');
		}
		if (!defined('DB_HOST')) {		
			define('DB_HOST', 'sg2plcpnl0217.prod.sin2.secureserver.net');
		}
		if (!defined('DB_NAME')) {
			define('DB_NAME', 'bizimdb');
		}
		if (!defined('DB_PRFX')) {
			define('DB_PRFX', '');
		}
		if (!defined('LINK')) {
			define('LINK', mysql_connect (DB_HOST, DB_USER, DB_PASSWORD));
		}			
?>