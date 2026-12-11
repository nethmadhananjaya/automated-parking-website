<?php require 'config.php'; $title = 'Register'; include 'inc/header.php'; ?>
<section class="form-page">
   <div class="panel">
      <h1>Create Account</h1>
      <p class="form-subtitle">Register once to reserve automated parking slots online.</p>
      <form action="process.php" method="post" class="form-grid">
         <?php token(); ?>
         <input type="hidden" name="action" value="register">
         <h2 class="form-section">Personal details</h2>
         <?php
         field('First name', 'fname', 'text', 'required maxlength="50" placeholder="First name"');
         field('Last name', 'lname', 'text', 'required maxlength="50" placeholder="Last name"');
         ?>
         <label>Gender
            <select name="gender">
               <option value="Male">Male</option>
               <option value="Female">Female</option>
               <option value="Other">Other</option>
            </select>
         </label>
         <?php
         field('Date of birth', 'birthDate', 'date', 'required');
         ?>
         <h2 class="form-section">Contact details</h2>
         <?php
         field('Mobile (10 digits)', 'mobile', 'tel', 'required pattern="[0-9]{10}" placeholder="0771234567"');
         field('Email', 'email', 'email', 'required maxlength="100" autocomplete="email" placeholder="you@example.com"');
         ?>
         <?php
         field('Address', 'address', 'text', 'required maxlength="255" placeholder="Street, City"');
         ?>
         <h2 class="form-section">Account login</h2>
         <?php
         field('Username', 'uname', 'text', 'required maxlength="50" autocomplete="username" placeholder="Choose a username"');
         ?>
                  <?php
         field('Password (min 8 characters)', 'pswd', 'password', 'required minlength="8" autocomplete="new-password" placeholder="At least 8 characters"');
         field('Confirm password', 'confirm', 'password', 'required minlength="8" autocomplete="new-password" placeholder="Re-enter password"');
         ?>
         <div class="full">
            <button class="btn" type="submit">Register</button>
         </div>
      </form>
      <p class="panel-link">Already registered? <a href="Login.php">Login here</a></p>
   </div>
</section>
<?php include 'inc/footer.php'; ?>
