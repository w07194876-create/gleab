<?php
$cfg = include __DIR__ . '/../inc/admin.php';
session_start();
include_once __DIR__ . '/../inc/csrf.php';

// If already logged in, redirect to dashboard
if(isset($_SESSION[$cfg['session_name']]) && $_SESSION[$cfg['session_name']] === true){
  header('Location: /admin/'); exit;
}

$error = null;
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  if(!validate_csrf()){
    $error = 'Invalid form submission (security token mismatch)';
  } else {
  $user = $_POST['username'] ?? '';
  $pass = $_POST['password'] ?? '';
  if($user === $cfg['username'] && password_verify($pass, $cfg['password_hash'])){
    $_SESSION[$cfg['session_name']] = true;
    header('Location: /admin/'); exit;
  }
  $error = 'Invalid username or password';
}

include __DIR__ . '/../inc/header.php';
?>
<main id="main" class="container mx-auto px-6 py-20">
  <div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow">
    <h1 class="text-xl font-bold text-[#1B5E20]">Admin login</h1>
    <?php if($error): ?>
      <div class="mt-3 p-2 text-sm bg-[#fff6f6] border-l-4 border-red-400 text-[#8B0000]"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <form method="post" class="mt-4 space-y-3">
      <?php echo csrf_field(); ?>
      <label class="block text-sm">Username
        <input name="username" required class="w-full px-3 py-2 border rounded mt-1" />
      </label>
      <label class="block text-sm">Password
        <input name="password" type="password" required class="w-full px-3 py-2 border rounded mt-1" />
      </label>
      <div class="flex items-center justify-between">
        <button class="btn-primary" type="submit">Sign in</button>
        <a href="/" class="text-sm text-gray-600">Return to site</a>
      </div>
    </form>
    <div class="text-xs text-gray-500 mt-3">Default admin user: <strong>admin</strong>. Change credentials in <code>inc/admin.php</code> before deployment.</div>
  </div>
</main>
<?php include __DIR__ . '/../inc/footer.php'; ?>
