<?php
  $page_title = 'Impact — Gleab Skills Training Institute';
  $page_description = 'Gleab impact — graduates trained, employer links, community projects and graduate outcomes.';
  include __DIR__ . '/inc/header.php';
?>

<main id="main" class="container mx-auto px-6 py-14">
  <header>
    <h1 class="text-3xl font-bold text-[#1B5E20]">Impact</h1>
    <p class="mt-2 text-gray-600">Gleab's work across communities, students trained, partnerships and employer outcomes.</p>
  </header>

  <section class="mt-8 grid grid-cols-2 md:grid-cols-4 gap-6">
    <div class="p-4 rounded-lg bg-white text-center">
      <div class="text-4xl font-bold text-[#1B5E20]">2,340</div>
      <div class="text-sm text-gray-600">Students trained</div>
    </div>
    <div class="p-4 rounded-lg bg-white text-center">
      <div class="text-4xl font-bold text-[#1B5E20]">145</div>
      <div class="text-sm text-gray-600">Companies partnered</div>
    </div>
    <div class="p-4 rounded-lg bg-white text-center">
      <div class="text-4xl font-bold text-[#1B5E20]">78%</div>
      <div class="text-sm text-gray-600">Employment / placement rate</div>
    </div>
    <div class="p-4 rounded-lg bg-white text-center">
      <div class="text-4xl font-bold text-[#1B5E20]">400+</div>
      <div class="text-sm text-gray-600">Community projects</div>
    </div>
  </section>

  <section class="mt-10">
    <h2 class="text-2xl font-semibold text-[#1B5E20]">Graduate & employer testimonials</h2>
    <div class="mt-4 grid md:grid-cols-2 gap-4">
      <div class="p-4 bg-white border rounded-lg">
        <p class="text-gray-700">“The practical modules gave our hires the skills to start productive work immediately. Employer feedback is consistently positive.” — Regional Manager, TechWorks</p>
      </div>
      <div class="p-4 bg-white border rounded-lg">
        <p class="text-gray-700">“My new job at a digital agency was possible because of the portfolio and mentor support I received.” — Graduate</p>
      </div>
    </div>
  </section>
</main>

<?php include __DIR__ . '/inc/footer.php'; ?>
