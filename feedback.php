<?php require 'config.php'; need_login(); $title = 'Feedback'; include 'inc/header.php'; ?>
<section class="form-page">
   <div class="panel panel-sm">
      <h1>Feedback</h1>
      <p class="form-subtitle">Help us improve City Center Parking with your feedback.</p>
      <form action="process.php" method="post">
         <?php token(); ?>
         <input type="hidden" name="action" value="feedback">
         <label>Would you recommend us?
            <select name="recommend" required>
               <option value="Yes">Yes</option>
               <option value="No">No</option>
               <option value="Maybe">Maybe</option>
            </select>
         </label>
         <label>Suggestions
            <textarea name="message" rows="5" placeholder="Share your experience or suggestions..."></textarea>
         </label>
         <button class="btn" type="submit">Submit Feedback</button>
      </form>
   </div>
</section>
<?php include 'inc/footer.php'; ?>
