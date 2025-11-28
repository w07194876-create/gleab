<?php
// Lightweight contact form handler — saves to data/contact_submissions.json and optionally sends email
if($_SERVER['REQUEST_METHOD'] !== 'POST'){
  http_response_code(405);
  echo 'Method not allowed';
  exit;
}

function safe($key){ return trim(htmlspecialchars($_POST[$key] ?? '')); }

$name = safe('name');
$email = safe('email');
$subject = safe('subject');
$message = safe('message');

$errors = [];
if(!$name) $errors[] = 'Name is required';
if(!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
if(!$message) $errors[] = 'Message cannot be empty';

if(!empty($errors)){
  // redirect back with errors
  header('Location: /contact.php?success=0&errors=' . urlencode(implode('; ', $errors)));
  exit;
}

$entry = [
  'name'=>$name,
  'email'=>$email,
  'subject'=>$subject,
  'message'=>$message,
  'received'=>date('c'),
  'ip'=>$_SERVER['REMOTE_ADDR'] ?? null
];

$file = __DIR__ . '/../data/contact_submissions.json';
$all = [];
if(file_exists($file)){
  $json = @file_get_contents($file);
  $all = $json ? json_decode($json, true) : [];
}
$all[] = $entry;
@file_put_contents($file, json_encode($all, JSON_PRETTY_PRINT));

// TODO: add mailing logic using configured email in production

header('Location: /contact.php?success=1');
exit;
