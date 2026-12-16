<?php
session_start();
include 'auth_check.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: " . ($_SESSION['role'] == 'owner' ? 'owner.php' : 'student.php'));
    exit();
}

include 'config.php';

if (isset($_GET['delete_id'])) {
    $delete_id = (int) $_GET['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$delete_id]);
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['student_name']);
    $score = $_POST['student_score'];
    if (!empty($name) && is_numeric($score)) {
        $stmt = $pdo->prepare("INSERT INTO students (name, score) VALUES (?, ?)");
        $stmt->execute([$name, (int) $score]);
        header("Location: index.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>WE Student Portal - Admin Dashboard</title>
</head>
<body class="bg-light">
  <?php include 'nav.php'; ?>
  <div class="container">
    <h2 class="mb-4 text-secondary">Admin Dashboard</h2>
    <div class="row">
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm p-4 border-0">
          <h4 class="card-title text-success mb-4">Add New Student</h4>
          <form method="POST" action="index.php">
            <div class="mb-3">
              <label class="form-label fw-bold">Student Name</label>
              <input type="text" name="student_name" class="form-control" required>
            </div>
            <div class="mb-4">
              <label class="form-label fw-bold">Score</label>
              <input type="number" name="student_score" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success w-100">Save to Database</button>
          </form>
        </div>
      </div>

      <div class="col-md-8">
        <div class="card shadow-sm p-4 border-0">
          <h4 class="card-title text-primary mb-4">Full Student Records</h4>
          <div class="table-responsive">
            <table class="table table-hover table-striped align-middle text-center">
              <thead class="table-dark">
                <tr>
                  <th>ID</th><th>Name</th><th>Score</th><th>Status</th><th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $students = $pdo->query("SELECT * FROM students ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
                foreach ($students as $row):
                    $isPass = $row['score'] >= 50; ?>
                  <tr>
                    <td><?= $row['id'] ?></td>
                    <td class="fw-bold"><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= $row['score'] ?></td>
                    <td>
                      <span class="badge <?= $isPass ? 'bg-success' : 'bg-danger' ?> px-3 py-2">
                        <?= $isPass ? 'Pass' : 'Fail' ?>
                      </span>
                    </td>
                    <td>
                      <a href="index.php?delete_id=<?= $row['id'] ?>"
                         class="btn btn-sm btn-outline-danger"
                         onclick="return confirm('Are you sure you want to delete this student?');">
                        Delete
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
