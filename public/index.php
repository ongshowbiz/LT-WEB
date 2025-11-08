<?php
// session_start();
include_once __DIR__ . '/../controller/admin/admin.php';
require_once __DIR__ . '/../config/init.php';



$ctrl = new AdminController();
$page = $_GET['page'] ?? 'login';

switch ($page) {
    case 'home':        $ctrl->home(); break;
    case 'contact':     $ctrl->contact(); break;
    case 'login':         $ctrl->login(); break;
    case 'createPurchase':      $ctrl->createPurchase(); break;
    case 'view_purchases':      $ctrl->viewPurchases(); break;
    case 'product':       $ctrl->manageProducts(); break;
    case 'dashboard':     $ctrl->dashboard(); break;

    case 'logout':        $ctrl->logout(); break;
    default:              $ctrl->home(); break;
}
?>