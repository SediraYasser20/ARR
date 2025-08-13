<?php require 'header.php';
$month = (int)($_GET['month'] ?? date('m')); $year=(int)($_GET['year'] ?? date('Y'));
$from = sprintf('%04d-%02d-01',$year,$month); $to = date('Y-m-d', strtotime("$from +1 month -1 day"));
$classes = $pdo->query('SELECT * FROM classes ORDER BY name')->fetchAll();
?>
<h3>الصف Reports — <?=h(date('F', strtotime($from)))?> <?=$year?></h3>
<form method="get"><input type="hidden" name="route" value="reports_class">Month <input name="month" value="<?=$month?>" type="number" min="1" max="12"> Year <input name="year" value="<?=$year?>"> <button>Go</button></form>
<?php foreach($classes as $c): $s=$pdo->prepare('SELECT COUNT(*) FROM sessions WHERE class_id=? AND session_date BETWEEN ? AND ?'); $s->execute([$c['id'],$from,$to]); $total_sessions=(int)$s->fetchColumn(); if($total_sessions===0) continue;
    $st=$pdo->prepare('SELECT COUNT(*) FROM class_student WHERE class_id=?'); $st->execute([$c['id']]); $student_count=(int)$st->fetchColumn();
    $a=$pdo->prepare('SELECT SUM(a.present) as presents, SUM(a.brought_costume) as costumes FROM attendance a JOIN sessions s ON s.id=a.session_id WHERE s.class_id=? AND s.session_date BETWEEN ? AND ?'); $a->execute([$c['id'],$from,$to]); $am=$a->fetch();
    $presents=(int)($am['presents'] ?? 0); $costumes=(int)($am['costumes'] ?? 0); $possible=$total_sessions * max(1,$student_count);
    $attendance_rate = $possible ? round($presents/$possible*100,1) : 0; $costume_rate = $possible ? round($costumes/$possible*100,1) : 0;
?>
<div style="border:1px solid #ddd;padding:8px;margin-bottom:10px"><strong><?=h($c['name'])?></strong><br>Sessions: <?=$total_sessions?> | الطالبs: <?=$student_count?> | الحضور: <?=$attendance_rate?>% | الزي الرياضي: <?=$costume_rate?>% <div><a href="sessions_list.php?class_id=<?= $c['id'] ?>">Sessions</a></div></div>
<?php endforeach; require 'footer.php'; ?>