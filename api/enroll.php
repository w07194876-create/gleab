<?php
// Lightweight enrolment handler — saves to data/enrollments.json
if($_SERVER['REQUEST_METHOD'] !== 'POST'){
  http_response_code(405);
  echo 'Method not allowed';
  exit;
}

function safe($key){ return trim(htmlspecialchars($_POST[$key] ?? '')); }

$fullname = safe('fullname');
$email = safe('email');
$phone = safe('phone');
$course = safe('course');
$notes = safe('notes');

$errors = [];
if(!$fullname) $errors[] = 'Full name is required';
if(!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
if(!$phone) $errors[] = 'Phone is required';
if(!$course) $errors[] = 'Course selection is required';

if(!empty($errors)){
  header('Location: /admissions.php?success=0&errors=' . urlencode(implode('; ', $errors)));
  exit;
}

$entry = [
  'fullname'=>$fullname,
  'email'=>$email,
  'phone'=>$phone,
  'course'=>$course,
  'notes'=>$notes,
  'received'=>date('c'),
  'ip'=>$_SERVER['REMOTE_ADDR'] ?? null
];

$file = __DIR__ . '/../data/enrollments.json';
$all = [];
if(file_exists($file)){
  $json = @file_get_contents($file);
  $all = $json ? json_decode($json, true) : [];
}
$all[] = $entry;
@file_put_contents($file, json_encode($all, JSON_PRETTY_PRINT));

// In production you may send a confirmation email here.

header('Location: /admissions.php?success=1');
exit;
