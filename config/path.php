<?php

define('ROOT_PATH',       dirname(__DIR__));
define('CONFIG_PATH',     ROOT_PATH . '/config');
define('APP_PATH',        ROOT_PATH . '/app');

define('CONTROLLER_PATH', APP_PATH . '/controller');
define('API_PATH',        CONTROLLER_PATH . '/api');
define('OAUTH_PATH',      CONTROLLER_PATH . '/oauth');
define('SERVICE_PATH',    APP_PATH . '/service');
define('DAO_PATH',        APP_PATH . '/dao');
define('MODEL_PATH',      APP_PATH . '/model/Entity');

define('VIEW_PATH',       APP_PATH . '/view');
define('PAGINES_PATH',    VIEW_PATH . '/pagines');
define('LAYOUT_PATH',     VIEW_PATH . '/layout');
define('COMPONENTS_PATH', LAYOUT_PATH . '/components');

define('VENDOR_PATH',     ROOT_PATH . '/vendor');

// ==========================================================
//  FITXERS DEL DISC (require / include)
// ==========================================================

// ---------- config ----------
define('CONFIG_ENV',           CONFIG_PATH . '/env.php');
define('CONFIG_DB',            CONFIG_PATH . '/db-connection.php');
define('CONFIG_ORDRE',         CONFIG_PATH . '/ordre.php');
define('CONFIG_NOTIFICACIONS', CONFIG_PATH . '/notificacions.php');

// ---------- controladors d'ajuda (només es fan servir amb require) ----------
define('CTRL_SESSION',         CONTROLLER_PATH . '/session.php');
define('CTRL_COOKIES',         CONTROLLER_PATH . '/cookies.php');
define('CTRL_MISSATGES',       CONTROLLER_PATH . '/missatges.php');
define('CTRL_INPUT_COMMON',    CONTROLLER_PATH . '/input-common.php');
define('CTRL_SOCIAL_AUTH',     CONTROLLER_PATH . '/social_auth_common.php');

// ---------- service ----------
define('SERVICE_USUARI',       SERVICE_PATH . '/UsuariService.php');
define('SERVICE_DOC',          SERVICE_PATH . '/DocService.php');

// ---------- dao ----------
define('DAO_USUARI',           DAO_PATH . '/usuaridao.php');
define('DAO_DOCUMENT',         DAO_PATH . '/documentdao.php');

// ---------- model ----------
define('MODEL_USUARI',         MODEL_PATH . '/UsuariModel.php');
define('MODEL_DOCUMENT',       MODEL_PATH . '/DocumentModel.php');

// ---------- vistes (pàgines) ----------
define('VIEW_HOME',            PAGINES_PATH . '/home.php');
define('VIEW_HOME_PUBLIC',     PAGINES_PATH . '/homePublic.php');
define('VIEW_LOGIN',           PAGINES_PATH . '/logIn.php');
define('VIEW_SIGNUP',          PAGINES_PATH . '/Signup.php');
define('VIEW_PERFIL',          PAGINES_PATH . '/Perfil.php');
define('VIEW_DOCS',            PAGINES_PATH . '/docs.php');
define('VIEW_VEURE',           PAGINES_PATH . '/veure.php');
define('VIEW_GESTIO_USUARIS',  PAGINES_PATH . '/gestioUsuaris.php');
define('VIEW_ERROR',           PAGINES_PATH . '/error.php');

// ---------- layout ----------
define('LAYOUT_HEADER',        LAYOUT_PATH . '/headerOriginal.php');
define('LAYOUT_NOTIFICACIONS', LAYOUT_PATH . '/notificacions.php');
define('LAYOUT_PAGINACIO',     LAYOUT_PATH . '/Paginacio.php');
define('LAYOUT_ORDRE_LLISTA',  LAYOUT_PATH . '/ordreLlista.php');

// ---------- components ----------
define('COMP_BOTO_ADMIN',        COMPONENTS_PATH . '/botoAdmin.php');
define('COMP_BOTO_LOGIN',        COMPONENTS_PATH . '/botoLogin.php');
define('COMP_CAPTCHA',           COMPONENTS_PATH . '/captcha.php');
define('COMP_FLETXA',            COMPONENTS_PATH . '/fletxa.php');
define('COMP_MENU_AJUDA',        COMPONENTS_PATH . '/menuAjuda.php');
define('COMP_MENU_IDIOMA',       COMPONENTS_PATH . '/menuIdioma.php');
define('COMP_MENU_NOTIFICACIONS',COMPONENTS_PATH . '/menuNotificacions.php');
define('COMP_MENU_USUARI',       COMPONENTS_PATH . '/menuUsuari.php');
define('COMP_NOTIFICACIO',       COMPONENTS_PATH . '/notificacio.php');

// ---------- composer ----------
define('VENDOR_AUTOLOAD',      VENDOR_PATH . '/autoload.php');

// ==========================================================
//  RUTES WEB
// ==========================================================
define('URL_BASE',       '/Practicas/Backend/pt04_Darwin_Biag');
define('URL_HOST',       'http://localhost');

// ---------- carpetes públiques ----------
define('URL_PUBLIC',     URL_BASE . '/public');
define('URL_CSS',        URL_PUBLIC . '/css');
define('URL_JS',         URL_PUBLIC . '/js');
define('URL_IMG',        URL_PUBLIC . '/img');
define('URL_CONTROLLER', URL_BASE . '/app/controller');
define('URL_API',        URL_CONTROLLER . '/api');

// ---------- CSS ----------
define('URL_CSS_GLOBAL', URL_CSS . '/global.css');
define('URL_CSS_INDEX',  URL_CSS . '/index.css');
define('URL_CSS_LOGIN',  URL_CSS . '/login.css');
define('URL_CSS_SIGIN',  URL_CSS . '/sigin.css');

// ---------- JS ----------
define('URL_JS_EDITOR',         URL_JS . '/editor.js');
define('URL_JS_MODAL',          URL_JS . '/modal.js');
define('URL_JS_GESTIO_USUARIS', URL_JS . '/gestioUsuaris.js');
define('URL_JS_HAMBURGUESA',    URL_JS . '/layout/hamburguesa.js');

// ---------- imatges ----------
define('URL_IMG_LOGIN',   URL_IMG . '/login/login.png');
define('URL_IMG_SIGNIN',  URL_IMG . '/signin/Llapis.png');
define('URL_IMG_LLENGUA', URL_IMG . '/header/llengua.svg');
define('URL_IMG_TIERRA',  URL_IMG . '/header/tierra.png');

// ---------- pàgines (controladors) ----------
define('URL_INDEX',      URL_BASE . '/index.php');
define('URL_LOGIN',      URL_CONTROLLER . '/Login.php');
define('URL_REGISTRE',   URL_CONTROLLER . '/registrarUsuari.php');
define('URL_LOGOUT',     URL_CONTROLLER . '/logout.php');
define('URL_HOME',       URL_CONTROLLER . '/homeLogin.php');
define('URL_PERFIL',     URL_CONTROLLER . '/perfil.php');
define('URL_DOCUMENTS',  URL_CONTROLLER . '/documents.php');
define('URL_CREAR_DOC',  URL_CONTROLLER . '/createdocuments.php');
define('URL_DOC_PUBLIC', URL_CONTROLLER . '/docPublic.php');
define('URL_ADMIN',      URL_CONTROLLER . '/gestioUsuaris.php');
define('URL_ERROR',      URL_CONTROLLER . '/error.php');

// ---------- API (AJAX del panell d'admin) ----------
define('URL_API_LLISTA_USERS',   URL_API . '/Llistausers.php');
define('URL_API_ESBORRAR_USUARI',URL_API . '/esborrarUsuari.php');

// ---------- OAuth (Google i GitHub necessiten la URL COMPLETA) ----------
define('URL_OAUTH_GOOGLE', URL_HOST . URL_CONTROLLER . '/oauth/google.php');
define('URL_OAUTH_GITHUB', URL_HOST . URL_CONTROLLER . '/oauth/github.php');