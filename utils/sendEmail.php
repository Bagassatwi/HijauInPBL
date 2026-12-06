<?php
function sendGmailWithCurl(string $to, string $subject, string $body): array {
  if (!function_exists('curl_init')) {
    return ['success' => false, 'error' => 'The PHP cURL extension is not enabled'];
  }

  $gmailUser = getenv('GMAIL_USER');
  $gmailPass = getenv('GMAIL_APP_PASSWORD');

  if (!$gmailUser || !$gmailPass) {
    return ['success' => false, 'error' => 'Missing GMAIL_USER or GMAIL_APP_PASSWORD'];
  }
  if (!filter_var($gmailUser, FILTER_VALIDATE_EMAIL) || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
    return ['success' => false, 'error' => 'Invalid sender or recipient email address'];
  }

  $date = date('r');
  $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
  $normalizedBody = str_replace(["\r\n", "\r"], "\n", $body);
  $rawMessage = "Date: {$date}\r\n"
    . "To: <{$to}>\r\n"
    . "From: HijauIn <{$gmailUser}>\r\n"
    . "Subject: {$encodedSubject}\r\n"
    . "Content-Type: text/plain; charset=UTF-8\r\n"
    . "Content-Transfer-Encoding: 8bit\r\n\r\n"
    . str_replace("\n", "\r\n", $normalizedBody)
    . "\r\n";

  $stream = fopen('php://temp', 'r+');
  if ($stream === false) {
    return ['success' => false, 'error' => 'Could not create the email message stream'];
  }

  fwrite($stream, $rawMessage);
  rewind($stream);

  $ch = curl_init('smtps://smtp.gmail.com:465');
  if ($ch === false) {
    fclose($stream);
    return ['success' => false, 'error' => 'Could not initialize cURL'];
  }

  curl_setopt_array($ch, [
    CURLOPT_USE_SSL        => CURLUSESSL_ALL,
    CURLOPT_USERNAME       => $gmailUser,
    CURLOPT_PASSWORD       => $gmailPass,
    CURLOPT_MAIL_FROM      => "<{$gmailUser}>",
    CURLOPT_MAIL_RCPT      => ["<{$to}>"],
    CURLOPT_READFUNCTION   => static function ($handle, $fd, $length) use ($stream) {
      $data = fread($stream, $length);
      return $data === false ? 0 : $data;
    },
    CURLOPT_UPLOAD         => true,
    CURLOPT_INFILESIZE     => strlen($rawMessage),
    CURLOPT_RETURNTRANSFER => true,
    // CURLOPT_CONNECTTIMEOUT => 10,
    // CURLOPT_TIMEOUT        => 30,
    // CURLOPT_SSL_VERIFYPEER => true,
    // CURLOPT_SSL_VERIFYHOST => 2,
    CURLOPT_CAINFO => APP_DIR . '/cacert-2026-09-25.pem',
  ]);

  $result = curl_exec($ch);
  $error = curl_error($ch);
  $errno = curl_errno($ch);
  fclose($stream);

  if ($result === false || $errno !== 0) {
    return ['success' => false, 'error' => "cURL Error ({$errno}): {$error}"];
  }

  return ['success' => true, 'message' => 'Email sent successfully'];
}
