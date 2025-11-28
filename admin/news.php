<?php
require_once __DIR__ . '/../inc/auth.php';
require_admin();

$file = __DIR__ . '/../data/news.json';
$news = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

if($_SERVER['REQUEST_METHOD'] === 'POST'){
  include_once __DIR__ . '/../inc/csrf.php';
  if(!validate_csrf()){ header('Location: /admin/news.php?err=csrf'); exit; }
  // handle delete
  if(!empty($_POST['action']) && $_POST['action'] === 'delete' && !empty($_POST['id'])){
    $id = $_POST['id'];
    foreach($news as $k=>$n) if($n['id'] === $id){
      // delete image if exists
      if(!empty($n['image'])){ include_once __DIR__ . '/../inc/media.php'; media_delete($n['image']); }
      array_splice($news,$k,1);
      copy($file, $file . '.bak.' . date('Ymd_His'));
      file_put_contents($file, json_encode($news, JSON_PRETTY_PRINT));
      break;
    }
    header('Location: /admin/news.php'); exit;
  }
}

include __DIR__ . '/../inc/header.php';
?>
<main id="main" class="container mx-auto px-6 py-14">
  <header class="flex items-center justify-between">
    <h1 class="text-2xl font-bold text-[#1B5E20]">Manage news & events</h1>
    <div class="flex gap-2">
      <a href="/admin/news_edit.php" class="btn-primary">Add news</a>
      <a href="/admin/" class="text-sm text-gray-600">Back</a>
    </div>
  </header>

  <section class="mt-6">
    <div class="grid gap-3">
      <?php foreach($news as $n): ?>
        <div class="p-3 border rounded bg-white flex justify-between items-start">
          <div>
            <div class="font-semibold"><?php echo htmlspecialchars($n['title']); ?> <span class="text-xs text-gray-400"><?php echo htmlspecialchars($n['date']); ?></span></div>
            <div class="text-sm text-gray-600 mt-1"><?php echo htmlspecialchars($n['excerpt']); ?></div>
          </div>
          <div class="flex gap-2 items-center">
            <a href="/news_detail.php?id=<?php echo urlencode($n['id']); ?>" class="text-sm text-gray-600">View</a>
            <a href="/admin/news_edit.php?id=<?php echo urlencode($n['id']); ?>" class="text-sm text-[#1B5E20]">Edit</a>
            <form method="post" onsubmit="return confirm('Delete this news item?');" style="display:inline">
              <?php echo csrf_field(); ?>
              <input type="hidden" name="action" value="delete" />
              <input type="hidden" name="id" value="<?php echo htmlspecialchars($n['id']); ?>" />
              <button class="text-sm text-red-600">Delete</button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
</main>
<?php include __DIR__ . '/../inc/footer.php'; ?>
