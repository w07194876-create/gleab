<?php
  $page_title = 'Preview — Gleab site';
  $page_description = 'Quick preview of all pages in the prototype for Gleab Skills Training Institute.';
  include __DIR__ . '/inc/header.php';
?>

<main id="main" class="container mx-auto px-6 py-14">
  <h1 class="text-2xl font-bold text-[#1B5E20]">Preview — Quick links</h1>
  <p class="text-gray-600 mt-2">Open each page below to preview the current content and UI locally.</p>

  <div class="mt-6 grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
    <?php $pages = [
      ['path'=>'/','title'=>'Home','desc'=>'Hero, featured courses, CTAs'],
      ['/about.php','About','About, mission, founder and gallery'],
      ['/courses.php','Courses','Course catalogue with filters'],
      ['/course_detail.php?id=ict-software-dev','Course detail','Example detail page'],
      ['/admissions.php','Admissions','Apply form and entry requirements'],
      ['/news.php','News & Events','News items and updates'],
      ['/impact.php','Impact','Metrics and testimonials'],
      ['/contact.php','Contact','Contact form and map']
    ];
    foreach($pages as $p): ?>
      <a href="<?php echo $p[0]; ?>" class="p-4 border rounded-lg bg-white hover:shadow flex flex-col gap-2">
        <strong class="text-[#1B5E20]"><?php echo $p[1]; ?></strong>
        <div class="text-sm text-gray-600"><?php echo $p[2]; ?></div>
      </a>
    <?php endforeach; ?>
  </div>
</main>

<?php include __DIR__ . '/inc/footer.php'; ?>
