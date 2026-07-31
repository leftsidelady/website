<?php
declare(strict_types=1);
$projectRoot = dirname(__DIR__, 4); $appRoot = is_dir($projectRoot . '/src') ? $projectRoot : $projectRoot . '/_leftwindow_app'; require $appRoot . '/src/bootstrap.php'; require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf_token($_POST['csrf_token'] ?? null)) { http_response_code(405); exit('Method Not Allowed'); }
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT); $status = (string) ($_POST['status'] ?? 'pending');
if ($id && ($_POST['action'] ?? '') === 'delete') { db()->prepare('DELETE FROM photo_comments WHERE id = :id')->execute(['id'=>$id]); flash('success', 'コメントを削除しました。'); }
elseif ($id && in_array($status, ['visible','hidden','spam'], true)) { db()->prepare('UPDATE photo_comments SET status = :status WHERE id = :id')->execute(['status'=>$status,'id'=>$id]); flash('success', 'コメントを処理しました。'); }
redirect('/admin/museum/');
