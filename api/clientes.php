<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../controllers/CustomerController.php';

$controller = new CustomerController();
$controller->handleRequest($_GET);