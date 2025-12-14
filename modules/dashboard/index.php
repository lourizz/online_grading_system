<?php
<?php
// File: index.php
// Folder: grading-system/modules/dashboard
// Description: Dashboard module - stats cards and feature summary (DB-backed).
require_once __DIR__ . '/../../config/db.php';

// Stats queries with graceful fallbacks
try {
  $studentsCount = $pdo->query("SELECT COUNT(*) FROM students WHERE status='active'")->fetchColumn();
} catch (Exception $e) { $studentsCount = '–'; }

try {
  $teachersCount = $pdo->query("SELECT COUNT(*) FROM teachers WHERE status='active'")->fetchColumn();
} catch (Exception $e) { $teachersCount = '–'; }

try {
  $subjectsCount = $pdo->query("SELECT COUNT(*) FROM subjects")->fetchColumn();
} catch (Exception $e) { $subjectsCount = '–'; }

try {
  $reportsCount = $pdo->prepare("SELECT COUNT(*) FROM reports WHERE MONTH(created_at)=MONTH(CURRENT_DATE())");
  $reportsCount->execute();
  $reportsCount = $reportsCount->fetchColumn();
} catch (Exception $e) { $reportsCount = '–'; }
?>
<div class="panel active" id="dashboard">
  <div class="stats-grid">
    <article class="stat-card">
      <div class="accent"></div>
      <div class="stat-body">
        <div class="number"><?php echo e(number_format((int)$studentsCount)); ?></div>
        <div class="label">Students Enrolled</div>
      </div>
    </article>

    <article class="stat-card">
      <div class="accent"></div>
      <div class="stat-body">
        <div class="number"><?php echo e(number_format((int)$teachersCount)); ?></div>
        <div class="label">Active Teachers</div>
      </div>
    </article>

    <article class="stat-card">
      <div class="accent"></div>
      <div class="stat-body">
        <div class="number"><?php echo e(number_format((int)$subjectsCount)); ?></div>
        <div class="label">Subjects Offered</div>
      </div>
    </article>

    <article class="stat-card">
      <div class="accent"></div>
      <div class="stat-body">
        <div class="number"><?php echo e(number_format((int)$reportsCount)); ?></div>
        <div class="label">Reports This Month</div>
      </div>
    </article>
  </div>

  <div class="feature-table">
    <h3>Feature Summary</h3>
    <table>
      <tbody>
        <tr><td>Manage Student Accounts</td><td>Add, update, or view student records.</td></tr>
        <tr><td>Manage Subjects</td><td>Create, edit, or remove subjects.</td></tr>
        <tr><td>Enroll Students</td><td>Assign students to courses and sections.</td></tr>
        <tr><td>Input Grades</td><td>Teachers record student marks.</td></tr>
        <tr><td>Generate Reports</td><td>Export student summaries or performance analytics.</td></tr>
        <tr><td>Announcements</td><td>Publish updates for students and teachers.</td></tr>
      </tbody>
    </table>

    <?php if ($_SESSION['role'] === 'admin'): ?>
      <hr>
      <h4>Branding / Uploads (Admin)</h4>
      <form action="/grading-system/api/upload.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
        <label>Background (JPG/PNG): <input type="file" name="bg" accept="image/*"></label>
        <label>Logo (PNG/JPG): <input type="file" name="logo" accept="image/*"></label>
        <button type="submit" name="action" value="upload">Upload</button>
      </form>
    <?php endif; ?>
  </div>
</div>