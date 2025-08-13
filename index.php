<?php require 'header.php'; ?>
<div class="row">
  <div class="col-md-4 mb-3">
    <div class="card shadow-sm">
      <div class="card-body text-center">
        <h5 class="card-title">Classes</h5>
        <p><a href="classes_list.php" class="btn btn-primary">View Classes</a></p>
        <p><a href="classes_add.php" class="btn btn-success">Add Class</a></p>
      </div>
    </div>
  </div>
  <div class="col-md-4 mb-3">
    <div class="card shadow-sm">
      <div class="card-body text-center">
        <h5 class="card-title">Students</h5>
        <p><a href="students_list.php" class="btn btn-primary">View Students</a></p>
        <p><a href="students_add.php" class="btn btn-success">Add Student</a></p>
      </div>
    </div>
  </div>
  <div class="col-md-4 mb-3">
    <div class="card shadow-sm">
      <div class="card-body text-center">
        <h5 class="card-title">Sessions</h5>
        <p><a href="sessions_list.php" class="btn btn-primary">View Sessions</a></p>
        <p><a href="sessions_add.php" class="btn btn-success">Add Session</a></p>
      </div>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-md-6 mb-3">
    <div class="card shadow-sm">
      <div class="card-body text-center">
        <h5 class="card-title">Attendance</h5>
        <p><a href="attendance.php" class="btn btn-warning">Mark Attendance</a></p>
      </div>
    </div>
  </div>
  <div class="col-md-6 mb-3">
    <div class="card shadow-sm">
      <div class="card-body text-center">
        <h5 class="card-title">Reports</h5>
        <p><a href="report_class.php" class="btn btn-info">Class Reports</a></p>
        <p><a href="report_student.php" class="btn btn-info">Student Reports</a></p>
      </div>
    </div>
  </div>
</div>
<?php require 'footer.php'; ?>
