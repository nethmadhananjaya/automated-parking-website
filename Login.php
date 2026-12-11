<?php require 'config.php'; $title = 'Login'; include 'inc/header.php'; ?>
<section class="form-page">
   <div class="panel panel-sm">
      <h1>Login</h1>
      <p class="form-subtitle">Sign in to book parking slots and manage your payments.</p>
      <form action="process.php" method="post">
         <?php token(); ?>
         <input type="hidden" name="action" value="login">
         <?php
         field('Username or email', 'uname', 'text', 'required autocomplete="username" placeholder="Enter your username or email"');
         field('Password', 'pswd', 'password', 'required autocomplete="current-password" placeholder="Enter your password"');
         ?>
         <button class="btn" type="submit">Login</button>
      </form>
      <p class="panel-link">New here? <a href="register.php">Create an account</a></p>
   </div>
</section>
<?php include 'inc/footer.php'; ?>
