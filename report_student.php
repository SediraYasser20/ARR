<?php require 'header.php';
$student_id = (int)($_GET['id'] ?? 0); $month=(int)($_GET['month'] ?? date('m')); $year=(int)($_GET['year'] ?? date('Y'));
$from = sprintf('%04d-%02d-01',$year,$month); $to = date('Y-m-d', strtotime("$from +1 month -1 day"));
if ($student_id) {
    $st=$pdo->prepare('SELECT * FROM students WHERE id=?'); $st->execute([$student_id]); $student=$st->fetch(); if(!$student) exit('لاt found');
    $q=$pdo->prepare('SELECT COUNT(*) FROM sessions s JOIN class_student cs ON cs.class_id=s.class_id WHERE cs.student_id=? AND s.session_date BETWEEN ? AND ?'); $q->execute([$student_id,$from,$to]); $total_sessions=(int)$q->fetchColumn();
    $q2=$pdo->prepare('SELECT SUM(present) FROM attendance a JOIN sessions s ON s.id=a.session_id WHERE a.student_id=? AND s.session_date BETWEEN ? AND ?'); $q2->execute([$student_id,$from,$to]); $attended=(int)$q2->fetchColumn();
    $q3=$pdo->prepare('SELECT SUM(brought_costume) FROM attendance a JOIN sessions s ON s.id=a.session_id WHERE a.student_id=? AND s.session_date BETWEEN ? AND ?'); $q3->execute([$student_id,$from,$to]); $costumes=(int)$q3->fetchColumn();
    $attendance_rate = $total_sessions ? round($attended/$total_sessions*100,1) : 0; $costume_rate = $total_sessions ? round($costumes/$total_sessions*100,1) : 0;
    echo '<h3>Report for '.h($student['first_name'].' '.$student['last_name']).' — '.h(date('F',strtotime($from))).' '.$year.'</h3>';
    echo '<div>Total sessions: '.$total_sessions.' | Attended: '.$attended.' ('.$attendance_rate.'%) | الزي الرياضي: '.$costume_rate.'%</div>';
    echo '<h4>Per-class breakdown</h4>';
    $per=$pdo->prepare("SELECT c.id,c.name, SUM(CASE WHEN s.session_date BETWEEN ? AND ? THEN 1 ELSE 0 END) as sessions_in_month FROM classes c JOIN class_student cs ON cs.class_id=c.id LEFT JOIN sessions s ON s.class_id=c.id WHERE cs.student_id=? GROUP BY c.id"); $per->execute([$from,$to,$student_id]); $rows=$per->fetchAll();
    foreach($rows as $r){ $q=$pdo->prepare('SELECT COUNT(*) FROM attendance a JOIN sessions s ON s.id=a.session_id WHERE a.student_id=? AND s.class_id=? AND s.session_date BETWEEN ? AND ? AND a.present=1'); $q->execute([$student_id,$r['id'],$from,$to]); $att=(int)$q->fetchColumn(); $sess=(int)$r['sessions_in_month']; $rate = $sess ? round($att/$sess*100,1) : 0; echo '<div>'.h($r['name']).': '.$att.'/'.$sess.' ('.$rate.'%)</div>'; }
    echo '<p><a href="report_student.php">Back</a></p>'; require 'footer.php'; exit;
}
$students = $pdo->query('SELECT * FROM students ORDER BY last_name, first_name')->fetchAll();
?>
<h3>الطالب Reports</h3>
<form method="get">الطالب <select name="id"><?php foreach($students as $s): ?><option value="<?= $s['id'] ?>"><?=h($s['first_name'].' '.$s['last_name'])?></option><?php endforeach; ?></select> Month <input name="month" value="<?=$month?>" type="number" min="1" max="12"> Year <input name="year" value="<?=$year?>"> <button>Go</button></form>
<?php require 'footer.php'; ?>