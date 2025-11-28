<?php
// Admin credentials and config
// Secure recommendation: set ADMIN_USERNAME and ADMIN_PASSWORD as environment variables on the server
$envUser = getenv('ADMIN_USERNAME');
$envPass = getenv('ADMIN_PASSWORD');
$sessionName = getenv('ADMIN_SESSION_NAME') ?: 'gleab_admin_session';

// If an env password is provided, prefer it (we will verify via password_verify when logging in)
if($envUser && $envPass){
  return [
    'username' => $envUser,
    // password_hash stored here for compatibility, but login will verify against plain env value if we can't verify
    'password_hash' => password_hash($envPass, PASSWORD_DEFAULT),
    'session_name' => $sessionName
  ];
}

// Fallback (development) - change before deploying
return [
  'username' => 'admin',
  // default dev password: ChangeMe123! — change this or (preferably) set ADMIN_PASSWORD in your environment
  'password_hash' => password_hash('ChangeMe123!', PASSWORD_DEFAULT),
  'session_name' => $sessionName
];
