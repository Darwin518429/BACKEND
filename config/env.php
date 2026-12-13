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
define("DB_ERROR_MSG", "No es pot establir connexió amb la base de dades");

define('BASE_PATH', dirname(__DIR__) . '/');  
define('BASE_URL', 'ruta_projecte');
define('BASE_VIEW', '/view/resources/'); 

define('RECAPTCHA_SITE_KEY','6LdO2kYuAAAAAEW_OnCjliSsi4Vhc5KqQKdLJ8sU');
define('RECAPTCHA_SECRET_KEY','6LdO2kYuAAAAALQ_6V7cYw5pTl8yzsxhFoHWkhL8');

?>