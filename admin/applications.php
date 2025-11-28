<?php
require_once __DIR__ . '/../inc/auth.php';
require_admin();

$enrollFile = __DIR__ . '/../data/enrollments.json';
$contactFile = __DIR__ . '/../data/contact_submissions.json';

$enrollments = file_exists($enrollFile) ? json_decode(file_get_contents($enrollFile), true) : [];
$contacts = file_exists($contactFile) ? json_decode(file_get_contents($contactFile), true) : [];

// export handling
if(isset($_GET['export'])){
  $which = $_GET['export'];
  if($which === 'enrollments'){
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="enrollments.csv"');
    $out = fopen('php://output','w');
    fputcsv($out, ['fullname','email','phone','course','notes','received','ip']);
    foreach($enrollments as $r) fputcsv($out, [$r['fullname'],$r['email'],$r['phone'],$r['course'],$r['notes'],$r['received'],$r['ip']]);
    fclose($out); exit;
  }
  if($which === 'contacts'){
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="contacts.csv"');
    $out = fopen('php://output','w');
    fputcsv($out, ['name','email','subject','message','received','ip']);
    foreach($contacts as $r) fputcsv($out, [$r['name'],$r['email'],$r['subject'],$r['message'],$r['received'],$r['ip']]);
    fclose($out); exit;
  }
}

include __DIR__ . '/../inc/header.php';
?>
<main id="main" class="container mx-auto px-6 py-14">
  <header class="flex items-center justify-between">
    <h1 class="text-2xl font-bold text-[#1B5E20]">Applications & Messages</h1>
    <div><a href="/admin/" class="text-sm text-gray-600">Back</a></div>
  </header>

  <section class="mt-6 grid md:grid-cols-2 gap-6">
    <div class="bg-white border rounded p-4">
      <div class="flex items-center justify-between">
        <h2 class="font-semibold">Enrollments (<?php echo count($enrollments); ?>)</h2>
        <div class="flex gap-2">
          <a href="?export=enrollments" class="text-sm btn-outline">Export CSV</a>
        </div>
      </div>

      <div class="mt-3 space-y-2 text-sm text-gray-700 max-h-96 overflow-auto">
        <?php foreach(array_reverse($enrollments) as $r): ?>
          <div class="p-2 border rounded">
            <div class="font-semibold"><?php echo htmlspecialchars($r['fullname']); ?> <span class="text-xs text-gray-400"><?php echo htmlspecialchars($r['course']); ?></span></div>
            <div class="text-xs text-gray-500"><?php echo htmlspecialchars($r['email']); ?> · <?php echo htmlspecialchars($r['phone']); ?> · <?php echo htmlspecialchars($r['received']); ?></div>
            <div class="mt-2 text-sm text-gray-700"><?php echo nl2br(htmlspecialchars($r['notes'])); ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="bg-white border rounded p-4">
      <div class="flex items-center justify-between">
        <h2 class="font-semibold">Contact messages (<?php echo count($contacts); ?>)</h2>
        <a href="?export=contacts" class="text-sm btn-outline">Export CSV</a>
      </div>

      <div class="mt-3 space-y-2 text-sm text-gray-700 max-h-96 overflow-auto">
        <?php foreach(array_reverse($contacts) as $m): ?>
          <div class="p-2 border rounded">
            <div class="font-semibold"><?php echo htmlspecialchars($m['name']); ?> <span class="text-xs text-gray-400"><?php echo htmlspecialchars($m['email']); ?></span></div>
            <div class="text-xs text-gray-500"><?php echo htmlspecialchars($m['received']); ?></div>
            <div class="mt-2 text-sm text-gray-700"><?php echo nl2br(htmlspecialchars($m['message'])); ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>

<?php include __DIR__ . '/../inc/footer.php'; ?>
