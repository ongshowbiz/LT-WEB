<?php
// session_start();
include_once __DIR__ . '/../../controller/customer/customer.php';
require_once __DIR__ . '/../../config/init.php';



$ctrl = new CustomerController();
$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'home':        $ctrl->home(); break;
    case 'contact':     $ctrl->contact(); break;
    case 'about':       $ctrl->intro(); break;
    case 'login':       $ctrl->login(); break;
    case 'cart':        $ctrl->cart(); break;
    case 'register':    $ctrl->register(); break;    
    case 'createPurchase':      $ctrl->createPurchase(); break;
    case 'view_purchases':      $ctrl->viewPurchases(); break;
    case 'dashboard':     $ctrl->dashboard(); break;

    case 'logout':        $ctrl->logout(); break;
    default:              $ctrl->home(); break;
}
?>
