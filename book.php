<?php
require 'config.php';
need_login();
$title = 'Book Your Slot';
$selectedPkg = (int)($_GET['package'] ?? 0);
$packages = q('SELECT id, name FROM packages ORDER BY id')->get_result()->fetch_all(MYSQLI_ASSOC);
$bookings = q(
    'SELECT b.id, p.name AS package_name, b.vehicle_no, b.slots, b.arrival, b.leaving, b.amount, pay.method AS payment_method
     FROM bookings b
     JOIN packages p ON p.id = b.package_id
     LEFT JOIN payments pay ON pay.booking_id = b.id
     WHERE b.user_id = ?
     ORDER BY b.id DESC',
    (int)$_SESSION['id']
)->get_result()->fetch_all(MYSQLI_ASSOC);
include 'inc/header.php';
?>

<section class="form-page">
   <div class="panel">
      <h1>Book Your Slot</h1>
      <p class="form-subtitle">Reserve your automated parking bay in seconds.</p>
      <p class="rate-note">Rate: <strong>Rs. <?= RATE ?></strong> per slot per hour (rounded up to the nearest hour).</p>
      <form action="process.php" method="post" id="booking-form" class="form-grid" data-rate="<?= RATE ?>">
         <?php token(); ?>
         <input type="hidden" name="action" value="book">
         <?php
         field('Vehicle number', 'vehicle', 'text', 'required maxlength="20" placeholder="e.g. WP CAB-1234"');
         field('Slots (1–10)', 'slots', 'number', 'required min="1" max="10" value="1"');
         ?>
         <label class="full">Parking Package
            <select name="package_id" required>
               <?php foreach ($packages as $r): ?>
                  <option value="<?= (int)$r['id'] ?>" <?= $selectedPkg === (int)$r['id'] ? 'selected' : '' ?>><?= e($r['name']) ?></option>
               <?php endforeach; ?>
            </select>
         </label>
         <?php
         field('Arrival time', 'arrival', 'datetime-local', 'required');
         field('Leaving time', 'leaving', 'datetime-local', 'required');
         ?>
         <div class="full">
            <p class="estimate" id="booking-estimate"></p>
            <button class="btn" type="submit">Book Slot</button>
         </div>
      </form>

      <?php if ($bookings): ?>
         <h2 class="sub-heading">Your Bookings</h2>
         <div class="table-wrap">
            <table class="history-table">
               <thead>
                  <tr>
                     <th>#</th>
                     <th>Vehicle</th>
                     <th>Package</th>
                     <th>Slots</th>
                     <th>Amount</th>
                     <th>Status</th>
                  </tr>
               </thead>
               <tbody>
                  <?php foreach ($bookings as $b): ?>
                     <tr>
                        <td>#<?= (int)$b['id'] ?></td>
                        <td><?= e($b['vehicle_no']) ?></td>
                        <td><?= e($b['package_name']) ?></td>
                        <td><?= (int)$b['slots'] ?></td>
                        <td>Rs. <?= number_format((float)$b['amount'], 2) ?></td>
                        <td>
                           <?php if ($b['payment_method']): ?>
                              <span class="badge paid">Paid (<?= e($b['payment_method']) ?>)</span>
                           <?php else: ?>
                              <a class="badge unpaid" href="payment1.php">Unpaid — Pay now</a>
                           <?php endif; ?>
                        </td>
                     </tr>
                  <?php endforeach; ?>
               </tbody>
            </table>
         </div>
      <?php endif; ?>
   </div>
</section>

<?php include 'inc/footer.php'; ?>
