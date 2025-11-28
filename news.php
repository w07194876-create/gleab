<?php
  $page_title = 'News & Events — Gleab';
  $page_description = 'Latest news, student stories and events from Gleab Skills Training Institute.';
  include __DIR__ . '/inc/header.php';
?>

<main id="main" class="container mx-auto px-6 py-14">
  <header>
    <h1 class="text-3xl font-bold text-[#1B5E20]">News & Events</h1>
    <p class="mt-2 text-gray-600">Latest announcements, media articles and student success stories.</p>
  </header>

  <?php
    $news = json_decode(file_get_contents(__DIR__ . '/data/news.json'), true) ?: [];
  ?>

  <section class="mt-8 grid lg:grid-cols-3 gap-6">
    <?php foreach($news as $item): ?>
      <article class="p-4 border rounded-lg bg-white">
        <?php if(!empty($item['image'])): ?>
          <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" class="w-full mb-3 rounded" />
        <?php endif; ?>
        <h3 class="font-semibold"><?php echo htmlspecialchars($item['title']); ?></h3>
        <div class="text-xs text-gray-500 mt-2"><?php echo htmlspecialchars($item['date']); ?> · <?php echo htmlspecialchars($item['category']); ?></div>
        <p class="mt-3 text-gray-600"><?php echo htmlspecialchars($item['excerpt']); ?></p>
        <a href="/news_detail.php?id=<?php echo urlencode($item['id']); ?>" class="mt-3 inline-block text-[#4CAF50]">Read more →</a>
      </article>
    <?php endforeach; ?>
  </section>
</main>

<?php include __DIR__ . '/inc/footer.php'; ?>
