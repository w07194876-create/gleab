<?php
session_start();

$cfg = include __DIR__ . '/admin.php';

function is_admin(){
  global $cfg;
  return (isset($_SESSION[$cfg['session_name']]) && $_SESSION[$cfg['session_name']] === true);
}

function require_admin(){
  if(!is_admin()){
    header('Location: /admin/login.php');
    exit;
  }
}

function admin_logout(){
  global $cfg;
  unset($_SESSION[$cfg['session_name']]);
  session_destroy();
}
