<?php
// Simple media helper for uploads. Use move_uploaded_file safely and validate images.
function media_upload_dir($sub = ''){
  $base = __DIR__ . '/../assets/uploads';
  if($sub) $base .= '/' . trim($sub, '/');
  if(!is_dir($base)) mkdir($base, 0755, true);
  return $base;
}

function media_validate_image($file){
  // $file is an element of $_FILES
  $maxBytes = 5 * 1024 * 1024; // 5MB
  if(!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) return 'No uploaded file';
  if($file['size'] > $maxBytes) return 'File is too large (max 5MB)';

  $finfo = finfo_open(FILEINFO_MIME_TYPE);
  $mime = finfo_file($finfo, $file['tmp_name']);
  finfo_close($finfo);

  $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/svg+xml'=>'svg'];
  if(!array_key_exists($mime, $allowed)) return 'Invalid image type. Allowed: jpg, png, webp, svg';

  return true;
}

function media_save_image($file, $subdir = '', $name = null){
  $v = media_validate_image($file);
  if($v !== true) return [ 'error' => $v ];

  $finfo = finfo_open(FILEINFO_MIME_TYPE);
  $mime = finfo_file($finfo, $file['tmp_name']);
  finfo_close($finfo);

  $exts = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/svg+xml'=>'svg'];
  $ext = $exts[$mime] ?? 'bin';

  $dir = media_upload_dir($subdir);
  $name = $name ? preg_replace('/[^a-z0-9\-_.]/i','-', $name) : bin2hex(random_bytes(8));
  $filename = $name . '.' . $ext;
  $dest = $dir . '/' . $filename;

  // ensure unique
  $i = 1;
  while(file_exists($dest)){
    $filename = $name . '-' . $i . '.' . $ext;
    $dest = $dir . '/' . $filename;
    $i++;
  }

  if(!move_uploaded_file($file['tmp_name'], $dest)) return ['error' => 'Failed to move uploaded file'];

  // return web path
  $web = '/assets/uploads' . ($subdir ? '/' . trim($subdir,'/') : '') . '/' . $filename;
  return ['path' => $web, 'filename' => $filename];
}

function media_delete($webpath){
  // safe delete for uploaded files - must start with /assets/uploads
  if(!$webpath) return false;
  if(strpos($webpath, '/assets/uploads') !== 0) return false;
  $abs = __DIR__ . '/..' . $webpath;
  if(file_exists($abs)) return unlink($abs);
  return false;
}
