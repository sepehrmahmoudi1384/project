<?php

session_start();

// config
define('DEFAULT_TIMEZONE', 'Iran');
define('BASE_PATH', __DIR__);
define('BASE_URL', currentDomain() . '/project/');
define('DISPLAY_ERROR', true);
define('DB_HOST', 'localhost');
define('DB_NAME', 'project');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_CHARSET', "utf8mb4");
define('DB_OPTIONS', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
]);

// mail config
define('MAIL_HOST', 'smtp.gmail.com');
define('SMTP_AUTH', true);
define('MAIL_USERNAME', 'onlinephp80@gmail.com');
define('MAIL_PASSWORD', 'xcyy eyxq vzpf bxvd');
define('MAIL_PORT', 587);
define('SENDER_MAIL', 'onlinephp80@gmail.com');
define('SENDER_NAME', 'سایت خبری');

// set default timezone to Asia/Tehran
date_default_timezone_set(DEFAULT_TIMEZONE);

// display errors
displayError(DISPLAY_ERROR);

// class autoloading
require_once 'vendor/autoload.php';

//// Create tables (run it once)
// $creator = new \database\CreateDB;
// $creator->run();


// Container class for register dependencies
$container = new Container;

//
// helpers

function jalali_date($date)
{
    return \Parsidev\Jalali\jDate::forge($date)->format('datetime');
}

function protocol()
{
    return stripos($_SERVER['SERVER_PROTOCOL'], 'https')
        ? 'https://'
        : 'http://';
}

function currentDomain()
{
    return protocol() . $_SERVER['HTTP_HOST'];
}

function dd($data)
{
    echo '<pre>';
    var_dump($data);
    echo '</pre>';
    die;
}

function asset($src)
{
    $domain = rtrim(BASE_URL, '/ ');
    $src = trim($src, '/ ');
    return $domain . '/' . $src;
}

function url($url)
{
    $domain = rtrim(BASE_URL, '/ ');
    $url = trim($url, '/ ');
    return $domain . '/' . $url;
}

function currentUrl()
{
    return currentDomain() . $_SERVER['REQUEST_URI'];
}

function requestMethod()
{
    return $_SERVER['REQUEST_METHOD'];
}

function displayError($display)
{
    if ($display) {
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);
        error_reporting(E_ALL);
    } else {
        ini_set('display_errors', 0);
        ini_set('display_startup_errors', 0);
        error_reporting(0);
    }
}

const FLASH = 'flash_message';
global $flashMessage;
if (isset($_SESSION[FLASH])) {
    $flashMessage = $_SESSION[FLASH];
    unset($_SESSION[FLASH]);
}

function flash($name, $message = null)
{
    if ($message === null) {
        global $flashMessage;
        return isset($flashMessage[$name])
            ? $flashMessage[$name]
            : '';
    } else {
        $_SESSION[FLASH][$name] = $message;
    }
}

function uri(
    $reservedUrl,
    $class,
    $method,
    $requestMethod = 'GET'
) {
    if (requestMethod() !== $requestMethod)
        return;

    $currentUrl = explode('?', currentUrl())[0];
    $currentUrl = str_replace(BASE_URL, '', $currentUrl);
    $currentUrl = trim($currentUrl, '/');


    $currentUrlArray = explode('/', $currentUrl);
    $currentUrlArray = array_filter($currentUrlArray);
    $currentUrlArray = array_values($currentUrlArray);

    $reservedUrl = trim($reservedUrl, '/');

    $reservedUrlArray = explode('/', $reservedUrl);
    $reservedUrlArray = array_filter($reservedUrlArray);
    $reservedUrlArray = array_values($reservedUrlArray);


    if (
        count($currentUrlArray) !== count($reservedUrlArray)
    ) {
        return;
    }

    $parameters = [];
    for ($i = 0; $i < count($reservedUrlArray); $i++) {
        if (preg_match('/{(.+)}/i', $reservedUrlArray[$i])) {
            $parameters[] = $currentUrlArray[$i];
        } elseif ($reservedUrlArray[$i] !== $currentUrlArray[$i]) {
            return;
        }
    }

    if ($requestMethod === 'POST') {
        $request = isset($_FILES)
            ? array_merge($_POST, $_FILES)
            : $_POST;

        $parameters = array_merge([$request], $parameters);
    }

    global $container;
    $container->register($class);
    $object = $container->create($class);
    call_user_func_array([$object, $method], $parameters);
    die;
}

// routing section

// app
uri('', 'App\Home', 'index');
uri('/home', 'App\Home', 'index');
uri('show-post/{id}', 'App\Home', 'show');
uri('show-category/{id}', 'App\Home', 'category');
uri('comment-store/{post_id}', 'App\Home', 'commentStore', 'POST');


// dashboard
uri('admin', 'Admin\Dashboard', 'index');


// category
uri('admin/category', 'Admin\Category', 'index');
uri('admin/category/create', 'Admin\Category', 'create');
uri('admin/category/store', 'Admin\Category', 'store', 'POST');
uri('admin/category/edit/{id}', 'Admin\Category', 'edit');
uri('admin/category/update/{id}', 'Admin\Category', 'update', 'POST');
uri('admin/category/delete/{id}', 'Admin\Category', 'delete');

// post
uri('admin/post', 'Admin\Post', 'index');
uri('admin/post/create', 'Admin\Post', 'create');
uri('admin/post/store', 'Admin\Post', 'store', 'POST');
uri('admin/post/edit/{id}', 'Admin\Post', 'edit');
uri('admin/post/update/{id}', 'Admin\Post', 'update', 'POST');
uri('admin/post/delete/{id}', 'Admin\Post', 'delete');
uri('admin/post/selected/{id}', 'Admin\Post', 'selected');
uri('admin/post/breaking-news/{id}', 'Admin\Post', 'breakingNews');

// banner
uri('admin/banner', 'Admin\Banner', 'index');
uri('admin/banner/create', 'Admin\Banner', 'create');
uri('admin/banner/store', 'Admin\Banner', 'store', 'POST');
uri('admin/banner/edit/{id}', 'Admin\Banner', 'edit');
uri('admin/banner/update/{id}', 'Admin\Banner', 'update', 'POST');
uri('admin/banner/delete/{id}', 'Admin\Banner', 'delete');

// user
uri('admin/user', 'Admin\User', 'index');
uri('admin/user/edit/{id}', 'Admin\User', 'edit');
uri('admin/user/update/{id}', 'Admin\User', 'update', 'POST');
uri('admin/user/permission/{id}', 'Admin\User', 'permission');
uri('admin/user/delete/{id}', 'Admin\User', 'delete');

// comment
uri('admin/comment', 'Admin\Comment', 'index');
uri('admin/comment/change-status/{id}', 'Admin\Comment', 'changeStatus');

// menu
uri('admin/menu', 'Admin\Menu', 'index');
uri('admin/menu/create', 'Admin\Menu', 'create');
uri('admin/menu/store', 'Admin\Menu', 'store', 'POST');
uri('admin/menu/edit/{id}', 'Admin\Menu', 'edit');
uri('admin/menu/update/{id}', 'Admin\Menu', 'update', 'POST');
uri('admin/menu/delete/{id}', 'Admin\Menu', 'delete');

// settings
uri('admin/settings', 'Admin\Settings', 'index');
uri('admin/settings/edit', 'Admin\Settings', 'edit');
uri('admin/settings/update', 'Admin\Settings', 'update', 'POST');

// Auth
uri('register', 'Auth\Auth', 'register');
uri('register/store', 'Auth\Auth', 'registerStore', 'POST');
uri('activation/{verify_token}', 'Auth\Auth', 'activation');
uri('login', 'Auth\Auth', 'login');
uri('check-login', 'Auth\Auth', 'checkLogin', 'POST');
uri('logout', 'Auth\Auth', 'logout');
uri('forgot', 'Auth\Auth', 'forgot');
uri('forgot/request', 'Auth\Auth', 'forgotRequest', 'POST');
uri('reset-password-form/{forgot_token}', 'Auth\Auth', 'resetPasswordForm');
uri('reset-password/{forgot_token}', 'Auth\Auth', 'resetPassword', 'POST');


// show 404 if no url match
echo '404 - Not Found';
