<?php
require_once __DIR__ . '/../inc/auth.php';
require_admin();

$coursesFile = __DIR__ . '/../data/courses.json';
$courses = json_decode(file_get_contents($coursesFile), true) ?: [];

function slugify($text){
  $text = preg_replace('/[^\p{L}0-9]+/u', '-', mb_strtolower(trim($text)));
  return trim($text, '-');
}

$editing = null;
$errors = [];
if(isset($_GET['id'])){
  $found = false;
  foreach($courses as $c){
    if($c['id'] === $_GET['id']){ $editing = $c; $found = true; break; }
  }
  if(!$found) $errors[] = 'Course not found: ' . htmlspecialchars($_GET['id']);
}
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  include_once __DIR__ . '/../inc/csrf.php';
  if(!validate_csrf()){
    $errors[] = 'Invalid form submission (security token mismatch)';
  }
  // support delete image request
  if(isset($_POST['action']) && $_POST['action'] === 'delete_image' && !empty($_POST['id'])){
    include_once __DIR__ . '/../inc/media.php';
    $idToDel = $_POST['id'];
    foreach($courses as $k => $c){
      if($c['id'] === $idToDel){
        if(!empty($c['image'])) media_delete($c['image']);
        // remove image from course and save
        $courses[$k]['image'] = null;
        copy($coursesFile, $coursesFile . '.bak.' . date('Ymd_His'));
        file_put_contents($coursesFile, json_encode($courses, JSON_PRETTY_PRINT));
        header('Location: /admin/course_edit.php?id=' . urlencode($idToDel)); exit;
      }
    }
  }
  // validate and add/update
  $title = trim($_POST['title'] ?? '');
  $short = trim($_POST['short'] ?? '');
  $skills = trim($_POST['skills'] ?? '');
  $duration = trim($_POST['duration'] ?? '');
  $cert = trim($_POST['cert'] ?? '');
  $entry = trim($_POST['entry'] ?? '');
  $category = trim($_POST['category'] ?? '');
  $id = trim($_POST['id'] ?? '');

  if(!$title) $errors[] = 'Title is required';

  // handle image upload if present
  include_once __DIR__ . '/../inc/media.php';
  if(!empty($_FILES['course_image']) && $_FILES['course_image']['tmp_name']){
    $rimg = media_save_image($_FILES['course_image'], 'courses', $id ?: null);
    if(isset($rimg['error'])) $errors[] = 'Image upload: ' . $rimg['error'];
    else $imgPath = $rimg['path'];
  }

  if(empty($errors)){
    // process skills (| separated) into array
    $skillsArr = $skills ? array_values(array_filter(array_map('trim', explode('|', $skills)))) : [];

    // generate id if missing
    if(!$id) $id = slugify($title);

    // create object
    $courseObj = [
      'id' => $id,
      'title' => $title,
      'short' => $short,
      'image' => $imgPath ?? ($editing['image'] ?? null),
      'skills' => $skillsArr,
      'duration' => $duration,
      'cert' => $cert,
      'entry' => $entry,
      'category' => $category
    ];

    // backup and write
    copy($coursesFile, $coursesFile . '.bak.' . date('Ymd_His'));

    // update existing or add
    $found = false;
    foreach($courses as $k => $c){
      if($c['id'] === $id){ $courses[$k] = $courseObj; $found = true; break; }
    }
    if(!$found) $courses[] = $courseObj;

    file_put_contents($coursesFile, json_encode($courses, JSON_PRETTY_PRINT));
    header('Location: /admin/courses.php'); exit;
  }
}

include __DIR__ . '/../inc/header.php';
?>
<main id="main" class="container mx-auto px-6 py-14">
  <header class="flex items-center justify-between">
    <h1 class="text-2xl font-bold text-[#1B5E20]"><?php echo $editing ? 'Edit course' : 'Add course'; ?></h1>
    <div>
      <a href="/admin/courses.php" class="text-sm text-gray-600">Back to courses</a>
    </div>
  </header>

  <?php if(file_exists($coursesFile)): ?>
    <div class="mt-2 text-xs text-gray-500">Reading: <code><?php echo htmlspecialchars($coursesFile); ?></code> — last modified <?php echo date('Y-m-d H:i:s', filemtime($coursesFile)); ?></div>
    <details class="mt-2 text-xs text-gray-600 border rounded bg-white p-2 w-full max-w-3xl">
      <summary class="cursor-pointer">Debug: course data (click to expand)</summary>
      <pre class="whitespace-pre-wrap text-xs mt-2 p-2 bg-gray-50 border rounded" style="max-height:300px;overflow:auto"><?php echo htmlspecialchars(json_encode($courses, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE)); ?></pre>
    </details>
  <?php else: ?>
    <div class="mt-2 text-xs text-red-600">Warning: <?php echo htmlspecialchars($coursesFile); ?> not found or unreadable.</div>
  <?php endif; ?>

  <?php if(!empty($errors)): ?>
    <div class="mt-4 p-3 bg-[#fff6f6] border-l-4 border-red-400 text-[#8B0000]">
      <?php echo implode('<br>', array_map('htmlspecialchars', $errors)); ?>
    </div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data" class="mt-6 bg-white p-4 border rounded">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="id" value="<?php echo htmlspecialchars($editing['id'] ?? ''); ?>" />
    <label class="block mb-2">Title<input name="title" value="<?php echo htmlspecialchars($editing['title'] ?? ''); ?>" required class="w-full px-3 py-2 border rounded mt-1" /></label>
    <label class="block mb-2">Short description<textarea name="short" class="w-full px-3 py-2 border rounded mt-1"><?php echo htmlspecialchars($editing['short'] ?? ''); ?></textarea></label>
    <label class="block mb-2">Skills (pipe-separated)<input name="skills" value="<?php echo htmlspecialchars(isset($editing['skills']) ? implode('|', $editing['skills']) : ''); ?>" class="w-full px-3 py-2 border rounded mt-1" /></label>
    <label class="block mb-2">Course image
      <?php if(!empty($editing['image'])): ?>
        <div class="mt-2 mb-2">
          <img src="<?php echo htmlspecialchars($editing['image']); ?>" alt="image" style="height:80px;display:block"/>
          <form method="post" onsubmit="return confirm('Remove the course image?');" style="display:inline">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($editing['id']); ?>">
            <input type="hidden" name="action" value="delete_image">
            <button class="text-xs text-red-600 mt-2">Remove image</button>
          </form>
        </div>
      <?php endif; ?>
      <input type="file" name="course_image" accept="image/*" />
    </label>
    <div class="grid md:grid-cols-3 gap-3">
      <label class="block">Duration<input name="duration" value="<?php echo htmlspecialchars($editing['duration'] ?? ''); ?>" class="w-full px-3 py-2 border rounded mt-1" /></label>
      <label class="block">Certification<input name="cert" value="<?php echo htmlspecialchars($editing['cert'] ?? ''); ?>" class="w-full px-3 py-2 border rounded mt-1" /></label>
      <label class="block">Entry<input name="entry" value="<?php echo htmlspecialchars($editing['entry'] ?? ''); ?>" class="w-full px-3 py-2 border rounded mt-1" /></label>
    </div>
    <label class="block mt-3">Category<input name="category" value="<?php echo htmlspecialchars($editing['category'] ?? ''); ?>" class="w-full px-3 py-2 border rounded mt-1" /></label>

    <div class="mt-4 flex gap-2">
      <button class="btn-primary" type="submit"><?php echo $editing ? 'Save changes' : 'Create course'; ?></button>
      <?php if($editing): ?><a href="/admin/courses.php" class="btn-outline">Cancel</a><?php endif; ?>
    </div>
  </form>

</main>

<?php include __DIR__ . '/../inc/footer.php'; ?>
