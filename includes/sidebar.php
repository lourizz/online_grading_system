<?php
// File: sidebar.php
// Folder: grading-system/includes
// Description: Fixed maroon sidebar with role-based navigation and profile menu.
?>
<?php
// Expects $userName and $userRole to be set by including script
if (session_status() === PHP_SESSION_NONE) session_start();
$userName = $userName ?? ($_SESSION['user_name'] ?? 'Alex Rivera');
$userRole = $userRole ?? ($_SESSION['role'] ?? 'teacher');

$navItems = [
  'dashboard' => ['label'=>'Dashboard','icon'=>'📊','roles'=>['admin','teacher']],
  'students' => ['label'=>'Manage Students','icon'=>'👥','roles'=>['admin']],
  'subjects' => ['label'=>'Manage Subjects','icon'=>'📚','roles'=>['admin']],
  'enroll' => ['label'=>'Enroll Students','icon'=>'🧾','roles'=>['admin']],
  'teachers' => ['label'=>'Manage Teachers','icon'=>'👩‍🏫','roles'=>['admin']],
  'grades' => ['label'=>'Grades','icon'=>'📑','roles'=>['teacher','admin']],
  'reports' => ['label'=>'Reports','icon'=>'📈','roles'=>['admin','teacher']],
  'announcements' => ['label'=>'Announcements','icon'=>'📣','roles'=>['admin','teacher']],
];
$current = $_GET['section'] ?? 'dashboard';
?>
<aside class="sidebar" aria-label="Main Navigation">
  <div class="logo-area">
    <div class="logo-placeholder">
      <?php
      // show uploaded logo if exists
      foreach (['logo.png','logo.jpg','logo.jpeg'] as $fname) {
          $lp = UPLOADS_DIR . '/' . $fname;
          if (file_exists($lp)) {
              echo '<img src="'. e(UPLOADS_WEB . '/' . $fname) .'" alt="WMSU Logo" style="width:56px;height:56px;border-radius:8px;object-fit:cover" />';
              break;
          }
      }
      if (!isset($lp) || !file_exists($lp)) {
          echo 'Insert WMSU Logo Here';
      }
      ?>
    </div>
    <div class="brand">
      <div class="title">SchoolSys – WMSU Portal</div>
      <div class="subtitle">Admin / Teacher Dashboard</div>
    </div>
  </div>

  <nav class="nav" role="navigation">
    <?php foreach ($navItems as $key => $it): ?>
      <?php if (in_array($userRole, $it['roles'])): ?>
        <a class="nav-item <?php echo $current === $key ? 'active' : ''; ?>" href="/grading-system/index.php?section=<?php echo e($key); ?>">
          <span class="icon"><?php echo $it['icon']; ?></span>
          <span class="label"><?php echo e($it['label']); ?></span>
        </a>
      <?php endif; ?>
    <?php endforeach; ?>
  </nav>

  <div class="profile" id="profileBtn" tabindex="0" aria-haspopup="true">
    <?php
      // avatar: if user uploaded, else initials
      $avatar = null;
      foreach (['avatar.png','avatar.jpg','avatar.jpeg'] as $af) {
          if (file_exists(UPLOADS_DIR . '/' . $af)) { $avatar = UPLOADS_WEB . '/' . $af; break; }
      }
    ?>
    <img class="avatar" src="<?php echo e($avatar ?? '/grading-system/assets/images/default-avatar.png'); ?>" alt="avatar">
    <div class="profile-info">
      <div class="name"><?php echo e($userName); ?></div>
      <div class="role"><?php echo ucfirst(e($userRole)); ?></div>
    </div>
    <div class="chev">▾</div>

    <div class="profile-menu" role="menu">
      <a href="/grading-system/auth/settings.php">Settings</a>
      <a href="/grading-system/auth/logout.php">Logout</a>
    </div>
  </div>
</aside>