<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
require_once __DIR__ . '/utils/connection.php';

$fail = static function (string $message, ?string $details = null): void {
  if ($details !== null) {
    error_log('Google OAuth failed: ' . $details);
  }
  $_SESSION['error'] = $message;
  header('Location: /login.php');
  exit;
};

$oauth = $_SESSION['google_oauth'] ?? null;
if (
  !is_array($oauth)
  || !is_string($oauth['code_verifier'] ?? null)
  || !is_string($oauth['redirect_uri'] ?? null)
) {
  unset($_SESSION['google_oauth']);
  $fail('Permintaan Google login tidak valid. Silakan coba kembali.');
}

$redirectUri = $oauth['redirect_uri'];
$code = $_GET['code'] ?? '';
unset($_SESSION['google_oauth']);
if (!is_string($code) || $code === '' || isset($_GET['error'])) {
  $fail('Google login dibatalkan atau gagal. Silakan coba kembali.');
}

$supabaseUrl = rtrim((string) getenv('PROJECT_URL'), '/');
$anonKey = (string) getenv('SUPABASE_ANON_KEY');
if (
  !filter_var($supabaseUrl, FILTER_VALIDATE_URL)
  || !str_starts_with($supabaseUrl, 'https://')
  || $anonKey === ''
) {
  $fail('Google login belum dikonfigurasi.');
}
if (!function_exists('curl_init')) {
  $fail('Google login tidak dapat digunakan saat ini.', 'PHP cURL extension is not enabled');
}

$curl = curl_init($supabaseUrl . '/auth/v1/token?grant_type=pkce');
if ($curl === false) {
  $fail('Google login tidak dapat digunakan saat ini.', 'Could not initialize cURL');
}

curl_setopt_array($curl, [
  CURLOPT_POST => true,
  CURLOPT_POSTFIELDS => json_encode([
    'auth_code' => $code,
    'code_verifier' => $oauth['code_verifier']
  ]),
  CURLOPT_HTTPHEADER => [
    'apikey: ' . $anonKey,
    'Content-Type: application/json'
  ],
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_CAINFO => APP_DIR . '/cacert-2026-09-25.pem',
]);

$response = curl_exec($curl);

$curlError = curl_error($curl);
$httpStatus = curl_getinfo($curl, CURLINFO_HTTP_CODE);
file_put_contents('./debug.log', print_r($response, true));
if ($response === false || $httpStatus < 200 || $httpStatus >= 300) {
  $fail(
    'Google login gagal. Silakan coba kembali.',
    $response === false ? $curlError : 'Supabase token exchange returned HTTP ' . $httpStatus
  );
}

$tokenResponse = json_decode($response, true);
$providerUser = is_array($tokenResponse) ? ($tokenResponse['user'] ?? null) : null;
$userId = is_array($providerUser) ? ($providerUser['id'] ?? '') : '';
$email = is_array($providerUser) ? ($providerUser['email'] ?? '') : '';
if (
  !is_string($userId)
  || !is_string($email)
  || !filter_var($email, FILTER_VALIDATE_EMAIL)
) {
  $fail('Google tidak mengembalikan informasi akun yang valid.');
}

try {
  $pdo->beginTransaction();

  $userStmt = $pdo->prepare(
    'SELECT id FROM auth.users WHERE id = :id AND email = :email AND deleted_at IS NULL LIMIT 1'
  );
  $userStmt->execute([
    'id' => $userId,
    'email' => $email
  ]);
  $authenticatedUserId = $userStmt->fetchColumn();
  if ($authenticatedUserId === false) {
    throw new RuntimeException('Authenticated Supabase user was not found in auth.users');
  }

  $profileStmt = $pdo->prepare(
    'SELECT id FROM public.profiles WHERE id = :id LIMIT 1'
  );
  $profileStmt->execute(['id' => $authenticatedUserId]);
  if ($profileStmt->fetchColumn() === false) {
    $metadata = $providerUser['user_metadata'] ?? [];
    $metadata = is_array($metadata) ? $metadata : [];
    $fullName = $metadata['full_name'] ?? $metadata['name'] ?? '';
    $avatarUrl = $metadata['avatar_url'] ?? $metadata['picture'] ?? '';

    $insertProfileStmt = $pdo->prepare("
      INSERT INTO public.profiles (id, full_name, avatar_url)
      VALUES (:id, :full_name, :avatar_url)
      ON CONFLICT (id) DO NOTHING
    ");
    $insertProfileStmt->execute([
      'id' => $authenticatedUserId,
      'full_name' => is_string($fullName) ? $fullName : '',
      'avatar_url' => is_string($avatarUrl) && str_starts_with($avatarUrl, 'https://') ? $avatarUrl : ''
    ]);
  }

  $profileStmt = $pdo->prepare("
    SELECT p.*, u.is_super_admin
    FROM public.profiles p
    JOIN auth.users u ON u.id = p.id
    WHERE u.id = :id
    LIMIT 1
  ");
  $profileStmt->execute(['id' => $authenticatedUserId]);
  $userProfile = $profileStmt->fetch(PDO::FETCH_ASSOC);
  if (!$userProfile) {
    throw new RuntimeException('Authenticated user profile could not be loaded');
  }

  $refreshToken = bin2hex(random_bytes(32));
  $tokenStmt = $pdo->prepare("
    INSERT INTO auth.refresh_tokens (instance_id, token, user_id, revoked,created_at)
    VALUES ('00000000-00000000-00000000-00000000', :token, :user_id, FALSE, NOW())
  ");
  $tokenStmt->execute([
    'token' => hash('sha256', $refreshToken),
    'user_id' => $authenticatedUserId
  ]);

  $pdo->commit();
  session_regenerate_id(true);
  $_SESSION['user'] = $userProfile;
  $_SESSION['refresh_token'] = $refreshToken;
  setcookie('remember_me', $refreshToken, [
    'expires' => time() + (86400 * 30),
    'path' => '/',
    'secure' => true,
    'httponly' => true,
  ]);

  header('Location: /dashboard');
  exit;
} catch (Throwable $e) {
  if ($pdo->inTransaction()) {
    $pdo->rollBack();
  }
  $fail('Google login tidak dapat diselesaikan. Silakan coba kembali.', $e->getMessage());
  header('Location: /login.php');
  exit;
}
