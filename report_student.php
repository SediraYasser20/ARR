<?php
require 'header.php';

$student_id = (int)($_GET['id'] ?? 0);
$month = (int)($_GET['month'] ?? date('m'));
$year = (int)($_GET['year'] ?? date('Y'));
$from = sprintf('%04d-%02d-01', $year, $month);
$to = date('Y-m-d', strtotime("$from +1 month -1 day"));

if ($student_id) {
    $st = $pdo->prepare('SELECT * FROM students WHERE id=?');
    $st->execute([$student_id]);
    $student = $st->fetch();
    if (!$student) {
        exit('الطالب غير موجود');
    }

    $q = $pdo->prepare('SELECT COUNT(*) FROM sessions s JOIN class_student cs ON cs.class_id=s.class_id WHERE cs.student_id=? AND s.session_date BETWEEN ? AND ?');
    $q->execute([$student_id, $from, $to]);
    $total_sessions = (int)$q->fetchColumn();

    $q2 = $pdo->prepare('SELECT SUM(present) FROM attendance a JOIN sessions s ON s.id=a.session_id WHERE a.student_id=? AND s.session_date BETWEEN ? AND ?');
    $q2->execute([$student_id, $from, $to]);
    $attended = (int)$q2->fetchColumn();

    $q3 = $pdo->prepare('SELECT SUM(brought_costume) FROM attendance a JOIN sessions s ON s.id=a.session_id WHERE a.student_id=? AND s.session_date BETWEEN ? AND ?');
    $q3->execute([$student_id, $from, $to]);
    $costumes = (int)$q3->fetchColumn();

    $attendance_rate = $total_sessions ? round($attended / $total_sessions * 100, 1) : 0;
    $costume_rate = $total_sessions ? round($costumes / $total_sessions * 100, 1) : 0;

    echo '<h3>تقرير الطالب: ' . h($student['first_name'] . ' ' . $student['last_name']) . ' - ' . date('F', strtotime($from)) . ' ' . $year . '</h3>';
    echo '<div style="margin-bottom: 20px;"><strong>إجمالي الجلسات:</strong> ' . $total_sessions . ' | <strong>الحضور:</strong> ' . $attended . ' (' . $attendance_rate . '%) | <strong>الزي:</strong> ' . $costumes . ' (' . $costume_rate . '%)</div>';

    echo '<h4>تفاصيل الحضور حسب الفصل:</h4>';
    $per = $pdo->prepare("SELECT c.id, c.name, COUNT(s.id) as sessions_in_month FROM classes c JOIN class_student cs ON cs.class_id=c.id LEFT JOIN sessions s ON s.class_id=c.id AND s.session_date BETWEEN ? AND ? WHERE cs.student_id=? GROUP BY c.id, c.name");
    $per->execute([$from, $to, $student_id]);
    $rows = $per->fetchAll();

    foreach ($rows as $r) {
        $q = $pdo->prepare('SELECT COUNT(*) FROM attendance a JOIN sessions s ON s.id=a.session_id WHERE a.student_id=? AND s.class_id=? AND s.session_date BETWEEN ? AND ? AND a.present=1');
        $q->execute([$student_id, $r['id'], $from, $to]);
        $att = (int)$q->fetchColumn();
        $sess = (int)$r['sessions_in_month'];
        $rate = $sess ? round($att / $sess * 100, 1) : 0;
        echo '<div>' . h($r['name']) . ': ' . $att . '/' . $sess . ' (' . $rate . '%)</div>';
    }

    echo '<p style="margin-top: 20px;"><a href="report_student.php" class="btn">العودة إلى التقارير</a></p>';
    require 'footer.php';
    exit;
}

$students = $pdo->query('SELECT * FROM students ORDER BY last_name, first_name')->fetchAll();
?>

<h3>تقارير الطلاب</h3>

<form method="get" class="form-inline" style="margin-bottom: 20px;">
    <label for="id" style="margin-left: 10px;">الطالب:</label>
    <select id="id" name="id" style="padding: 8px; border-radius: 4px; border: 1px solid #ccc;">
        <?php foreach ($students as $s): ?>
        <option value="<?= $s['id'] ?>"><?=h($s['first_name'] . ' ' . $s['last_name'])?></option>
        <?php endforeach; ?>
    </select>
    <label for="month" style="margin-left: 10px;">الشهر:</label>
    <input type="number" id="month" name="month" value="<?=$month?>" min="1" max="12" style="padding: 8px; border-radius: 4px; border: 1px solid #ccc;">
    <label for="year" style="margin-left: 10px;">السنة:</label>
    <input type="number" id="year" name="year" value="<?=$year?>" style="padding: 8px; border-radius: 4px; border: 1px solid #ccc;">
    <button type="submit" class="btn">عرض التقرير</button>
</form>

<?php require 'footer.php'; ?>