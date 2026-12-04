<?php
session_start();
define('BASE_PATH', __DIR__);

require_once BASE_PATH . '/src/Loader.php';

$frontController = new FrontController();
$frontController->handleRequest();