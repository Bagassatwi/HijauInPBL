<?php
const APP_DIR = __DIR__;
include __DIR__ . '/utils/connection.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (is_file(__DIR__ . $path)) {
  return false;
}
$target = __DIR__ . $path . '/index.php';
require $target;
