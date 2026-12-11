<?php require 'config.php'; $title = 'Home'; include 'inc/header.php'; ?>

<!-- home section starts -->
<section class="home">
   <div class="swiper home-slider">
      <div class="swiper-wrapper">

         <div class="swiper-slide slide" style="background:url(image/parkingimg1.jpg) no-repeat">
            <div class="content">
               <span>20 Years of Excellence</span>
               <h3>Celebrating 20 Glorious Years</h3>
               <a href="package.php" class="btn">Show more</a>
            </div>
         </div>

         <div class="swiper-slide slide" style="background:url(image/parkingimg8.jpg) no-repeat">
            <div class="content">
               <span>Smart Automated Parking</span>
               <h3>Ultimate Parking Solutions &amp; Management Expertise</h3>
               <a href="package.php" class="btn">Show more</a>
            </div>
         </div>

         <div class="swiper-slide slide" style="background:url(image/parkingimg6.jpg) no-repeat">
            <div class="content">
               <span>Greener, Easier, Safer</span>
               <h3>Worldwide Experience Across Automated Parking Projects</h3>
               <a href="package.php" class="btn">Show more</a>
            </div>
         </div>

      </div>

      <div class="swiper-button-next"></div>
      <div class="swiper-button-prev"></div>
   </div>
</section>
<!-- home section ends -->

<!-- services section starts -->
<section class="services">
   <h1 class="heading-title">Our Features</h1>
   <div class="box-container">

      <div class="box">
         <img src="image/services1.png" alt="Advanced automated parking technologies">
         <h3>Advanced Technologies</h3>
      </div>

      <div class="box">
         <img src="image/services2.jpg" alt="Modern automated parking design advantages">
         <h3>Design Advantages</h3>
      </div>

      <div class="box">
         <img src="image/services4.jpg" alt="Green eco-friendly parking with solar and EV charging">
         <h3>Green Advantages</h3>
      </div>

      <div class="box">
         <img src="image/services3.jpg" alt="Automated parking operations control center">
         <h3>Operational Advantages</h3>
      </div>

   </div>
</section>
<!-- services section ends -->

<!-- home about section starts -->
<section class="home-about">
   <div class="image">
      <img src="image/aboutus.jpg" alt="City Center Parking engineering team inspecting facility">
   </div>

   <div class="content">
      <h3>about us</h3>
      <p>City Center Parking (P) Ltd was founded in 2002 as a spin-off from City Center Engineers. We bring together a diversified Design &amp; Development team of veteran specialists and creative engineers ready for modern urban mobility challenges. Our ISO 9001 certified production facility spans over a million square feet and is dedicated to safe, reliable automated parking.</p>
      <a href="about.php" class="btn">read more</a>
   </div>
</section>
<!-- home about section ends -->

<!-- home offer section starts -->
<section class="home-offer">
   <div class="content">
      <h3>up to 20% off</h3>
      <p><strong>Exclusive discounts for our daily parking members</strong></p>
      <a href="book.php" class="btn">book now</a>
   </div>
</section>
<!-- home offer section ends -->

<?php include 'inc/footer.php'; ?>
