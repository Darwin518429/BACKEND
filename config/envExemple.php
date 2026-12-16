<?php
// Constants referents a la base de dades no fa falta fe un requiere/includeson globals

// EN EL DEFINE es (Nom_per_accedir, valor)
define("DB_TYPE","mysql");
define("DB_HOST", "localhost");
define("DB_NAME", "bd_docs");
define("DB_PORT","3307");
define("DB_DSN", sprintf('mysql:host=%s;dbname=%s', DB_HOST, DB_NAME));
define("DB_USER", "root");
define("DB_PASSWORD", "");
define("DB_ERROR_MSG", "");
// BASE URL 
define('BASE_PATH', "");  
define('BASE_URL', "");
define('BASE_VIEW', ""); 

define('RECAPTCHA_SITE_KEY',"");
define('RECAPTCHA_SECRET_KEY',"");

//AUTH 
define('GITHUB_CLIENT_ID','');
define('GITHUB_CLIENT_SECRET','');

//GOOGLE 
define('GOOGLE_CLIENT_ID', '');
define('GOOGLE_CLIENT_SECRET', '');
?>