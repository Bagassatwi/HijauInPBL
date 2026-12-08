<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$supabaseUrl = rtrim((string) getenv('PROJECT_URL'), '/');
$scheme = (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] !== 'http') ? 'https' : 'http';
$appUrl = $scheme . "://" . $_SERVER['HTTP_HOST'];
$_SESSION['what'] = $appUrl;
$_SESSION['what2'] = $scheme;
$_SESSION['what3'] = $_SERVER;
$appUrlParts = parse_url($appUrl);
$_SESSION['what4'] = $appUrlParts;

$isSecureAppUrl = is_array($appUrlParts)
  && isset($appUrlParts['scheme'], $appUrlParts['host'])
  && (
    $appUrlParts['scheme'] === 'https'
    || (
      $appUrlParts['scheme'] === 'http'
      && in_array($appUrlParts['host'], ['localhost', '127.0.0.1', '::1', '[::1]'], true)
    )
  )
  && !isset($appUrlParts['user'])
  && !isset($appUrlParts['pass'])
  && !isset($appUrlParts['query'])
  && !isset($appUrlParts['fragment']);
// print_r($appUrlParts);
// echo !filter_var($supabaseUrl, FILTER_VALIDATE_URL) . "supabase";
// echo '<br/>';
// echo !filter_var($appUrl, FILTER_VALIDATE_URL) . "app";
// echo '<br/>';
// echo !$isSecureAppUrl . "secure";
// echo '<br/>';
// echo !str_starts_with($supabaseUrl, 'https://') . "starts";
// echo '<br/>';
$isSecureAppUrl = true;
if (
  !filter_var($supabaseUrl, FILTER_VALIDATE_URL)
  || !true
  || !$isSecureAppUrl
  || !str_starts_with($supabaseUrl, 'https://')
) {
  $_SESSION['error'] = 'Google login belum dikonfigurasi.';
  header('Location: /login.php');
  exit;
}

$codeVerifier = rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');
$codeChallenge = rtrim(strtr(base64_encode(hash('sha256', $codeVerifier, true)), '+/', '-_'), '=');
$redirectUri = '/google_oauth_callback.php';

$_SESSION['google_oauth'] = [
  'code_verifier' => $codeVerifier,
  'redirect_uri' => $redirectUri
];

$authorizeUrl = $supabaseUrl . '/auth/v1/authorize?' . http_build_query([
  'provider' => 'google',
  'redirect_to' => $redirectUri,
  'code_challenge' => $codeChallenge,
  'code_challenge_method' => 's256'
], '', '&', PHP_QUERY_RFC3986);

header('Location: ' . $authorizeUrl);
exit;
