<?php
require_once __DIR__ . '/../inc/auth.php';
require_admin();
include __DIR__ . '/../inc/header.php';
?>
<main id="main" class="container mx-auto px-6 py-14">
  <header class="flex items-center justify-between">
    <h1 class="text-2xl font-bold text-[#1B5E20]">Admin Dashboard</h1>
    <div class="flex items-center gap-3">
      <a href="/" class="text-sm text-gray-600">View site</a>
      <a href="/admin/logout.php" class="inline-flex items-center px-3 py-1 rounded border bg-white">Sign out</a>
    </div>
  </header>

  <section class="mt-6 grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
    <a href="/admin/courses.php" class="p-4 border rounded-lg bg-white hover:shadow">
      <strong class="text-[#1B5E20]">Courses</strong>
      <div class="text-sm text-gray-600 mt-1">Add, edit, and remove courses from the catalogue</div>
    </a>
    <a href="/admin/applications.php" class="p-4 border rounded-lg bg-white hover:shadow">
      <strong class="text-[#1B5E20]">Applications & Messages</strong>
      <div class="text-sm text-gray-600 mt-1">View enrollments and contact messages</div>
    </a>
    <a href="/admin/news.php" class="p-4 border rounded-lg bg-white hover:shadow">
      <strong class="text-[#1B5E20]">News & Events</strong>
      <div class="text-sm text-gray-600 mt-1">Create and manage news posts and event items</div>
    </a>
    <a href="/admin/site.php" class="p-4 border rounded-lg bg-white hover:shadow">
      <strong class="text-[#1B5E20]">Site Content</strong>
      <div class="text-sm text-gray-600 mt-1">Edit site-wide content (title, hero, about)</div>
    </a>
  </section>

</main>
<?php include __DIR__ . '/../inc/footer.php'; ?>
