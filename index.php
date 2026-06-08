<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once "views/LayoutView.php";
require_once "controllers/Router.php";
require_once "controllers/ClassController.php";
require_once "controllers/MarkController.php";
require_once "models/User.php";
require_once "Services/OtpService.php";
require_once "Services/MailService.php";
require_once "controllers/RegisterController.php";
require_once "controllers/LoginController.php";

$pdo = new PDO("mysql:host=localhost;dbname=pa_school;charset=utf8", "root", "");
$db = new PDO("mysql:host=localhost;dbname=pa_school;charset=utf8", "root", "");

$view   = $_GET['view']   ?? null;
$action = $_GET['action'] ?? null;

LayoutView::head();
LayoutView::menu();

// Ha van 'action' paraméter → auth folyamat kezelése
if ($action !== null) {
    $register = new RegisterController($db);
    $login    = new LoginController($db);

    switch ($action) {
        case 'register':
            $register->register();
            break;
        case 'verifyForm':
            $register->verifyForm();
            break;
        case 'verify':
            $register->verify();
            break;
        case 'registerForm':
            $register->showForm();
            break;
        case 'loginForm':
            $login->showLoginForm();
            break;
        case 'login':
            $login->login();
            break;
        case 'logout':
            $login->logout();
            break;
        default:
            $register->showForm();
    }
} else {
    // Egyébként → iskola-rendszer router
    $viewName = $view ?? 'home';
    $router   = new Router($pdo);
    $router->handle($viewName);
}

LayoutView::footer();

