<?php

session_start();

require_once 'UserModel.php';
require_once 'UserView.php';
require_once 'UserController.php';

// Restaure la liste des utilisateurs depuis la session
$model = new UserModel();
$view  = new UserView();

if (!isset($_SESSION['users'])) {
    $_SESSION['users'] = [];
}

// Recharge les utilisateurs sauvegardés en session
foreach ($_SESSION['users'] as $user) {
    $model->addUser($user['name'], $user['age']);
}

$controller = new UserController($model, $view);
$controller->handleRequest();

// Sauvegarde la liste mise à jour en session
$_SESSION['users'] = $model->getUsers();

$controller->render();
