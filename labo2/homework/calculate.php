<?php
header('Content-Type: application/json');

// ── اتصال قاعدة البيانات ──────────────────────────────────────
function getDB() {
    try {
        $pdo = new PDO(
            'mysql:host=localhost;dbname=gpa_db;charset=utf8mb4',
            'root',   // غيّر اسم المستخدم إذا لزم
            ''        // غيّر كلمة المرور إذا لزم
        );
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (Exception $e) {
        return null; // لا نوقف التطبيق لو قاعدة البيانات غير متاحة
    }
}

if (!isset($_POST['course'], $_POST['credits'], $_POST['grade'])) {
    echo json_encode(['success' => false, 'message' => 'Data not received.']);
    exit;
}

$courses      = $_POST['course'];
$credits      = $_POST['credits'];
$grades       = $_POST['grade'];
$studentName  = htmlspecialchars($_POST['student_name'] ?? 'Unknown');
$semester     = htmlspecialchars($_POST['semester']     ?? '');
$totalPoints  = 0;
$totalCredits = 0;

// التحقق من التكرار (server-side)
$cleanNames = array_map('strtolower', array_map('trim', $courses));
if (count($cleanNames) !== count(array_unique($cleanNames))) {
    echo json_encode(['success' => false, 'message' => 'Duplicate course names detected.']);
    exit;
}

$tableHtml  = '<table class="table table-bordered mt-3">';
$tableHtml .= '<thead class="thead-dark"><tr>
                 <th>Course</th><th>Credits</th>
                 <th>Grade</th><th>Grade Points</th>
               </tr></thead><tbody>';

$rows = [];
for ($i = 0; $i < count($courses); $i++) {
    $course = htmlspecialchars($courses[$i]);
    $cr     = floatval($credits[$i]);
    $g      = floatval($grades[$i]);
    if ($cr <= 0) continue;
    $pts           = $cr * $g;
    $totalPoints  += $pts;
    $totalCredits += $cr;
    $rows[]     = ['name' => $course, 'cr' => $cr, 'g' => $g, 'pts' => $pts];
    $tableHtml .= "<tr>
                    <td>$course</td><td>$cr</td>
                    <td>$g</td><td>$pts</td>
                   </tr>";
}
$tableHtml .= '</tbody></table>';

if ($totalCredits <= 0) {
    echo json_encode(['success' => false, 'message' => 'No valid courses entered.']);
    exit;
}

$gpa = $totalPoints / $totalCredits;
if ($gpa >= 3.7)     $interpretation = 'Distinction';
elseif ($gpa >= 3.0) $interpretation = 'Merit';
elseif ($gpa >= 2.0) $interpretation = 'Pass';
else                 $interpretation = 'Fail';

$message = "Your GPA is " . number_format($gpa, 2) . " ($interpretation).";

// ── حفظ في قاعدة البيانات ───────────────────────────────────
$saved = false;
$pdo   = getDB();
if ($pdo) {
    try {
        $stmt = $pdo->prepare(
            "INSERT INTO results (student_name, semester, gpa) VALUES (?, ?, ?)"
        );
        $stmt->execute([$studentName, $semester, $gpa]);
        $resultId = $pdo->lastInsertId();

        $stmt2 = $pdo->prepare(
            "INSERT INTO result_courses (result_id, course_name, credits, grade, weighted)
             VALUES (?, ?, ?, ?, ?)"
        );
        foreach ($rows as $r) {
            $stmt2->execute([$resultId, $r['name'], $r['cr'], $r['g'], $r['pts']]);
        }
        $saved = true;
    } catch (Exception $e) {
        // نكمل بدون حفظ لو في خطأ
    }
}

echo json_encode([
    'success'   => true,
    'gpa'       => $gpa,
    'message'   => $message,
    'tableHtml' => $tableHtml,
    'saved'     => $saved,
    'student'   => $studentName,
    'semester'  => $semester,
]);
exit;
?>
