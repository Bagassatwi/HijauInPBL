<?php

header('Content-Type: application/json');
require_once APP_DIR . '/utils/connection.php';
require_once APP_DIR . '/dashboard/services/image_upload.php';
require_once __DIR__ . '/community.php';
$userId = $_SESSION['user']['id'] ?? '';
$communityId = $_POST['community_id'] ?? '';
if (empty($userId)) {
  http_response_code(401);
  echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu.']);
  exit;
}
if (!isCommunityOwner($userId, fetchCommunityById($communityId) ?? [])) {
  http_response_code(403);
  echo json_encode(['success' => false, 'message' => 'Hanya pemilik yang dapat membuat event.']);
  exit;
}
$payload = $_POST;
try {
  if (isset($_FILES['image']) && (int) $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
    $payload['image'] = uploadDashboardImage($_FILES['image']);
  }
  $result = createCommunityEvent($userId, $communityId, $payload);
} catch (Throwable $e) {
  $result = ['success' => false, 'message' => 'Gagal mengunggah gambar event: ' . $e->getMessage()];
}
http_response_code($result['success'] ? 200 : 403);
echo json_encode($result);
