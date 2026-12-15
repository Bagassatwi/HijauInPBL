<?php
function createLoginContext(PDO $pdo, string $userId): array
{
  $refreshToken = bin2hex(random_bytes(32));
  $tokenStmt = $pdo->prepare("
    INSERT INTO auth.refresh_tokens (
      instance_id,
      token,
      user_id,
      revoked,
      created_at
    ) VALUES (
      '00000000-00000000-00000000-00000000',
      :token,
      :user_id,
      FALSE,
      NOW()
    )
  ");
  $tokenStmt->execute([
    'token' => hash('sha256', $refreshToken),
    'user_id' => $userId
  ]);

  $profileStmt = $pdo->prepare("
    SELECT pro.*, au.is_super_admin
    FROM public.profiles pro
    JOIN auth.users au ON au.id = pro.id
    WHERE au.id = :id
  ");
  $profileStmt->execute(['id' => $userId]);

  return [
    'user' => $profileStmt->fetch(PDO::FETCH_ASSOC),
    'refresh_token' => $refreshToken
  ];
}

function startLoginSession(array $loginContext): void
{
  session_regenerate_id(true);
  $_SESSION['user'] = $loginContext['user'];
  $_SESSION['refresh_token'] = $loginContext['refresh_token'];

  setcookie('remember_me', $loginContext['refresh_token'], [
    'expires' => time() + 86400 * 30,
    'path' => '/',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Strict'
  ]);
}
