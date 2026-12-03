<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
const APP_DIR = __DIR__;
include __DIR__ . '/utils/connection.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$fullPath = APP_DIR . $path;
if ($path !== '' && is_file($fullPath)) {
  return false;
}
if ($path == '/') {
  require APP_DIR . '/landpage/index.php';
  exit;
}
if (is_dir(__DIR__ . $path)) {
  $target = is_dir($fullPath) ? $fullPath . '/index.php' : $fullPath . '.php';
  chdir(dirname($target));
  require $target;
  exit;
} else {
?>
  404 not found
<?php
  http_response_code(404);
  return '404';
}
