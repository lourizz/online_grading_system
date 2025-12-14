<?php
// File: header.php
// Folder: grading-system/includes
// Description: Page header, font and CSS includes, optional inline bg style.
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title><?php echo e($page_title ?? 'SchoolSys – WMSU Portal'); ?></title>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/grading-system/assets/css/style.css">
  <?php
  // Inline background style if uploaded image exists
  $bgFile = null;
  foreach (['bg.jpg','bg.jpeg','bg.png'] as $fname) {
      $path = UPLOADS_DIR . '/' . $fname;
      if (file_exists($path)) { $bgFile = UPLOADS_WEB . '/' . $fname; break; }
  }
  if ($bgFile):
  ?>
  <style>
    .main .bg-layer { background-image: url('<?php echo e($bgFile); ?>') !important; }
  </style>
  <?php endif; ?>
</head>
<body class="app">
