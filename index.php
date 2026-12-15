<?php
!defined('APP_DIR') && define('APP_DIR', __DIR__);
$envFile = dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env';
$env = [];
if (file_exists($envFile)) {
  $env = parse_ini_file($envFile);
  foreach ($env as $key => $value) {
    putenv($key . '=' . $value);
  }
} else {
  $env = getenv();
  $_ENV = [...$_ENV, ...$env];
}
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

include __DIR__ . '/utils/connection.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$fullPath = APP_DIR . $path;
if (php_sapi_name() === 'cli-server') {
  $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
  if (is_file(__DIR__ . $path)) {
    return false;
  }
}

if (is_file($fullPath) && pathinfo($fullPath, PATHINFO_EXTENSION) === 'php') {
  chdir(dirname($fullPath));
  require $fullPath;
  exit;
}
// else if (pathinfo($fullPath, PATHINFO_EXTENSION) !== 'php') {
//   return false;
// }
if ($path == '/') {
  require APP_DIR . '/landpage/index.php';
  exit;
}
// if (is_file($fullPath . '.php')) {
//   $target = $fullPath . '.php';
//   chdir(dirname($target));
//   require $target;
//   exit;
// }
if (is_dir($fullPath) && is_file($fullPath . '/index.php')) {
  $target = $fullPath . '/index.php';
  chdir(dirname($target));
  require $target;
  exit;
}

http_response_code(404);
echo '404 not found';
