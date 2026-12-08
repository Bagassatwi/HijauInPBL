<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
print_r($_SESSION);
