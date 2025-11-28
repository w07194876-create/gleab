<?php
  $page_title = 'Admissions — Apply to Gleab';
  $page_description = 'How to apply, entry requirements, fee guidance and online application for Gleab Skills Training Institute.';
  include __DIR__ . '/inc/header.php';
?>

<main id="main" class="container mx-auto px-6 py-14">
  <header>
    <h1 class="text-3xl font-bold text-[#1B5E20]">Admissions & How to Apply</h1>
    <p class="mt-2 text-gray-600">Clear, simple steps to apply for our courses. If you have any questions use the contact form or call our admissions office.</p>
  </header>

  <?php $courses = json_decode(file_get_contents(__DIR__ . '/data/courses.json'), true); ?>
  <?php if(isset($_GET['success'])): ?>
    <?php if($_GET['success'] == '1'): ?>
      <div role="status" aria-live="polite" class="mb-4 p-3 border-l-4 border-green-400 bg-[#ecfff0] text-[#1B5E20]">Your application was received. Admissions will contact you shortly.</div>
    <?php else: ?>
      <div role="alert" class="mb-4 p-3 border-l-4 border-red-400 bg-[#fff6f6] text-[#8B0000]">There was a problem: <?php echo htmlspecialchars($_GET['errors'] ?? 'Unspecified error'); ?></div>
    <?php endif; ?>
  <?php endif; ?>

  <section class="mt-8 grid md:grid-cols-2 gap-8">
    <div>
      <h3 class="text-xl font-semibold text-[#1B5E20]">How to apply</h3>
      <ol class="mt-3 list-decimal ml-5 text-gray-600 space-y-2">
        <li>Choose the course that fits your goals and check entry requirements.</li>
        <li>Download the prospectus and complete the application form below.</li>
        <li>Submit original documents during interview or on request.</li>
        <li>Offer letters are issued once application and fees are confirmed.</li>
      </ol>

      <h4 class="mt-4 font-semibold text-[#1B5E20]">Entry requirements</h4>
      <ul class="text-gray-600 list-disc ml-5 mt-2">
        <li>Basic literacy and numeracy for short courses.</li>
        <li>High school diploma (or equivalent) for technical programmes.</li>
        <li>Industry experience is a plus for advanced/short leadership programmes.</li>
      </ul>

      <h4 class="mt-4 font-semibold text-[#1B5E20]">Fees & guidance</h4>
      <p class="text-gray-600 mt-2">Fee varies by course. Please contact admissions for detailed fee schedules and available scholarships. We provide flexible payment and instalment plans for eligible students.</p>
    </div>

    <div>
      <h3 class="text-xl font-semibold text-[#1B5E20]">Apply online</h3>
      <form method="post" action="/api/enroll.php" id="apply" class="mt-3 space-y-3 border rounded-lg p-4 bg-white" aria-label="Application form">
        <label class="sr-only">Full name<input name="fullname" placeholder="Full name" required class="w-full px-3 py-2 border rounded" /></label>
        <label class="sr-only">Email<input name="email" type="email" placeholder="Email" required class="w-full px-3 py-2 border rounded" /></label>
        <label class="sr-only">Phone<input name="phone" placeholder="Phone" required class="w-full px-3 py-2 border rounded" /></label>
        <label class="sr-only">Course selection
          <select name="course" class="w-full px-3 py-2 border rounded">
            <option value="">Select a course</option>
            <?php foreach($courses as $c) echo "<option value='".htmlspecialchars($c['title'])."'>".htmlspecialchars($c['title'])."</option>"; ?>
          </select>
        </label>
        <label class="sr-only">Notes<textarea name="notes" placeholder="Any notes or questions" class="w-full px-3 py-2 border rounded"></textarea></label>
        <button type="submit" class="inline-flex items-center px-4 py-2 bg-[#4CAF50] text-white rounded">Submit application</button>
      </form>
    </div>
  </section>

  <section class="mt-10">
    <a href="/assets/Gleab_Prospectus_Sample.pdf" class="inline-flex items-center px-4 py-2 border border-[#4CAF50] text-[#1B5E20] rounded">Download full prospectus (PDF)</a>
  </section>
</main>

<?php include __DIR__ . '/inc/footer.php'; ?>
