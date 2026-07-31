<?php
declare(strict_types=1);
$projectRoot = dirname(__DIR__, 3); $appRoot = is_dir($projectRoot . '/src') ? $projectRoot : $projectRoot . '/_leftwindow_app'; require $appRoot . '/src/bootstrap.php';
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT); if (!$id) { http_response_code(404); exit; }
$sql = current_admin() ? 'SELECT image_path FROM museum_photos WHERE id = :id' : "SELECT image_path FROM museum_photos WHERE id = :id AND status = 'published' AND published_at <= NOW()";
$query = db()->prepare($sql); $query->execute(['id'=>$id]); $filename = (string) ($query->fetchColumn() ?: '');
if ($filename === '' || basename($filename) !== $filename) { http_response_code(404); exit; }
$path = $appRoot . '/storage/uploads/museum/' . $filename; if (!is_file($path)) { http_response_code(404); exit; }
$mime = (new finfo(FILEINFO_MIME_TYPE))->file($path); if (!in_array($mime, ['image/jpeg','image/png','image/webp'], true)) { http_response_code(404); exit; }
header('Content-Type: ' . $mime); header('Content-Length: ' . filesize($path)); header('Cache-Control: public, max-age=86400'); header('X-Content-Type-Options: nosniff'); readfile($path);
