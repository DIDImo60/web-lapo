<?php
// export.php — تصدير بيانات المواد كملف CSV
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="gpa_results.csv"');

$courses = $_POST['course']  ?? [];
$credits = $_POST['credits'] ?? [];
$grades  = $_POST['grade']   ?? [];

$out = fopen('php://output', 'w');
fputcsv($out, ['Course', 'Credits', 'Grade Points', 'Weighted Points']);

$totalPoints  = 0;
$totalCredits = 0;

for ($i = 0; $i < count($courses); $i++) {
    $cr  = floatval($credits[$i]);
    $g   = floatval($grades[$i]);
    if ($cr <= 0) continue;
    $pts           = $cr * $g;
    $totalPoints  += $pts;
    $totalCredits += $cr;
    fputcsv($out, [
        htmlspecialchars($courses[$i]),
        $cr,
        $g,
        $pts
    ]);
}

if ($totalCredits > 0) {
    $gpa = $totalPoints / $totalCredits;
    fputcsv($out, []);
    fputcsv($out, ['Total Credits', $totalCredits, '', '']);
    fputcsv($out, ['GPA', number_format($gpa, 2), '', '']);
}

fclose($out);
exit;
?>
