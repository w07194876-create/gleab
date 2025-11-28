<?php
session_start();
$cfg = include __DIR__ . '/../inc/admin.php';
$_SESSION[$cfg['session_name']] = true;
ob_start();
include __DIR__ . '/../admin/site.php';
$html = ob_get_clean();
if(preg_match('/<input[^>]*name="site_title"[^>]*>/i', $html, $m)){
  echo $m[0] . "\n";
  // Also show full value attr
  if(preg_match('/value="([^"]*)"/i', $m[0], $v)) echo "VALUE=>" . $v[1] . "\n";
} else {
  echo "NO SITE TITLE INPUT FOUND\n";
}
