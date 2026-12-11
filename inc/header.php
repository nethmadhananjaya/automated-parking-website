<?php
$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
$msgType = $_SESSION['msg_type'] ?? 'info';
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title><?= e($title ?? 'City Center Parking') ?> | City Center Parking</title>
   <link rel="stylesheet" href="https://unpkg.com/swiper@7.4.1/swiper-bundle.min.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
   <link rel="stylesheet" href="css/style2.css?v=<?= filemtime(__DIR__ . '/../css/style2.css') ?>">
</head>
<body>

<section class="header">
   <a href="home.php" class="logo">
      <img src="image/logo.png" alt="City Center Parking Logo" width="40" height="40">
      <span>City Center Parking</span>
   </a>
   <nav class="navbar">
      <a href="home.php" class="<?= $currentPage === 'home.php' ? 'active' : '' ?>">home</a>
      <a href="about.php" class="<?= $currentPage === 'about.php' ? 'active' : '' ?>">about</a>
      <a href="package.php" class="<?= $currentPage === 'package.php' ? 'active' : '' ?>">package</a>
      <a href="book.php" class="<?= $currentPage === 'book.php' ? 'active' : '' ?>">booking</a>
      <a href="payment1.php" class="<?= $currentPage === 'payment1.php' ? 'active' : '' ?>">payment</a>
      <a href="contactus.php" class="<?= $currentPage === 'contactus.php' ? 'active' : '' ?>">contact</a>
      <a href="feedback.php" class="<?= $currentPage === 'feedback.php' ? 'active' : '' ?>">feedback</a>
      <?php if (empty($_SESSION['id'])): ?>
         <a href="Login.php" class="<?= $currentPage === 'Login.php' || $currentPage === 'register.php' ? 'active' : '' ?>">login</a>
      <?php else: ?>
         <a href="Logout.php">logout</a>
      <?php endif; ?>
   </nav>
   <div id="menu-btn" class="fas fa-bars" aria-label="Toggle menu"></div>
</section>

<?php if (!empty($_SESSION['msg'])): ?>
   <p class="msg <?= e($msgType) ?>"><?= e($_SESSION['msg']) ?></p>
   <?php unset($_SESSION['msg'], $_SESSION['msg_type']); ?>
<?php endif; ?>
