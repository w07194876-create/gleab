<?php
  $page_title = 'Contact — Gleab Skills Training Institute';
  $page_description = 'Get in touch with Gleab admissions and support for course enquiries, partnerships and media.';
  include __DIR__ . '/inc/header.php';
?>

<main id="main" class="container mx-auto px-6 py-14">
  <header>
    <h1 class="text-3xl font-bold text-[#1B5E20]">Contact Us</h1>
    <p class="mt-2 text-gray-600">Questions about courses, partnerships or admissions — we’re here to help.</p>
  </header>

  <?php if(isset($_GET['success'])): ?>
    <?php if($_GET['success'] == '1'): ?>
      <div role="status" aria-live="polite" class="mb-4 p-3 border-l-4 border-green-400 bg-[#ecfff0] text-[#1B5E20]">Thanks — your message has been received. Our team will get back to you soon.</div>
    <?php else: ?>
      <div role="alert" class="mb-4 p-3 border-l-4 border-red-400 bg-[#fff6f6] text-[#8B0000]">There was a problem: <?php echo htmlspecialchars($_GET['errors'] ?? 'Unspecified error'); ?></div>
    <?php endif; ?>
  <?php endif; ?>

  <section class="mt-6 grid md:grid-cols-2 gap-6">
    <div>
      <h3 class="text-lg font-semibold text-[#1B5E20]">Contact details</h3>
      <div class="mt-3 text-gray-600">
        <div>Address: 123 Gleab Avenue, Citytown</div>
        <div>Phone: +1 (555) 123-4567</div>
        <div>Email: info@gleab.org</div>
        <div class="mt-3 text-sm text-gray-500">Office hours: Mon–Fri, 08:00–17:00</div>
      </div>

      <div class="mt-6">
        <h4 class="font-semibold text-[#1B5E20]">Map</h4>
        <div class="mt-3 border rounded overflow-hidden">
          <!-- Placeholder map - replace with real embed -->
          <iframe width="100%" height="250" src="https://maps.google.com/maps?q=City%20town&amp;t=&amp;z=13&amp;ie=UTF8&amp;iwloc=&amp;output=embed" frameborder="0"></iframe>
        </div>
      </div>
    </div>

    <div>
      <h3 class="text-lg font-semibold text-[#1B5E20]">Send us a message</h3>
      <form method="POST" action="/api/contact.php" class="mt-3 space-y-3 border rounded-lg p-4 bg-white" aria-label="Contact form">
        <label class="sr-only">Your name<input name="name" placeholder="Your name" required class="w-full px-3 py-2 border rounded" /></label>
        <label class="sr-only">Your email<input name="email" placeholder="Your email" required class="w-full px-3 py-2 border rounded" /></label>
        <label class="sr-only">Subject<input name="subject" placeholder="Subject" class="w-full px-3 py-2 border rounded" /></label>
        <label class="sr-only">Message<textarea name="message" placeholder="Message" required class="w-full px-3 py-2 border rounded"></textarea></label>
        <button type="submit" class="inline-flex items-center px-4 py-2 bg-[#4CAF50] text-white rounded">Send message</button>
      </form>
    </div>
  </section>
</main>

<?php include __DIR__ . '/inc/footer.php'; ?>
