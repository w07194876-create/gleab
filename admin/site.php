<?php
require_once __DIR__ . '/../inc/auth.php';
require_admin();

$file = __DIR__ . '/../data/site_content.json';
$content = [];
if(file_exists($file)){
  $raw = file_get_contents($file);
  $content = json_decode($raw, true);
  if($content === null && json_last_error() !== JSON_ERROR_NONE){
    $errors[] = 'Failed to parse site_content.json — JSON invalid. Please check the file or restore a backup.';
    $content = [];
  }
}
$errors = [];

if($_SERVER['REQUEST_METHOD'] === 'POST'){
  include_once __DIR__ . '/../inc/csrf.php';
  if(!validate_csrf()){
    $errors[] = 'Invalid form submission (security token mismatch)';
  }
  // handle remove requests quickly
  if(isset($_POST['action']) && in_array($_POST['action'], ['remove_hero','remove_gallery','remove_accredit'])){
    include_once __DIR__ . '/../inc/media.php';
    $changed = false;
    if($_POST['action'] === 'remove_hero'){
      if(!empty($content['home']['hero_image'])){ media_delete($content['home']['hero_image']); $content['home']['hero_image'] = null; $changed = true; }
    } elseif($_POST['action'] === 'remove_gallery' && isset($_POST['index'])){
      $idx = intval($_POST['index']);
      if(isset($content['home']['gallery'][$idx])){ media_delete($content['home']['gallery'][$idx]); array_splice($content['home']['gallery'],$idx,1); $changed = true; }
    } elseif($_POST['action'] === 'remove_accredit' && isset($_POST['index'])){
      $idx = intval($_POST['index']);
      if(isset($content['home']['accreditations'][$idx])){ media_delete($content['home']['accreditations'][$idx]); array_splice($content['home']['accreditations'],$idx,1); $changed = true; }
    }
    if($changed){ copy($file, $file . '.bak.' . date('Ymd_His')); file_put_contents($file, json_encode($content, JSON_PRETTY_PRINT)); }
    header('Location: /admin/site.php'); exit;
  }
  // handle uploaded images
  include_once __DIR__ . '/../inc/media.php';

  // simple save handler
  $site_title = trim($_POST['site_title'] ?? '');
  $home_tagline = trim($_POST['home_tagline'] ?? '');
  $home_intro = trim($_POST['home_intro'] ?? '');
  $cta_enrol = trim($_POST['cta_enrol'] ?? '');
  $cta_prospectus = trim($_POST['cta_prospectus'] ?? '');

  if(!$site_title) $errors[] = 'Site title cannot be empty';

  if(empty($errors)){
        // home hero image
        if(!empty($_FILES['home_hero']) && $_FILES['home_hero']['tmp_name']){
          $r = media_save_image($_FILES['home_hero'],'site','home-hero');
          if(isset($r['error'])) $errors[] = 'Hero image: ' . $r['error'];
          else $site_hero = $r['path'];
        }

        // gallery images - allow multiple
        $site_gallery = $content['home']['gallery'] ?? [];
        if(!empty($_FILES['home_gallery'])){
          // FILES multiple handling
          $files = $_FILES['home_gallery'];
          for($i=0;$i<count($files['name']);$i++){
            if(!$files['tmp_name'][$i]) continue;
            $single = ['name'=>$files['name'][$i],'tmp_name'=>$files['tmp_name'][$i],'error'=>$files['error'][$i],'size'=>$files['size'][$i],'type'=>$files['type'][$i]];
            $r = media_save_image($single,'site','gallery');
            if(isset($r['error'])) $errors[] = 'Gallery image: ' . $r['error'];
            else $site_gallery[] = $r['path'];
          }
        }

          // accreditation badges (multiple)
          $site_accredit = $content['home']['accreditations'] ?? [];
          if(!empty($_FILES['accreditation'])){
            $files = $_FILES['accreditation'];
            for($i=0;$i<count($files['name']);$i++){
              if(!$files['tmp_name'][$i]) continue;
              $single = ['name'=>$files['name'][$i],'tmp_name'=>$files['tmp_name'][$i],'error'=>$files['error'][$i],'size'=>$files['size'][$i],'type'=>$files['type'][$i]];
              $r = media_save_image($single,'site','accredit');
              if(isset($r['error'])) $errors[] = 'Accreditation: ' . $r['error'];
              else $site_accredit[] = $r['path'];
            }
          }

    // build featured from repeated fields
    $featured_labels = $_POST['featured_label'] ?? [];
    $featured_values = $_POST['featured_value'] ?? [];
    $featured = [];
    for($i=0;$i<count($featured_labels);$i++){
      $lab = trim($featured_labels[$i]);
      $val = trim($featured_values[$i]);
      if($lab !== '') $featured[] = ['label'=>$lab,'value'=>$val];
    }

    // about
    $about_mission = trim($_POST['about_mission'] ?? '');
    $about_vision = trim($_POST['about_vision'] ?? '');
    $founder = trim($_POST['founder_message'] ?? '');
    $raw_core = $_POST['core_values'] ?? '';
    if(is_array($raw_core)){
      $core_values = array_values(array_filter(array_map('trim', $raw_core)));
    } else {
      // split newlines into array
      $core_values = array_values(array_filter(array_map('trim', explode("\n", $raw_core))));
    }

    // admissions
    $ad_intro = trim($_POST['admissions_intro'] ?? '');
    $ad_fees = trim($_POST['admissions_fees'] ?? '');
    $ad_apply = trim($_POST['admissions_apply'] ?? '');

    // impact
    $impact_students = trim($_POST['impact_students'] ?? '');
    $impact_partners = trim($_POST['impact_partners'] ?? '');
    $impact_rate = trim($_POST['impact_rate'] ?? '');
    $impact_projects = trim($_POST['impact_projects'] ?? '');
    $impact_testimonials = [];
    $ti = $_POST['impact_test_text'] ?? [];
    $ta = $_POST['impact_test_author'] ?? [];
    for($i=0;$i<count($ti);$i++){ if(trim($ti[$i])!=='') $impact_testimonials[] = ['text'=>trim($ti[$i]),'author'=>trim($ta[$i] ?? '')]; }

    // contact
    $contact_address = trim($_POST['contact_address'] ?? '');
    $contact_phone = trim($_POST['contact_phone'] ?? '');
    $contact_email = trim($_POST['contact_email'] ?? '');
    $contact_hours = trim($_POST['contact_hours'] ?? '');

    $new = [
      'site_title' => $site_title,
      'home' => [
        'tagline' => $home_tagline,
        'intro' => $home_intro,
        'cta_enrol_text' => $cta_enrol,
        'cta_prospectus_text' => $cta_prospectus,
        'hero_image' => $site_hero ?? ($content['home']['hero_image'] ?? null),
        'featured' => $featured,
        'gallery' => $site_gallery,
        'accreditations' => $site_accredit
      ],
      'about' => [
        'mission' => $about_mission,
        'vision' => $about_vision,
        'founder_message' => $founder,
        'core_values' => $core_values
      ]
      ,
      'admissions' => [
        'intro' => $ad_intro,
        'fees' => $ad_fees,
        'apply_instructions' => $ad_apply
      ],
      'impact' => [
        'students_trained' => $impact_students,
        'partners' => $impact_partners,
        'placement_rate' => $impact_rate,
        'community_projects' => $impact_projects,
        'testimonials' => $impact_testimonials
      ],
      'contact' => [
        'address' => $contact_address,
        'phone' => $contact_phone,
        'email' => $contact_email,
        'hours' => $contact_hours
      ]
    ];

    copy($file, $file . '.bak.' . date('Ymd_His'));
    file_put_contents($file, json_encode($new, JSON_PRETTY_PRINT));
    header('Location: /admin/site.php?success=1'); exit;
  }
}

include __DIR__ . '/../inc/header.php';
?>
<main id="main" class="container mx-auto px-6 py-14">
  <header class="flex items-center justify-between">
    <h1 class="text-2xl font-bold text-[#1B5E20]">Site content editor</h1>
    <div><a href="/admin/" class="text-sm text-gray-600">Back</a></div>
  </header>

  <?php if(file_exists($file)): ?>
    <div class="mt-2 text-xs text-gray-500">Reading: <code><?php echo htmlspecialchars($file); ?></code> — last modified <?php echo date('Y-m-d H:i:s', filemtime($file)); ?></div>
    <details class="mt-2 text-xs text-gray-600 border rounded bg-white p-2 w-full max-w-3xl">
      <summary class="cursor-pointer">Debug: content loaded (click to expand)</summary>
      <pre class="whitespace-pre-wrap text-xs mt-2 p-2 bg-gray-50 border rounded" style="max-height:240px;overflow:auto"><?php echo htmlspecialchars(json_encode($content, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE)); ?></pre>
    </details>
  <?php else: ?>
    <div class="mt-2 text-xs text-red-600">Warning: <?php echo htmlspecialchars($file); ?> not found or unreadable.</div>
  <?php endif; ?>

  <?php if(isset($_GET['success'])): ?>
    <div class="mt-4 p-3 bg-[#ecfff0] border-l-4 border-green-400 text-[#1B5E20]">Saved successfully.</div>
  <?php endif; ?>

  <?php if(!empty($errors)): ?><div class="mt-4 p-3 bg-[#fff6f6] border-l-4 border-red-400 text-[#8B0000]"><?php echo implode('<br>', $errors); ?></div><?php endif; ?>

  <form method="post" enctype="multipart/form-data" class="mt-4 bg-white border rounded p-4 space-y-3">
    <?php echo csrf_field(); ?>
    <label class="block">Site title<input name="site_title" value="<?php echo htmlspecialchars($content['site_title'] ?? 'Gleab Skills Training Institute'); ?>" class="w-full px-3 py-2 border rounded mt-1" /></label>

    <h3 class="font-semibold">Home</h3>
    <label class="block">Tagline<input name="home_tagline" value="<?php echo htmlspecialchars($content['home']['tagline'] ?? 'Empowering Skills. Transforming Futures.'); ?>" class="w-full px-3 py-2 border rounded mt-1" /></label>
    <label class="block">Intro<textarea name="home_intro" class="w-full px-3 py-2 border rounded mt-1"><?php echo htmlspecialchars($content['home']['intro'] ?? ''); ?></textarea></label>
    <div class="grid md:grid-cols-2 gap-3">
      <div>
        <label class="block">Hero image (recommended 1200x600)</label>
        <?php if(!empty($content['home']['hero_image'])): ?>
          <div class="mt-2">
            <img src="<?php echo htmlspecialchars($content['home']['hero_image']); ?>" alt="hero" style="max-width:100%;height:auto"/>
            <form method="post" class="mt-2" onsubmit="return confirm('Remove hero image?');">
              <?php echo csrf_field(); ?>
              <input type="hidden" name="action" value="remove_hero" />
              <button class="text-xs text-red-600">Remove hero</button>
            </form>
          </div>
        <?php endif; ?>
        <input type="file" name="home_hero" accept="image/*" class="mt-2" />
      </div>
      <div>
        <label class="block">Home gallery (add images)</label>
        <?php if(!empty($content['home']['gallery'])): ?>
          <div class="mt-2 grid grid-cols-3 gap-2">
            <?php foreach($content['home']['gallery'] as $i => $g): ?>
              <div class="p-1 border rounded text-center relative">
                <img src="<?php echo htmlspecialchars($g); ?>" alt="gallery" style="max-width:100%;height:80px;object-fit:cover" />
                <form method="post" onsubmit="return confirm('Remove this gallery image?');" style="margin-top:6px;">
                  <?php echo csrf_field(); ?>
                  <input type="hidden" name="action" value="remove_gallery" />
                  <input type="hidden" name="index" value="<?php echo $i; ?>" />
                  <button class="text-xs text-red-600">Remove</button>
                </form>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
        <input type="file" name="home_gallery[]" accept="image/*" multiple class="mt-2" />
      </div>
    </div>
    <div class="mt-3">
      <label class="block">Accreditation badges</label>
      <?php if(!empty($content['home']['accreditations'])): ?>
        <div class="mt-2 flex gap-2 items-center">
          <?php foreach($content['home']['accreditations'] as $i => $a): ?>
            <div class="p-1 border rounded text-center">
              <img src="<?php echo htmlspecialchars($a); ?>" alt="badge" style="height:40px;display:block"/>
                <form method="post" onsubmit="return confirm('Remove this badge?');">
                  <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="remove_accredit" />
                <input type="hidden" name="index" value="<?php echo $i; ?>" />
                <button class="text-xs text-red-600 mt-1">Remove</button>
              </form>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
      <input type="file" name="accreditation[]" accept="image/*" multiple class="mt-2" />
    </div>
    <div class="grid md:grid-cols-2 gap-2">
      <label>CTA Enroll<input name="cta_enrol" value="<?php echo htmlspecialchars($content['home']['cta_enrol_text'] ?? 'Enroll Now'); ?>" class="w-full px-3 py-2 border rounded mt-1" /></label>
      <label>CTA Prospectus<input name="cta_prospectus" value="<?php echo htmlspecialchars($content['home']['cta_prospectus_text'] ?? 'Download Prospectus'); ?>" class="w-full px-3 py-2 border rounded mt-1" /></label>
    </div>
    <div>
      <label class="block mb-2">Featured stats (label and value)</label>
      <div id="featuredList" class="space-y-2">
        <?php foreach($content['home']['featured'] ?? [] as $i => $f): ?>
          <div class="grid md:grid-cols-2 gap-2 items-center">
            <input name="featured_label[]" value="<?php echo htmlspecialchars($f['label']); ?>" class="px-3 py-2 border rounded" placeholder="Label" />
            <input name="featured_value[]" value="<?php echo htmlspecialchars($f['value']); ?>" class="px-3 py-2 border rounded" placeholder="Value" />
          </div>
        <?php endforeach; ?>
      </div>
      <button type="button" onclick="addFeatured();" class="mt-2 btn-outline">Add another</button>
    </div>

    <h3 class="font-semibold">About</h3>
    <label>Mission<textarea name="about_mission" class="w-full px-3 py-2 border rounded mt-1"><?php echo htmlspecialchars($content['about']['mission'] ?? ''); ?></textarea></label>
    <label>Vision<textarea name="about_vision" class="w-full px-3 py-2 border rounded mt-1"><?php echo htmlspecialchars($content['about']['vision'] ?? ''); ?></textarea></label>
    <label>Founder message<textarea name="founder_message" class="w-full px-3 py-2 border rounded mt-1"><?php echo htmlspecialchars($content['about']['founder_message'] ?? ''); ?></textarea></label>

    <label>Core values (one per line)<textarea name="core_values" class="w-full px-3 py-2 border rounded mt-1"><?php echo htmlspecialchars(implode("\n", ($content['about']['core_values'] ?? []))); ?></textarea></label>

    <h3 class="font-semibold">Admissions</h3>
    <label>Intro<textarea name="admissions_intro" class="w-full px-3 py-2 border rounded mt-1"><?php echo htmlspecialchars($content['admissions']['intro'] ?? ''); ?></textarea></label>
    <label>Fees guidance<textarea name="admissions_fees" class="w-full px-3 py-2 border rounded mt-1"><?php echo htmlspecialchars($content['admissions']['fees'] ?? ''); ?></textarea></label>
    <label>How to apply<textarea name="admissions_apply" class="w-full px-3 py-2 border rounded mt-1"><?php echo htmlspecialchars($content['admissions']['apply_instructions'] ?? ''); ?></textarea></label>

    <h3 class="font-semibold">Impact metrics</h3>
    <div class="grid md:grid-cols-4 gap-2">
      <label>Students trained<input name="impact_students" value="<?php echo htmlspecialchars($content['impact']['students_trained'] ?? ''); ?>" class="w-full px-3 py-2 border rounded mt-1" /></label>
      <label>Partners<input name="impact_partners" value="<?php echo htmlspecialchars($content['impact']['partners'] ?? ''); ?>" class="w-full px-3 py-2 border rounded mt-1" /></label>
      <label>Placement rate<input name="impact_rate" value="<?php echo htmlspecialchars($content['impact']['placement_rate'] ?? ''); ?>" class="w-full px-3 py-2 border rounded mt-1" /></label>
      <label>Community projects<input name="impact_projects" value="<?php echo htmlspecialchars($content['impact']['community_projects'] ?? ''); ?>" class="w-full px-3 py-2 border rounded mt-1" /></label>
    </div>
    <div class="mt-3">
      <label class="block mb-1">Testimonials</label>
      <div id="testimonials">
        <?php foreach($content['impact']['testimonials'] ?? [] as $i => $t): ?>
          <div class="grid md:grid-cols-2 gap-2 mb-2">
            <input name="impact_test_text[]" value="<?php echo htmlspecialchars($t['text']); ?>" placeholder="Testimonial text" class="px-3 py-2 border rounded" />
            <input name="impact_test_author[]" value="<?php echo htmlspecialchars($t['author']); ?>" placeholder="Author" class="px-3 py-2 border rounded" />
          </div>
        <?php endforeach; ?>
      </div>
      <button type="button" onclick="addTestimonial();" class="mt-1 btn-outline">Add testimonial</button>
    </div>

    <h3 class="font-semibold">Contact details</h3>
    <div class="grid md:grid-cols-2 gap-2">
      <label>Address<input name="contact_address" value="<?php echo htmlspecialchars($content['contact']['address'] ?? ''); ?>" class="w-full px-3 py-2 border rounded mt-1" /></label>
      <label>Phone<input name="contact_phone" value="<?php echo htmlspecialchars($content['contact']['phone'] ?? ''); ?>" class="w-full px-3 py-2 border rounded mt-1" /></label>
      <label>Email<input name="contact_email" value="<?php echo htmlspecialchars($content['contact']['email'] ?? ''); ?>" class="w-full px-3 py-2 border rounded mt-1" /></label>
      <label>Office hours<input name="contact_hours" value="<?php echo htmlspecialchars($content['contact']['hours'] ?? ''); ?>" class="w-full px-3 py-2 border rounded mt-1" /></label>
    </div>

    <div>
      <button class="btn-primary" type="submit">Save changes</button>
    </div>
  </form>

  <script>
    function addFeatured(){
      const container = document.getElementById('featuredList');
      const el = document.createElement('div');
      el.className = 'grid md:grid-cols-2 gap-2 items-center';
      el.innerHTML = '<input name="featured_label[]" class="px-3 py-2 border rounded" placeholder="Label" /><input name="featured_value[]" class="px-3 py-2 border rounded" placeholder="Value" />';
      container.appendChild(el);
    }
    function addTestimonial(){
      const container = document.getElementById('testimonials');
      const el = document.createElement('div');
      el.className = 'grid md:grid-cols-2 gap-2 mb-2';
      el.innerHTML = '<input name="impact_test_text[]" placeholder="Testimonial text" class="px-3 py-2 border rounded" />\n            <input name="impact_test_author[]" placeholder="Author" class="px-3 py-2 border rounded" />';
      container.appendChild(el);
    }
  </script>

</main>

<?php include __DIR__ . '/../inc/footer.php'; ?>
