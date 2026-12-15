<?php

function uploadDashboardImage(array $file): string {
  $uploadError = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
  if ($uploadError === UPLOAD_ERR_INI_SIZE || $uploadError === UPLOAD_ERR_FORM_SIZE) {
    throw new RuntimeException('Ukuran gambar maksimal 2MB.');
  }
  if ($uploadError !== UPLOAD_ERR_OK) {
    throw new RuntimeException('Upload gambar gagal. Silakan pilih gambar kembali.');
  }

  $tmpName = (string) ($file['tmp_name'] ?? '');
  if ($tmpName === '' || !is_uploaded_file($tmpName)) {
    throw new RuntimeException('File gambar tidak valid.');
  }
  if ((int) ($file['size'] ?? 0) > 2 * 1024 * 1024) {
    throw new RuntimeException('Ukuran gambar maksimal 2MB.');
  }

  if (!function_exists('finfo_open')) {
    throw new RuntimeException('PHP Fileinfo tidak tersedia untuk memvalidasi gambar.');
  }

  $finfo = finfo_open(FILEINFO_MIME_TYPE);
  if ($finfo === false) {
    throw new RuntimeException('Gagal memvalidasi tipe gambar.');
  }
  $mimeType = finfo_file($finfo, $tmpName);

  $allowedTypes = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp',
    'image/gif' => 'gif',
  ];
  if (!isset($allowedTypes[$mimeType])) {
    throw new RuntimeException('Format gambar harus JPG, PNG, WEBP, atau GIF.');
  }

  $projectUrl = getenv('PROJECT_URL');
  $serviceRoleKey = getenv('SUPABASE_SERVICE_ROLE_KEY');
  if (empty($projectUrl) || empty($serviceRoleKey)) {
    throw new RuntimeException('Konfigurasi Supabase belum tersedia.');
  }
  if (!function_exists('curl_init')) {
    throw new RuntimeException('PHP cURL tidak tersedia untuk upload gambar.');
  }

  $bucket = 'HijauInBucket';
  $objectName = 'dashboard_' . bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mimeType];
  $uploadUrl = rtrim($projectUrl, '/') . '/storage/v1/object/' . rawurlencode($bucket) . '/' . rawurlencode($objectName);
  $curlFile = new CURLFile($tmpName, $mimeType, basename((string) ($file['name'] ?? $objectName)));
  $ch = curl_init($uploadUrl);
  curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POSTFIELDS => ['file' => $curlFile],
    CURLOPT_HTTPHEADER => [
      'Authorization: Bearer ' . $serviceRoleKey,
      'apikey: ' . $serviceRoleKey,
    ],
    CURLOPT_CAINFO => APP_DIR . '/cacert-2026-09-25.pem',
  ]);

  $response = curl_exec($ch);
  $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
  $curlError = curl_error($ch);

  if ($response === false || $curlError !== '' || $httpCode >= 400) {
    throw new RuntimeException('Upload ke Supabase gagal: ' . ($curlError ?: $response ?: 'HTTP ' . $httpCode));
  }

  return rtrim($projectUrl, '/') . '/storage/v1/object/public/' . rawurlencode($bucket) . '/' . rawurlencode($objectName);
}
