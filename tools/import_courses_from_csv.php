<?php
// Simple CSV -> JSON converter for courses list
// Usage: php import_courses_from_csv.php data/courses.csv data/courses.json

$in = $argv[1] ?? null;
$out = $argv[2] ?? null;
if(!$in || !$out){
  echo "Usage: php import_courses_from_csv.php <in.csv> <out.json>\n";
  exit(1);
}

if(!file_exists($in)){
  echo "Input file not found: $in\n";
  exit(1);
}

$rows = array_map('str_getcsv', file($in));
$headers = array_map('trim', array_shift($rows));
// Normalize headers to lowercase for flexible mapping
$hmap = array_map(function($h){ return strtolower(trim($h)); }, $headers);

// helper to find index by searching keywords
function findIndex($hmap, $keywords){
  foreach($hmap as $i => $h){
    foreach($keywords as $k) if(strpos($h, $k) !== false) return $i;
  }
  return null;
}

$titleIdx = findIndex($hmap, ['title','course','course name','course_title','course_title','course name']);
$shortIdx = findIndex($hmap, ['short','description','summary','brief']);
$skillsIdx = findIndex($hmap, ['skills','skill']);
$durationIdx = findIndex($hmap, ['duration','length']);
$certIdx = findIndex($hmap, ['cert','certificate','qualification']);
$entryIdx = findIndex($hmap, ['entry','requirements']);
$idIdx = findIndex($hmap, ['id','slug']);
$categoryIdx = findIndex($hmap, ['category','track','department']);
$outArr = [];

foreach($rows as $r){
  // skip rows that are shorter than the headers (blank trailing columns OK)
  if(count($r) < 1) continue;

  $title = $titleIdx !== null ? trim($r[$titleIdx] ?? '') : '';
  if($title === '') continue; // skip rows with no title

  $id = '';
  if($idIdx !== null) $id = trim($r[$idIdx] ?? '');
  if($id === '') $id = preg_replace('/[^a-z0-9]+/','-', strtolower($title));

  $short = $shortIdx !== null ? trim($r[$shortIdx] ?? '') : '';
  $duration = $durationIdx !== null ? trim($r[$durationIdx] ?? '') : '';
  $cert = $certIdx !== null ? trim($r[$certIdx] ?? '') : '';
  $entry = $entryIdx !== null ? trim($r[$entryIdx] ?? '') : '';
  $category = $categoryIdx !== null ? trim($r[$categoryIdx] ?? '') : '';

  $skillsCell = $skillsIdx !== null ? trim($r[$skillsIdx] ?? '') : '';
  $skills = [];
  if($skillsCell !== ''){
    // allow | or , separations
    $skills = array_map('trim', preg_split('/\||,/', $skillsCell));
    $skills = array_values(array_filter($skills));
  }

  $outArr[] = [
    'id' => $id,
    'title' => $title,
    'short' => $short,
    'skills' => $skills,
    'duration' => $duration,
    'cert' => $cert,
    'entry' => $entry,
    'category' => $category
  ];
}

// Try to encode safely — if there are invalid characters use PARTIAL_OUTPUT_ON_ERROR and UNESCAPED_UNICODE
$json = json_encode($outArr, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_PARTIAL_OUTPUT_ON_ERROR);
if($json === false){
  // fallback: attempt to clean non-UTF8 bytes then encode again
  array_walk_recursive($outArr, function(&$v){ if(is_string($v)) $v = mb_convert_encoding($v, 'UTF-8', 'UTF-8'); });
  $json = json_encode($outArr, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_PARTIAL_OUTPUT_ON_ERROR);
}

file_put_contents($out, $json ?: "[]");
echo "Wrote " . count($outArr) . " course(s) (json length " . strlen($json ?: '') . ") to $out\n";
