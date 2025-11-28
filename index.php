<?php
  $page_title = 'Home — Gleab Skills Training Institute';
  $page_description = 'Empowering Skills. Transforming Futures. Practical, competency-based vocational and digital skills for job-readiness and entrepreneurship.';
  include __DIR__ . '/inc/header.php';
?>

<main id="main" class="bg-gradient-to-br from-white via-[#f6fff0] to-[#f0fff6] min-h-screen">
  <!-- Hero -->
  <?php $site_content = json_decode(file_get_contents(__DIR__ . '/data/site_content.json'), true); ?>
  <section class="container mx-auto px-6 py-12 lg:py-20">
    <div class="grid lg:grid-cols-2 gap-8 items-center">
      <div>
        <p class="text-[#1B5E20] font-semibold mb-2">Gleab Skills Training Institute</p>
        <h1 class="text-3xl md:text-5xl font-extrabold text-[#1B5E20] leading-tight">Empowering Skills. Transforming Futures.</h1>
        <p class="mt-4 text-gray-700 max-w-xl"><?php echo htmlspecialchars($site_content['home']['intro'] ?? 'We offer competency-based, hands-on training across technical, vocational and digital fields to prepare graduates for real-world careers and entrepreneurship.'); ?></p>

        <div class="mt-6 flex gap-3 flex-wrap">
          <a href="/courses.php" class="inline-flex items-center px-5 py-3 rounded-full bg-[#4CAF50] text-white font-semibold shadow hover:bg-[#3e8e3f]"><?php echo htmlspecialchars($site_content['home']['cta_enrol_text'] ?? 'Enroll Now'); ?></a>
          <a href="/assets/Gleab_Prospectus_Sample.pdf" class="inline-flex items-center px-5 py-3 rounded-full border border-[#4CAF50] text-[#1B5E20] font-semibold hover:bg-[#f1fff2]"><?php echo htmlspecialchars($site_content['home']['cta_prospectus_text'] ?? 'Download Prospectus'); ?></a>
        </div>

        <div class="mt-8 grid grid-cols-2 sm:grid-cols-4 gap-4 items-center">
          <?php foreach($site_content['home']['featured'] as $f): ?>
            <div class="text-center p-3 rounded bg-[#ffffffaa]">
              <strong class="text-lg text-[#1B5E20]"><?php echo htmlspecialchars($f['value']); ?></strong>
              <div class="text-sm text-gray-600"><?php echo htmlspecialchars($f['label']); ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Visual / hero (editable) -->
      <div class="rounded-xl bg-gradient-to-br from-[#e9fbe9] via-[#f3fff3] to-[#eefef0] p-6 shadow-lg">
        <?php if(!empty($site_content['home']['hero_image'])): ?>
          <img src="<?php echo htmlspecialchars($site_content['home']['hero_image']); ?>" alt="Hero" class="w-full h-auto rounded-lg object-cover">
        <?php else: ?>
          <img src="/assets/img/hero-placeholder.svg" alt="Students learning" class="w-full h-auto rounded-lg">
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- Featured courses -->
  <section class="container mx-auto px-6 py-12">
    <div class="flex items-center justify-between">
      <h2 class="text-2xl font-bold text-[#1B5E20]">Featured Courses</h2>
      <a href="/courses.php" class="text-[#4CAF50] hover:underline">See all courses →</a>
    </div>

    <?php
      $courses = json_decode(file_get_contents(__DIR__ . '/data/courses.json'), true);
      $featured = array_slice($courses, 0, 6);
    ?>

    <div class="mt-6 grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php foreach($featured as $c): ?>
      <article class="border rounded-lg p-5 bg-white">
        <div class="flex items-start gap-4">
          <div class="flex-1">
            <h3 class="font-semibold text-[#1B5E20]"><?php echo htmlspecialchars($c['title']); ?></h3>
            <p class="text-sm text-gray-600 mt-2"><?php echo htmlspecialchars($c['short']); ?></p>
            <div class="mt-3 text-xs text-gray-500">Duration: <?php echo htmlspecialchars($c['duration']); ?> · Certification: <?php echo htmlspecialchars($c['cert']); ?></div>
          </div>
          <a href="/courses.php#<?php echo urlencode($c['id']); ?>" class="inline-flex items-center px-3 py-1 rounded-full bg-[#AED581] text-sm text-[#1B5E20]">Enroll</a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- Testimonials & partners -->
  <section class="bg-[#f7fff6] py-12">
    <div class="container mx-auto px-6">
      <div class="grid lg:grid-cols-3 gap-6 items-center">
        <div class="lg:col-span-2">
          <h3 class="text-xl font-bold text-[#1B5E20]">What graduates say</h3>
          <div class="mt-4 grid sm:grid-cols-2 gap-4">
            <div class="p-4 bg-white border rounded-lg">
              <p class="text-gray-800">“The practical training gave me the confidence to start my own business. Trainers were supportive and industry-focused.”</p>
              <div class="text-sm mt-3 text-gray-600">— Jane Doe — Graphic Design</div>
            </div>
            <div class="p-4 bg-white border rounded-lg">
              <p class="text-gray-800">“I was hired three months after completing my ICT course. The portfolio assignments were a huge help.”</p>
              <div class="text-sm mt-3 text-gray-600">— John Smith — ICT</div>
            </div>
          </div>
        </div>

        <div class="text-center">
          <p class="text-sm text-gray-500">Accredited by</p>
          <div class="mt-4 flex justify-center gap-3 items-center">
            <?php if(!empty($site_content['home']['accreditations'])): ?>
              <?php foreach($site_content['home']['accreditations'] as $a): ?>
                <img src="<?php echo htmlspecialchars($a); ?>" alt="badge" class="h-10" />
              <?php endforeach; ?>
            <?php else: ?>
              <img src="/assets/img/accreditation-1.svg" alt="badge" class="h-10">
              <img src="/assets/img/accreditation-2.svg" alt="badge" class="h-10">
              <img src="/assets/img/accreditation-3.svg" alt="badge" class="h-10">
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

</main>

<?php include __DIR__ . '/inc/footer.php'; ?>
