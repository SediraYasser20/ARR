<?php require 'header.php'; ?>

<div style="text-align: center; margin-bottom: 30px;">
    <h1>لوحة التحكم الرئيسية</h1>
    <p>مرحباً بك في نظام تسجيل الحضور والغياب. من هنا يمكنك إدارة كافة جوانب النظام.</p>
</div>

<div style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center;">
    <div style="flex: 1; min-width: 280px; max-width: 350px; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); text-align: center;">
        <h4>إدارة الفصول</h4>
        <p>عرض وإضافة وتعديل الفصول الدراسية.</p>
        <a href="classes_list.php" class="btn">عرض الفصول</a>
        <a href="classes_add.php" class="btn" style="background-color: #28a745;">إضافة فصل</a>
    </div>
    <div style="flex: 1; min-width: 280px; max-width: 350px; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); text-align: center;">
        <h4>إدارة الطلاب</h4>
        <p>عرض وإضافة وتعديل بيانات الطلاب.</p>
        <a href="students_list.php" class="btn">عرض الطلاب</a>
        <a href="students_add.php" class="btn" style="background-color: #28a745;">إضافة طالب</a>
    </div>
    <div style="flex: 1; min-width: 280px; max-width: 350px; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); text-align: center;">
        <h4>إدارة الجلسات</h4>
        <p>عرض وإضافة الجلسات لكل فصل.</p>
        <a href="sessions_list.php" class="btn">عرض الجلسات</a>
        <a href="sessions_add.php" class="btn" style="background-color: #28a745;">إضافة جلسة</a>
    </div>
    <div style="flex: 1; min-width: 280px; max-width: 350px; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); text-align: center;">
        <h4>تسجيل الحضور</h4>
        <p>الوصول السريع لتسجيل حضور الطلاب في الجلسات.</p>
        <a href="attendance.php" class="btn" style="background-color: #ffc107; color: #212529;">تسجيل الحضور</a>
    </div>
    <div style="flex: 1; min-width: 280px; max-width: 350px; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); text-align: center;">
        <h4>التقارير</h4>
        <p>عرض تقارير الحضور المفصلة للفصول والطلاب.</p>
        <a href="report_class.php" class="btn" style="background-color: #17a2b8;">تقارير الفصول</a>
        <a href="report_student.php" class="btn" style="background-color: #17a2b8;">تقارير الطلاب</a>
    </div>
</div>

<?php require 'footer.php'; ?>
