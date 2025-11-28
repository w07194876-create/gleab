<?php
  $page_title = 'Courses — Gleab Skills Training Institute';
  $page_description = 'Browse Gleab course catalogue: Technical, ICT, Business, Hospitality and Artisan courses with hands-on training and certification.';
  include __DIR__ . '/inc/header.php';
?>

<main id="main" class="container mx-auto px-6 py-14">
  <header>
    <h1 class="text-3xl font-bold text-[#1B5E20]">Courses — Explore our programs</h1>
    <p class="mt-2 text-gray-600 max-w-2xl">Practical, competency-based training for students and professionals. Filter by category and search to find the best fit.</p>
  </header>

  <?php $courses = json_decode(file_get_contents(__DIR__ . '/data/courses.json'), true); ?>

  <?php
    // Build categories list
    $categories = [];
    foreach($courses as $c){ if(!in_array($c['category'], $categories)) $categories[] = $c['category']; }
  ?>

  <?php
    // server-side filtering & pagination for large course lists
    $q = trim($_GET['q'] ?? '');
    $filterCat = trim($_GET['category'] ?? '');
    $page = max(1, intval($_GET['page'] ?? 1));
    $perPage = 24; // adjust for page size

    // build categories list
    $categories = [];
    foreach($courses as $c){ if(!in_array($c['category'], $categories)) $categories[] = $c['category']; }

    // filter courses
    $filtered = array_values(array_filter($courses, function($c) use($q,$filterCat){
      if($filterCat && $c['category'] !== $filterCat) return false;
      if($q === '') return true;
      $hay = strtolower($c['title'].' '.$c['short'].' '.implode(' ', $c['skills'] ?? []));
      return strpos($hay, strtolower($q)) !== false;
    }));

    $total = count($filtered);
    $totalPages = max(1, ceil($total / $perPage));
    $start = ($page - 1) * $perPage;
    $paged = array_slice($filtered, $start, $perPage);
  ?>

  <section class="mt-6">
    <form method="get" class="flex items-center gap-3 flex-wrap">
      <label class="sr-only" for="course-search">Search courses</label>
      <input id="course-search" name="q" value="<?php echo htmlspecialchars($q); ?>" class="border rounded px-3 py-2 w-full md:w-72" placeholder="Search courses by name or skill" />

      <label class="sr-only" for="cat-filter">Filter by category</label>
      <select id="cat-filter" name="category" class="border rounded px-3 py-2">
        <option value="">All categories</option>
        <?php foreach($categories as $cat): ?>
          <option value="<?php echo htmlspecialchars($cat); ?>" <?php if($filterCat===$cat) echo 'selected'; ?>><?php echo htmlspecialchars($cat); ?></option>
        <?php endforeach; ?>
      </select>

      <input type="hidden" name="page" value="1" />
      <button type="submit" class="inline-flex items-center px-4 py-2 bg-[#4CAF50] text-white rounded-full">Filter</button>

      <a href="/admissions.php" class="ml-auto inline-flex items-center px-4 py-2 bg-[#4CAF50] text-white rounded-full">Apply Now</a>
    </div>
  </section>

  <section class="mt-6 grid lg:grid-cols-2 gap-6">
    <?php foreach($paged as $c): ?>
      <article class="course-card border rounded-lg p-5 bg-white" data-category="<?php echo htmlspecialchars($c['category']); ?>" id="<?php echo htmlspecialchars($c['id']); ?>">
        <div class="flex items-start gap-4">
          <?php if(!empty($c['image'])): ?>
            <div class="w-28 flex-shrink-0">
              <img src="<?php echo htmlspecialchars($c['image']); ?>" alt="<?php echo htmlspecialchars($c['title']); ?>" class="rounded-lg" style="width:100%;height:72px;object-fit:cover" />
            </div>
          <?php endif; ?>
          <div class="flex-1">
            <h3 class="text-lg font-semibold text-[#1B5E20]"><?php echo htmlspecialchars($c['title']); ?></h3>
            <p class="text-sm text-gray-600 mt-2"><?php echo htmlspecialchars($c['short']); ?></p>

            <div class="mt-3 grid grid-cols-2 gap-2 text-xs text-gray-500">
              <div><strong>Duration:</strong> <?php echo htmlspecialchars($c['duration']); ?></div>
              <div><strong>Certification:</strong> <?php echo htmlspecialchars($c['cert']); ?></div>
            </div>

            <div class="mt-3 text-sm text-gray-600"><strong>Skills you will gain:</strong>
              <ul class="list-disc list-inside">
                <?php foreach($c['skills'] as $s): ?>
                <li><?php echo htmlspecialchars($s); ?></li>
                <?php endforeach; ?>
              </ul>
            </div>

            <div class="mt-4 flex gap-3 items-center">
              <a href="/admissions.php#apply" class="inline-flex items-center px-3 py-2 bg-[#4CAF50] text-white rounded">Enroll Now</a>
              <a href="/course_detail.php?id=<?php echo urlencode($c['id']); ?>" class="text-sm text-gray-600">More details</a>
            </div>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </section>

  <!-- pagination -->
  <div class="mt-8 flex items-center justify-between">
    <div class="text-sm text-gray-600">Showing <?php echo min($total, $start+1); ?>–<?php echo min($total, $start+$perPage); ?> of <?php echo $total; ?> courses</div>
    <div class="flex items-center gap-2">
      <?php if($page>1): ?><a href="?<?php echo http_build_query(array_merge($_GET,['page'=>$page-1])); ?>" class="px-3 py-1 border rounded">← Prev</a><?php endif; ?>
      <div class="text-sm text-gray-700">Page <?php echo $page; ?> / <?php echo $totalPages; ?></div>
      <?php if($page<$totalPages): ?><a href="?<?php echo http_build_query(array_merge($_GET,['page'=>$page+1])); ?>" class="px-3 py-1 border rounded">Next →</a><?php endif; ?>
    </div>
  </div>

  

</main>

<?php include __DIR__ . '/inc/footer.php'; ?>
