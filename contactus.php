<?php require 'config.php'; $title = 'Contact Us'; include 'inc/header.php'; ?>
<section class="form-page">
   <div class="panel">
      <h1>Contact Us</h1>
      <p class="form-subtitle">Have a question about parking packages or rates? Send us a message.</p>
      <form action="process.php" method="post" class="form-grid">
         <?php token(); ?>
         <input type="hidden" name="action" value="contact">
         <?php
         field('Name', 'name', 'text', 'required maxlength="100" placeholder="Your full name"');
         field('Email', 'email', 'email', 'required maxlength="100" placeholder="you@example.com"');
         ?>
         <label class="full">Message
            <textarea name="message" rows="5" required placeholder="Write your message here..."></textarea>
         </label>
         <div class="full">
            <button class="btn" type="submit">Send Message</button>
         </div>
      </form>
   </div>
</section>
<?php include 'inc/footer.php'; ?>
