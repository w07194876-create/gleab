<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php
      // per-page vars (set before include): $page_title, $page_description
      $site_content = @json_decode(@file_get_contents(__DIR__ . '/../data/site_content.json'), true) ?: [];
      $site_title = $site_content['site_title'] ?? 'Gleab Skills Training Institute';
      $page_title = $page_title ?? ($site_title . ' — Empowering Skills, Transforming Futures');
      $page_description = $page_description ?? ($site_content['home']['intro'] ?? 'Gleab Skills Training Institute — competency-based practical training in technical, digital and vocational fields. Enroll now.');
    ?>
    <meta name="description" content="<?php echo htmlspecialchars($page_description); ?>">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <?php
      // optional per-page vars: $page_url, $page_image
      $page_url = $page_url ?? ((isset($_SERVER['REQUEST_SCHEME'])?$_SERVER['REQUEST_SCHEME']:'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . $_SERVER['REQUEST_URI']);
      $page_image = $page_image ?? '/assets/img/hero-placeholder.svg';
    ?>

    <!-- Open Graph / Twitter -->
    <meta property="og:title" content="<?php echo htmlspecialchars($page_title); ?>" />
    <meta property="og:description" content="<?php echo htmlspecialchars($page_description); ?>" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="<?php echo htmlspecialchars($page_url); ?>" />
    <meta property="og:image" content="<?php echo htmlspecialchars($page_image); ?>" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="<?php echo htmlspecialchars($page_title); ?>" />
    <meta name="twitter:description" content="<?php echo htmlspecialchars($page_description); ?>" />
    <meta name="twitter:image" content="<?php echo htmlspecialchars($page_image); ?>" />

    <!-- SEO / canonical -->
    <link rel="canonical" href="<?php echo htmlspecialchars($page_url); ?>" />

    <!-- Organization structured data (JSON-LD) -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "EducationalOrganization",
      "name": "<?php echo htmlspecialchars($site_title); ?>",
      "url": "<?php echo htmlspecialchars((isset($_SERVER['REQUEST_SCHEME'])?$_SERVER['REQUEST_SCHEME']:'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost')); ?>",
      "logo": "<?php echo '/assets/img/logo.svg'; ?>",
      "sameAs": []
    }
    </script>

    <!-- Tailwind (CDN) for development + fallback local stylesheet -->
    <script>tailwind = true</script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/assets/css/main-built.css">

    <link rel="icon" href="/assets/img/favicon.svg">
  </head>
  <body class="antialiased text-gray-800 bg-white">
  <a class="sr-only focus:not-sr-only focus:block p-2 bg-[#4CAF50] text-white" href="#main">Skip to content</a>
    <header class="bg-gradient-to-r from-[#f6fff0] via-white to-[#f6fff0] border-b">
      <div class="container mx-auto px-6 py-4 flex items-center justify-between">
        <a href="/" class="flex items-center gap-3">
          <img src="/assets/img/logo.svg" alt="Gleab logo" class="h-10 w-auto">
          <div class="leading-none">
            <div class="text-[#1B5E20] font-bold">Gleab Skills</div>
            <div class="text-xs text-gray-500">Training Institute</div>
          </div>
        </a>

        <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
          <a href="/" class="text-[#1B5E20] hover:underline">Home</a>
          <a href="/about.php" class="text-gray-700 hover:underline">About</a>
          <a href="/courses.php" class="text-gray-700 hover:underline">Courses</a>
          <a href="/admissions.php" class="text-gray-700 hover:underline">Admissions</a>
          <a href="/news.php" class="text-gray-700 hover:underline">News & Events</a>
          <a href="/impact.php" class="text-gray-700 hover:underline">Impact</a>
          <a href="/contact.php" class="inline-flex items-center px-4 py-2 bg-[#4CAF50] text-white rounded-full">Contact</a>
          <?php
            // admin link — shows dashboard if logged in, otherwise goes to login
            include_once __DIR__ . '/auth.php';
            if(function_exists('is_admin') && is_admin()):
          ?>
            <a href="/admin/" class="ml-2 text-sm border border-[#1B5E20] px-3 py-1 rounded">Admin</a>
          <?php else: ?>
            <a href="/admin/login.php" class="ml-2 text-sm text-gray-700 hover:underline">Admin</a>
          <?php endif; ?>
        </nav>

        <div class="md:hidden">
          <button id="nav-toggle" aria-controls="mobileNav" aria-expanded="false" class="p-2 rounded-md border border-gray-200 bg-white">Menu</button>
        </div>
      </div>
    </header>

    <div id="mobileNav" class="hidden bg-white border-b md:hidden" role="navigation">
      <div class="container mx-auto px-6 py-4 flex flex-col gap-2">
        <a href="/">Home</a>
        <a href="/about.php">About</a>
        <a href="/courses.php">Courses</a>
        <a href="/admissions.php">Admissions</a>
        <a href="/news.php">News</a>
        <a href="/impact.php">Impact</a>
        <a href="/contact.php" class="mt-2 inline-block px-4 py-2 bg-[#4CAF50] text-white rounded-full">Contact</a>
      </div>
    </div>

    <script src="/assets/js/app.js" defer></script>
    <script>
      // update aria-expanded toggle
      document.addEventListener('DOMContentLoaded', () => {
        const btn = document.getElementById('nav-toggle');
        const mobile = document.getElementById('mobileNav');
        if(btn){
          btn.addEventListener('click', ()=>{
            const val = btn.getAttribute('aria-expanded') === 'true';
            btn.setAttribute('aria-expanded', (!val).toString());
          });
        }
      });
    </script>
