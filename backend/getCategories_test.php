<?php
require_once 'config.php';
require_once 'test_data.php';

header('Content-Type: application/json');

$categories = getTestCategories();
sendResponse(['categories' => $categories]);
?>