<?php
// File: index.php
// Folder: grading-system (project root)
// Description: Single entry point that renders sidebar and module content based on ?section=
session_start();
require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/auth/auth-functions.php';

// Require login to access this page
requireLogin();

// simple routing via section GET param
$section = $_GET['section'] ?? 'dashboard';

// protect allowed sections
$allowed = ['dashboard','students','subjects','enroll','teachers','grades','reports','announcements'];
$section = in_array($section, $allowed) ? $section : 'dashboard';

// basic user info (replace with real user load)
$userName = $_SESSION['user_name'] ?? 'Alex Rivera';
$userRole = $_SESSION['role'] ?? 'teacher';

// include layout parts
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

// main content wrapper
?>
<main class="main">
  <div class="bg-layer"></div>
  <div class="content">
    <header class="topbar">
      <div class="page-title"><?php echo ucfirst(e($section)); ?></div>
      <div class="breadcrumb">Home / <?php echo ucfirst(e($section)); ?></div>
    </header>

    <section class="panels">
      <?php
      // include section file from modules
      $moduleFile = __DIR__ . "/modules/{$section}/index.php";
      if (file_exists($moduleFile)) {
          include $moduleFile;
      } else {
          echo '<div class="panel"><h2>' . ucfirst(e($section)) . '</h2><p>Placeholder content.</p></div>';
      }
      ?>
    </section>
  </div>
</main>
<?php
require_once __DIR__ . '/includes/footer.php';
