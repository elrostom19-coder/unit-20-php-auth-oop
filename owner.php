<?php
include 'auth_check.php';

if ($_SESSION['role'] != 'owner') {
    header("Location: " . ($_SESSION['role'] == 'admin' ? 'index.php' : 'student.php'));
    exit();
}

include 'config.php';

$students = $pdo->query("SELECT * FROM students ORDER BY score DESC")->fetchAll(PDO::FETCH_ASSOC);
$total = count($students);
$passed = 0;
foreach ($students as $student) {
    if ($student['score'] >= 50) { $passed++; }
}
$failed = $total - $passed;
$passRate = $total > 0 ? round(($passed / $total) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>WE Student Portal - Owner Report</title>
</head>
<body class="bg-light">
  <?php include 'nav.php'; ?>
  <div class="container">
    <h2 class="mb-4 text-secondary">Owner Report</h2>

    <div class="row g-3 mb-4">
      <div class="col-md-3">
        <div class="card shadow-sm border-0 p-3 text-center">
          <span class="text-muted">Students</span>
          <span class="h3 fw-bold"><?= $total ?></span>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card shadow-sm border-0 p-3 text-center">
          <span class="text-muted">Passed</span>
          <span class="h3 fw-bold text-success"><?= $passed ?></span>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card shadow-sm border-0 p-3 text-center">
          <span class="text-muted">Failed</span>
          <span class="h3 fw-bold text-danger"><?= $failed ?></span>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card shadow-sm border-0 p-3 text-center">
          <span class="text-muted">Pass rate</span>
          <span class="h3 fw-bold text-primary"><?= $passRate ?>%</span>
        </div>
      </div>
    </div>

    <div class="card shadow-sm p-4 border-0">
      <h4 class="card-title text-primary mb-4">Results by score</h4>
      <div class="table-responsive">
        <table class="table table-hover table-striped align-middle text-center">
          <thead class="table-dark">
            <tr><th>ID</th><th>Name</th><th>Score</th><th>Status</th></tr>
          </thead>
          <tbody>
            <?php foreach ($students as $student): ?>
              <tr>
                <td><?= $student['id'] ?></td>
                <td class="fw-bold"><?= htmlspecialchars($student['name']) ?></td>
                <td><?= $student['score'] ?></td>
                <td>
                  <span class="badge <?= $student['score'] >= 50 ? 'bg-success' : 'bg-danger' ?> px-3 py-2">
                    <?= $student['score'] >= 50 ? 'Pass' : 'Fail' ?>
                  </span>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>
