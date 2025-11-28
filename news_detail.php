<?php
  $id = $_GET['id'] ?? null;
  $news = json_decode(file_get_contents(__DIR__ . '/data/news.json'), true) ?: [];
  $post = null;
  foreach($news as $n){ if($n['id'] === $id){ $post = $n; break; } }
  if(!$post){ header('HTTP/1.0 404 Not Found'); }
  $page_title = $post ? $post['title'] . ' — News' : 'News item not found';
  $page_description = $post ? $post['excerpt'] : '';
  include __DIR__ . '/inc/header.php';
?>
<main id="main" class="container mx-auto px-6 py-14">
  <?php if(!$post): ?>
    <div class="text-center py-20">
      <h2 class="text-xl font-semibold text-[#1B5E20]">Article not found</h2>
      <p class="text-gray-600 mt-2">Please return to <a href="/news.php" class="text-[#4CAF50]">News</a>.</p>
    </div>
  <?php else: ?>
    <article class="prose lg:prose-xl">
      <h1><?php echo htmlspecialchars($post['title']); ?></h1>
      <div class="text-sm text-gray-500"><?php echo htmlspecialchars($post['date']); ?> · <?php echo htmlspecialchars($post['category']); ?></div>
      <?php if(!empty($post['image'])): ?><img src="<?php echo htmlspecialchars($post['image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" class="rounded-lg" style="max-width:100%;height:auto" /><?php endif; ?>
      <div class="mt-4 text-gray-700"><?php echo $post['content']; ?></div>
    </article>
  <?php endif; ?>
</main>

<?php include __DIR__ . '/inc/footer.php'; ?>
