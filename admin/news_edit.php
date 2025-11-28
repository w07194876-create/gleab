<?php
require_once __DIR__ . '/../inc/auth.php';
require_admin();

$file = __DIR__ . '/../data/news.json';
$news = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

// if an id was passed we'll try to load the existing item; otherwise use defaults
$isEdit = false;
$errors = [];
$item = [
  'id' => '', 'title' => '', 'date' => date('Y-m-d'), 'category' => '', 'excerpt' => '', 'content' => '', 'image' => null
];

if(!empty($_GET['id'])){
  $found = false;
  foreach($news as $n){ if($n['id'] === $_GET['id']){ $item = $n; $isEdit = true; $found = true; break; } }
  if(!$found){
    $errors[] = 'News item not found: ' . htmlspecialchars($_GET['id']);
  }
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
  include_once __DIR__ . '/../inc/csrf.php';
  if(!validate_csrf()){ header('Location: /admin/news_edit.php?err=csrf'); exit; }

  // incoming fields
  $orig = $_POST['orig_id'] ?? '';
  $id = trim($_POST['id'] ?? '');
  $title = trim($_POST['title'] ?? '');
  $date = trim($_POST['date'] ?? date('Y-m-d'));
  $category = trim($_POST['category'] ?? '');
  $excerpt = trim($_POST['excerpt'] ?? '');
  $content = trim($_POST['content'] ?? '');

  // generate id from title if empty
  if(!$id){
    $id = strtolower(preg_replace('/[^a-z0-9]+/i','-', trim($title)));
    $id = trim($id, '-');
    if(!$id) $id = bin2hex(random_bytes(4));
  }

  // ensure unique id when creating and duplicate
  if(!$orig){
    $exists = array_filter($news, function($n) use($id){ return $n['id'] === $id; });
    if($exists) $id .= '-' . time();
  }

  // handle image upload/remove
  include_once __DIR__ . '/../inc/media.php';
  $image = $item['image'] ?? null;
  if(!empty($_POST['remove_image'])){
    if(!empty($image)) media_delete($image);
    $image = null;
  }
  if(!empty($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK){
    $saved = media_save_image($_FILES['image'], 'news', $id);
    if(!empty($saved['error'])){
      $err = $saved['error'];
    } else {
      // delete old image
      if(!empty($image)) media_delete($image);
      $image = $saved['path'];
    }
  }

  // build item
  $newItem = [
    'id' => $id,
    'title' => $title,
    'date' => $date,
    'category' => $category,
    'excerpt' => $excerpt,
    'content' => $content,
    'image' => $image
  ];

  if($orig){
    // update existing
    foreach($news as $k=>$n) if($n['id'] === $orig){
      $news[$k] = $newItem; break;
    }
  } else {
    // insert at top
    array_unshift($news, $newItem);
  }

  // backup and save
  copy($file, $file . '.bak.' . date('Ymd_His'));
  file_put_contents($file, json_encode($news, JSON_PRETTY_PRINT));

  header('Location: /admin/news.php'); exit;
}

include __DIR__ . '/../inc/header.php';
?>
<main id="main" class="container mx-auto px-6 py-14">
  <header class="flex items-center justify-between">
    <h1 class="text-2xl font-bold text-[#1B5E20]"><?php echo $isEdit ? 'Edit' : 'Add'; ?> news</h1>
    <div class="flex gap-2">
      <a href="/admin/news.php" class="text-sm text-gray-600">Back</a>
    </div>
  </header>

  <?php if(file_exists($file)): ?>
    <div class="mt-2 text-xs text-gray-500">Reading: <code><?php echo htmlspecialchars($file); ?></code> — last modified <?php echo date('Y-m-d H:i:s', filemtime($file)); ?></div>
    <details class="mt-2 text-xs text-gray-600 border rounded bg-white p-2 w-full max-w-3xl">
      <summary class="cursor-pointer">Debug: news data (click to expand)</summary>
      <pre class="whitespace-pre-wrap text-xs mt-2 p-2 bg-gray-50 border rounded" style="max-height:300px;overflow:auto"><?php echo htmlspecialchars(json_encode($news, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE)); ?></pre>
    </details>
  <?php else: ?>
    <div class="mt-2 text-xs text-red-600">Warning: <?php echo htmlspecialchars($file); ?> not found or unreadable.</div>
  <?php endif; ?>

  <section class="mt-6 bg-white border p-6 rounded">
    <?php if(!empty($errors)): ?>
      <div class="mb-4 p-3 bg-[#fff6f6] border-l-4 border-red-400 text-[#8B0000]">
        <?php foreach($errors as $e) echo htmlspecialchars($e) . '<br>'; ?>
      </div>
    <?php endif; ?>
    <form method="post" enctype="multipart/form-data" class="grid gap-3">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="orig_id" value="<?php echo htmlspecialchars($isEdit ? $item['id'] : ''); ?>" />

      <label class="block">
        <div class="text-sm font-medium text-gray-700">Title</div>
        <input name="title" class="input" value="<?php echo htmlspecialchars($item['title']); ?>" required />
      </label>

      <label class="block">
        <div class="text-sm font-medium text-gray-700">Slug / ID (optional)</div>
        <input name="id" class="input" value="<?php echo htmlspecialchars($item['id']); ?>" />
      </label>

      <div class="grid sm:grid-cols-3 gap-3">
        <label class="block">
          <div class="text-sm font-medium text-gray-700">Date</div>
          <input type="date" name="date" class="input" value="<?php echo htmlspecialchars($item['date']); ?>" />
        </label>
        <label class="block">
          <div class="text-sm font-medium text-gray-700">Category</div>
          <input name="category" class="input" value="<?php echo htmlspecialchars($item['category']); ?>" />
        </label>
        <label class="block">
          <div class="text-sm font-medium text-gray-700">Excerpt</div>
          <input name="excerpt" class="input" value="<?php echo htmlspecialchars($item['excerpt']); ?>" />
        </label>
      </div>

      <label class="block">
        <div class="text-sm font-medium text-gray-700">Content (HTML allowed)</div>
        <textarea name="content" rows="6" class="input font-mono text-sm"><?php echo htmlspecialchars($item['content']); ?></textarea>
      </label>

      <label class="block">
        <div class="text-sm font-medium text-gray-700">Hero image (optional)</div>
        <?php if(!empty($item['image'])): ?>
          <div class="flex items-center gap-3 mb-2">
            <img src="<?php echo htmlspecialchars($item['image']); ?>" width="150" class="border" />
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remove_image" value="1"> Remove image</label>
          </div>
        <?php endif; ?>
        <input type="file" name="image" accept="image/*" />
      </label>

      <div class="flex items-center gap-3 mt-4">
        <button class="btn-primary"><?php echo $isEdit ? 'Save changes' : 'Create news'; ?></button>
        <?php if($isEdit): ?>
          <a href="/news_detail.php?id=<?php echo htmlspecialchars($item['id']); ?>" class="text-sm text-gray-600">View on site</a>
        <?php endif; ?>
      </div>
    </form>
  </section>

</main>
<?php include __DIR__ . '/../inc/footer.php'; ?>
