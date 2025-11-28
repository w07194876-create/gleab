<?php
require_once __DIR__ . '/../inc/auth.php';
require_admin();

$coursesFile = __DIR__ . '/../data/courses.json';
$courses = json_decode(file_get_contents($coursesFile), true) ?: [];

function backup_courses(){
  global $coursesFile;
  $bak = $coursesFile . '.bak.' . date('Ymd_His');
  copy($coursesFile, $bak);
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
  include_once __DIR__ . '/../inc/csrf.php';
  if(!validate_csrf()){
    header('Location: /admin/courses.php?err=csrf'); exit;
  }
  // handle delete action
  $action = $_POST['action'] ?? '';
  if($action === 'delete' && !empty($_POST['id'])){
    backup_courses();
    $id = $_POST['id'];
    $courses = array_values(array_filter($courses, function($c) use($id){ return $c['id'] !== $id; }));
    file_put_contents($coursesFile, json_encode($courses, JSON_PRETTY_PRINT));
    header('Location: /admin/courses.php'); exit;
  }
}

include __DIR__ . '/../inc/header.php';
?>
<main id="main" class="container mx-auto px-6 py-14">
  <header class="flex items-center justify-between">
    <h1 class="text-2xl font-bold text-[#1B5E20]">Manage courses</h1>
    <div class="flex gap-3">
      <a href="/admin/" class="text-sm text-gray-600">Back</a>
      <a href="/admin/course_edit.php" class="inline-flex items-center px-3 py-1 rounded btn-primary">Add course</a>
    </div>
  </header>

  <section class="mt-6">
    <div class="text-sm text-gray-600">Total courses: <?php echo count($courses); ?></div>
    <div class="mt-4 grid gap-3">
      <?php foreach($courses as $c): ?>
        <div class="p-3 border rounded bg-white flex items-start justify-between">
          <div>
            <div class="flex items-center gap-3">
              <?php if(!empty($c['image'])): ?><img src="<?php echo htmlspecialchars($c['image']); ?>" alt="thumb" style="height:48px;width:64px;object-fit:cover;border-radius:6px"/><?php endif; ?>
              <div class="font-semibold text-[#1B5E20]"><?php echo htmlspecialchars($c['title']); ?> <span class="text-xs text-gray-400">(<?php echo htmlspecialchars($c['category']); ?>)</span></div>
            </div>
            <div class="text-sm text-gray-600 mt-1"><?php echo htmlspecialchars($c['short']); ?></div>
          </div>
          <div class="flex gap-2 items-center">
            <a href="/course_detail.php?id=<?php echo urlencode($c['id']); ?>" class="text-sm text-gray-600">View</a>
            <a href="/admin/course_edit.php?id=<?php echo urlencode($c['id']); ?>" class="text-sm text-[#1B5E20]">Edit</a>
            <form method="post" onsubmit="return confirm('Delete this course?');" style="display:inline">
              <?php echo csrf_field(); ?>
              <input type="hidden" name="id" value="<?php echo htmlspecialchars($c['id']); ?>">
              <input type="hidden" name="action" value="delete">
              <button type="submit" class="text-sm text-red-600">Delete</button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
</main>

<?php include __DIR__ . '/../inc/footer.php'; ?>
