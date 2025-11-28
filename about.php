<?php
  $page_title = 'About — Gleab Skills Training Institute';
  $page_description = 'About Gleab Skills Training Institute — mission, vision, training approach and partners dedicated to practical, industry-aligned training.';
  include __DIR__ . '/inc/header.php';
  $site_content = json_decode(file_get_contents(__DIR__ . '/data/site_content.json'), true);
?>

<main id="main" class="container mx-auto px-6 py-14">
  <header class="max-w-3xl">
    <h1 class="text-3xl font-bold text-[#1B5E20]">About Gleab Skills Training Institute</h1>
    <p class="mt-4 text-gray-700">We train career-ready graduates with competency-based courses that emphasise practical skills and industry placements. Our programs span technical, vocational and digital domains and are tailored to the needs of employers and entrepreneurs.</p>
  </header>

  <section class="mt-8 grid md:grid-cols-2 gap-8">
    <div>
      <h3 class="text-xl font-semibold text-[#1B5E20]">Mission</h3>
      <p class="mt-2 text-gray-600"><?php echo htmlspecialchars($site_content['about']['mission'] ?? 'To equip learners with industry-relevant competencies and practical experience that unlock employment and entrepreneurial opportunities.'); ?></p>

      <h3 class="text-xl mt-6 font-semibold text-[#1B5E20]">Vision</h3>
      <p class="mt-2 text-gray-600"><?php echo htmlspecialchars($site_content['about']['vision'] ?? 'A thriving workforce and flourishing communities empowered through inclusive, high-quality vocational and digital skills training.'); ?></p>

      <h3 class="text-xl mt-6 font-semibold text-[#1B5E20]">Core Values</h3>
      <ul class="mt-2 list-disc list-inside text-gray-600">
        <?php foreach(($site_content['about']['core_values'] ?? []) as $v): ?>
          <li><?php echo htmlspecialchars($v); ?></li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div>
      <h3 class="text-xl font-semibold text-[#1B5E20]">Founder’s message</h3>
      <blockquote class="mt-2 border-l-4 border-[#AED581] pl-4 text-gray-700"><?php echo htmlspecialchars($site_content['about']['founder_message'] ?? 'Our goal is to close the skills gap by offering practical, learner-centred programs that directly translate into jobs and businesses. We work closely with industry partners to keep our training relevant.'); ?> — Founder & Director</blockquote>

      <h3 class="text-xl mt-6 font-semibold text-[#1B5E20]">Training approach</h3>
      <p class="mt-2 text-gray-600">Competency-based curriculum, short learning cycles, project-based assessments, and work-placement opportunities that let students apply skills in real settings.</p>

      <h3 class="text-xl mt-6 font-semibold text-[#1B5E20]">Partners & Quality assurance</h3>
      <p class="mt-2 text-gray-600">We collaborate with government agencies, industry partners and local employers to provide apprenticeships and verified credentials. Our quality assurance program includes course audits, employer feedback and graduate outcome tracking.</p>
    </div>
  </section>

  <section class="mt-10">
    <h3 class="text-2xl font-semibold text-[#1B5E20]">Gallery & facilities</h3>
    <div class="mt-5 grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
      <?php $gallery = $site_content['home']['gallery'] ?? []; ?>
      <?php if(!empty($gallery)): ?>
        <?php foreach($gallery as $g): ?>
          <img src="<?php echo htmlspecialchars($g); ?>" alt="facility" class="rounded-lg shadow object-cover" style="height:160px;width:100%"/>
        <?php endforeach; ?>
      <?php else: ?>
        <img src="/assets/img/hero-placeholder.svg" alt="lab" class="rounded-lg shadow"/>
        <img src="/assets/img/hero-placeholder.svg" alt="classroom" class="rounded-lg shadow"/>
        <img src="/assets/img/hero-placeholder.svg" alt="workshop" class="rounded-lg shadow"/>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php include __DIR__ . '/inc/footer.php'; ?>
