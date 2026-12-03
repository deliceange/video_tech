<?php
/**
 * Shared upload helper for profile images.
 * Returns ['ok'=>true,'filename'=>...] or ['ok'=>false,'error'=>...].
 */
function upload_image(array $file, string $prefix = 'img'): array {
    if (!isset($file['name']) || $file['name'] === '' || (int)($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'filename' => ''];
    }

    if ((int)($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'Upload failed (code ' . (int)$file['error'] . ')'];
    }

    if (($file['size'] ?? 0) > (1024 * 1024 * 5)) {
        return ['ok' => false, 'error' => 'Image is too large (max 5MB)'];
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['png', 'jpeg', 'gif', 'jpg'];
    if (!in_array($ext, $allowed, true)) {
        return ['ok' => false, 'error' => 'File type is not allowed'];
    }

    $uploadDir = __DIR__ . '/image';
    if (!is_dir($uploadDir)) {
        @mkdir($uploadDir, 0777, true);
    }
    if (!is_dir($uploadDir) || !is_writable($uploadDir)) {
        return ['ok' => false, 'error' => 'Image folder is not writable. Set permissions on /image (chmod 777).'];
    }

    $safePrefix = preg_replace('/[^a-z0-9]/i', '', $prefix);
    if ($safePrefix === '') {
        $safePrefix = 'img';
    }
    $filename = $safePrefix . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
    $dest = $uploadDir . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return ['ok' => false, 'error' => 'File was not uploaded (permission denied on image folder?)'];
    }

    @chmod($dest, 0644);
    return ['ok' => true, 'filename' => $filename];
}
