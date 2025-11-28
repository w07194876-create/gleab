<?php
  // set before header so header uses the title when rendering meta
  $id = $_GET['id'] ?? null;
  $courses = json_decode(file_get_contents(__DIR__ . '/data/courses.json'), true);
  $course = null;
  foreach($courses as $c) if($c['id'] === $id) $course = $c;
  if($course){
    $page_title = $course['title'] . ' — Gleab';
    $page_description = $course['short'];
  } else {
    $page_title = 'Course not found — Gleab';
    $page_description = 'Course not found';
  }
  include __DIR__ . '/inc/header.php';
?>

<?php
  $id = $_GET['id'] ?? null;
  $courses = json_decode(file_get_contents(__DIR__ . '/data/courses.json'), true);
  $course = null;
  foreach($courses as $c) if($c['id'] === $id) $course = $c;
  if(!$course){
    header('HTTP/1.0 404 Not Found');
  }
?>

<main id="main" class="container mx-auto px-6 py-14">
  <?php if(!$course): ?>
    <div class="text-center py-20">
      <h2 class="text-xl font-semibold text-[#1B5E20]">Course not found</h2>
      <p class="text-gray-600 mt-2">Please return to <a href="/courses.php" class="text-[#4CAF50]">Courses</a>.</p>
    </div>
  <?php else: ?>
    <header>
      <h1 class="text-3xl font-bold text-[#1B5E20]"><?php echo htmlspecialchars($course['title']); ?></h1>
      <p class="mt-2 text-gray-600"><?php echo htmlspecialchars($course['short']); ?></p>
    </header>

    <section class="mt-6 grid md:grid-cols-2 gap-8">
      <div>
        <?php if(!empty($course['image'])): ?>
          <img src="<?php echo htmlspecialchars($course['image']); ?>" alt="<?php echo htmlspecialchars($course['title']); ?>" class="rounded-lg shadow mb-4" style="width:100%;height:auto;object-fit:cover" />
        <?php endif; ?>
        <h4 class="font-semibold text-[#1B5E20]">What you'll learn</h4>
        <ul class="mt-2 list-disc list-inside text-gray-700">
          <?php foreach($course['skills'] as $s): ?>
            <li><?php echo htmlspecialchars($s); ?></li>
          <?php endforeach; ?>
        </ul>

        <h4 class="mt-6 font-semibold text-[#1B5E20]">Course details</h4>
        <div class="mt-2 text-gray-600">
          <div><strong>Duration:</strong> <?php echo htmlspecialchars($course['duration']); ?></div>
          <div><strong>Certification:</strong> <?php echo htmlspecialchars($course['cert']); ?></div>
          <div><strong>Entry:</strong> <?php echo htmlspecialchars($course['entry']); ?></div>
        </div>
      </div>

      <div>
        <h4 class="font-semibold text-[#1B5E20]">Ready to apply?</h4>
        <p class="text-gray-600 mt-2">Complete an application and our admissions team will follow up with next steps.</p>
        <a href="/admissions.php#apply" class="inline-flex items-center px-4 py-2 mt-4 bg-[#4CAF50] text-white rounded">Apply now</a>
      </div>
    </section>
  <?php endif; ?>
</main>

<?php include __DIR__ . '/inc/footer.php'; ?>
