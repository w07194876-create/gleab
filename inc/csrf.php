<?php
// Basic CSRF helper
if(session_status() !== PHP_SESSION_ACTIVE) session_start();

function csrf_token(){
  if(empty($_SESSION['__csrf_token'])){
    $_SESSION['__csrf_token'] = bin2hex(random_bytes(24));
  }
  return $_SESSION['__csrf_token'];
}

function csrf_field(){
  $t = htmlspecialchars(csrf_token());
  return "<input type=\"hidden\" name=\"__csrf\" value=\"$t\">";
}

function validate_csrf(){
  if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $sent = $_POST['__csrf'] ?? '';
    if(!$sent) return false;
    return hash_equals($_SESSION['__csrf_token'] ?? '', $sent);
  }
  return true;
}
