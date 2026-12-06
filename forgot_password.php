<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
require_once __DIR__ . '/utils/connection.php';
require_once __DIR__ . '/utils/sendEmail.php';

if (empty($_SESSION['password_reset_csrf'])) {
  $_SESSION['password_reset_csrf'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $csrfToken = $_POST['csrf_token'] ?? '';
  if (!is_string($csrfToken) || !hash_equals($_SESSION['password_reset_csrf'], $csrfToken)) {
    $_SESSION['error'] = 'Permintaan tidak valid. Silakan coba kembali.';
  } elseif (($_POST['action'] ?? '') === 'request_code') {
    $emailInput = $_POST['email'] ?? '';
    $email = is_string($emailInput) ? trim($emailInput) : '';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $_SESSION['error'] = 'Masukkan alamat email yang valid.';
    } else {
      try {
        $userStmt = $pdo->prepare(
          'SELECT id FROM auth.users WHERE email = :email AND deleted_at IS NULL LIMIT 1'
        );
        $userStmt->execute(['email' => $email]);
        $userId = $userStmt->fetchColumn();

        if ($userId !== false) {
          $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
          $otpHash = password_hash($otp, PASSWORD_DEFAULT);

          $otpStmt = $pdo->prepare("
            INSERT INTO public.password_reset_otps (user_id, otp_hash, expires_at, attempts, created_at)
            VALUES (:user_id, :otp_hash, NOW() + INTERVAL '10 minutes', 0, NOW())
            ON CONFLICT (user_id) DO UPDATE
              SET otp_hash = EXCLUDED.otp_hash,
                  expires_at = EXCLUDED.expires_at,
                  attempts = 0,
                  created_at = NOW()
              WHERE public.password_reset_otps.created_at < NOW() - INTERVAL '60 seconds'
            RETURNING user_id
          ");
          $otpStmt->execute([
            'user_id' => $userId,
            'otp_hash' => $otpHash
          ]);

          if ($otpStmt->fetchColumn() !== false) {
            $subject = 'Kode OTP Reset Kata Sandi HijauIn';
            $message = "Gunakan kode OTP berikut untuk mengatur ulang kata sandi HijauIn:\n\n"
              . $otp
              . "\n\nKode berlaku selama 10 menit dan hanya dapat digunakan satu kali.";
            $mailResult = sendGmailWithCurl($email, $subject, $message);

            if (!$mailResult['success']) {
              error_log(
                'Password reset email delivery failed for user ID '
                  . $userId . ': ' . $mailResult['error']
              );
            }
          }
        }

        $_SESSION['password_reset_email'] = $email;
        $_SESSION['password_reset_stage'] = 'reset';
        $_SESSION['success'] = 'Jika email tersebut terdaftar, kode OTP akan dikirim. Periksa kotak masuk dan folder spam.';
      } catch (PDOException $e) {
        error_log('Password reset request failed: ' . $e->getMessage());
        $_SESSION['error'] = 'Permintaan reset kata sandi tidak dapat diproses saat ini.';
      }
    }
  } elseif (($_POST['action'] ?? '') === 'reset_password') {
    $email = $_SESSION['password_reset_email'] ?? '';
    $otpInput = $_POST['otp'] ?? '';
    $passwordInput = $_POST['password'] ?? '';
    $confirmPasswordInput = $_POST['confirm_password'] ?? '';
    $otp = is_string($otpInput) ? trim($otpInput) : '';
    $password = is_string($passwordInput) ? $passwordInput : '';
    $confirmPassword = is_string($confirmPasswordInput) ? $confirmPasswordInput : '';

    if (!is_string($email) || $email === '') {
      $_SESSION['error'] = 'Mulai proses reset dengan memasukkan email terlebih dahulu.';
      unset($_SESSION['password_reset_stage']);
    } elseif (!preg_match('/^\d{6}$/D', $otp)) {
      $_SESSION['error'] = 'Masukkan kode OTP 6 digit yang valid.';
    } elseif (strlen($password) < 8) {
      $_SESSION['error'] = 'Kata sandi minimal 8 karakter.';
    } elseif ($password !== $confirmPassword) {
      $_SESSION['error'] = 'Konfirmasi kata sandi tidak cocok.';
    } else {
      try {
        $pdo->beginTransaction();

        $otpStmt = $pdo->prepare("
          SELECT u.id, r.otp_hash, r.attempts, (r.expires_at > NOW()) AS is_unexpired
          FROM auth.users u
          JOIN public.password_reset_otps r ON r.user_id = u.id
          WHERE u.email = :email AND u.deleted_at IS NULL
          FOR UPDATE OF r
        ");
        $otpStmt->execute(['email' => $email]);
        $reset = $otpStmt->fetch(PDO::FETCH_ASSOC);

        if (
          !$reset
          || (int) $reset['attempts'] >= 5
          || !filter_var($reset['is_unexpired'], FILTER_VALIDATE_BOOLEAN)
          || !password_verify($otp, $reset['otp_hash'])
        ) {
          if ($reset && (int) $reset['attempts'] < 5 && filter_var($reset['is_unexpired'], FILTER_VALIDATE_BOOLEAN)) {
            $attemptStmt = $pdo->prepare(
              'UPDATE public.password_reset_otps SET attempts = attempts + 1 WHERE user_id = :user_id'
            );
            $attemptStmt->execute(['user_id' => $reset['id']]);
          }
          $pdo->commit();
          $_SESSION['error'] = 'Kode OTP tidak valid atau sudah kedaluwarsa. Minta kode baru jika diperlukan.';
        } else {
          $passwordHash = password_hash($password, PASSWORD_DEFAULT);
          $updateStmt = $pdo->prepare(
            'UPDATE auth.users SET encrypted_password = :password, updated_at = NOW() WHERE id = :user_id'
          );
          $updateStmt->execute([
            'password' => $passwordHash,
            'user_id' => $reset['id']
          ]);

          $deleteStmt = $pdo->prepare(
            'DELETE FROM public.password_reset_otps WHERE user_id = :user_id'
          );
          $deleteStmt->execute(['user_id' => $reset['id']]);
          $pdo->commit();

          unset($_SESSION['password_reset_email'], $_SESSION['password_reset_stage']);
          $_SESSION['success'] = 'Kata sandi berhasil diubah. Silakan masuk dengan kata sandi baru.';
          header('Location: /login.php');
          exit;
        }
      } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
          $pdo->rollBack();
        }
        error_log('Password reset failed: ' . $e->getMessage());
        $_SESSION['error'] = 'Kata sandi tidak dapat diubah saat ini. Silakan coba kembali.';
      }
    }
  } else {
    $_SESSION['error'] = 'Permintaan tidak valid. Silakan coba kembali.';
  }

  header('Location: /forgot_password.php');
  exit;
}

$error = $_SESSION['error'] ?? '';
$success = $_SESSION['success'] ?? '';
$showResetForm = ($_SESSION['password_reset_stage'] ?? '') === 'reset';
unset($_SESSION['error'], $_SESSION['success']);
include __DIR__ . '/components/auth/layouthead.php';
?>

<main class="min-h-screen flex items-center justify-center px-6 py-12">
  <section class="w-full max-w-xl rounded-[40px] border border-gray-100 bg-white p-10 shadow-2xl shadow-[#11773D]/10 lg:p-14">
    <a href="/login.php" class="mb-10 inline-flex items-center gap-3">
      <img src="/assets/icon.webp" alt="" class="h-12 w-12 object-contain" />
      <span class="text-2xl font-bold text-[#11773D]">HijauIn</span>
    </a>

    <div class="mb-6 flex h-20 w-20 items-center justify-center rounded-2xl bg-[#11773D]/10 text-2xl text-[#11773D]">
      <i class="fa-solid <?= $showResetForm ? 'fa-shield-halved' : 'fa-envelope' ?>"></i>
    </div>
    <h1 class="mb-2 text-3xl font-bold text-[#0B0F1F]">
      <?= $showResetForm ? 'Verifikasi dan atur ulang kata sandi' : 'Lupa kata sandi?' ?>
    </h1>
    <p class="mb-8 text-gray-500">
      <?= $showResetForm
        ? 'Masukkan kode OTP dari email dan buat kata sandi baru.'
        : 'Masukkan email akunmu. Kami akan mengirimkan kode OTP untuk verifikasi.' ?>
    </p>

    <?php if ($error !== ''): ?>
      <div role="alert" class="mb-6 rounded-2xl border border-red-200 bg-red-100 p-4 text-sm text-red-700">
        <?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
      </div>
    <?php endif; ?>

    <?php if ($success !== ''): ?>
      <div role="status" class="mb-6 rounded-2xl border border-green-200 bg-green-100 p-4 text-sm text-green-700">
        <?= htmlspecialchars($success, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
      </div>
    <?php endif; ?>

    <?php if ($showResetForm): ?>
      <form method="POST" action="/forgot_password.php" class="flex flex-col gap-5">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['password_reset_csrf'], ENT_QUOTES, 'UTF-8') ?>" />
        <input type="hidden" name="action" value="reset_password" />

        <div class="flex flex-col gap-2">
          <label for="otp" class="font-bold text-[#0B0F1F]">Kode OTP</label>
          <input id="otp" name="otp" type="text" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" required placeholder="Masukkan 6 digit kode" class="w-full rounded-2xl border border-gray-200 px-4 py-4 text-base font-semibold outline-none transition-colors focus:border-[#11773D]" />
        </div>

        <div class="flex flex-col gap-2">
          <label for="password" class="font-bold text-[#0B0F1F]">Kata sandi baru</label>
          <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required placeholder="Minimal 8 karakter" class="w-full rounded-2xl border border-gray-200 px-4 py-4 text-base font-semibold outline-none transition-colors focus:border-[#11773D]" />
        </div>

        <div class="flex flex-col gap-2">
          <label for="confirm_password" class="font-bold text-[#0B0F1F]">Konfirmasi kata sandi</label>
          <input id="confirm_password" name="confirm_password" type="password" minlength="8" autocomplete="new-password" required placeholder="Ulangi kata sandi baru" class="w-full rounded-2xl border border-gray-200 px-4 py-4 text-base font-semibold outline-none transition-colors focus:border-[#11773D]" />
        </div>

        <button type="submit" class="w-full rounded-2xl bg-[#11773D] py-4 font-bold text-white transition hover:bg-[#0b5f31]">
          Ubah Kata Sandi
        </button>
      </form>

      <form method="POST" action="/forgot_password.php" class="mt-4 text-center">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['password_reset_csrf'], ENT_QUOTES, 'UTF-8') ?>" />
        <input type="hidden" name="action" value="request_code" />
        <input type="hidden" name="email" value="<?= htmlspecialchars($_SESSION['password_reset_email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" />
        <button type="submit" class="font-bold text-[#11773D] hover:underline">Kirim ulang kode OTP</button>
      </form>
    <?php else: ?>
      <form method="POST" action="/forgot_password.php" class="flex flex-col gap-5">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['password_reset_csrf'], ENT_QUOTES, 'UTF-8') ?>" />
        <input type="hidden" name="action" value="request_code" />

        <div class="flex flex-col gap-2">
          <label for="email" class="font-bold text-[#0B0F1F]">Email</label>
          <input id="email" name="email" type="email" autocomplete="email" required placeholder="Masukkan email terdaftar kamu" class="w-full rounded-2xl border border-gray-200 px-4 py-4 text-base font-semibold outline-none transition-colors focus:border-[#11773D]" />
        </div>

        <button type="submit" class="w-full rounded-2xl bg-[#11773D] py-4 font-bold text-white transition hover:bg-[#0b5f31]">
          Kirim Kode OTP
        </button>
      </form>
    <?php endif; ?>

    <p class="mt-8 text-center font-semibold text-gray-600">
      Ingat kata sandi? <a href="/login.php" class="font-bold text-[#11773D] hover:underline">Kembali masuk</a>
    </p>
  </section>
</main>

<?php include __DIR__ . '/components/auth/layoutclose.php'; ?>