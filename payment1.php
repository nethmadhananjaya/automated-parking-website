<?php
require 'config.php';
need_login();
$title = 'Payment';
$unpaid = q(
    'SELECT b.id, b.vehicle_no, b.amount, p.name AS package_name
     FROM bookings b
     JOIN packages p ON p.id = b.package_id
     LEFT JOIN payments pay ON pay.booking_id = b.id
     WHERE b.user_id = ? AND pay.id IS NULL
     ORDER BY b.id DESC',
    (int)$_SESSION['id']
)->get_result()->fetch_all(MYSQLI_ASSOC);

$paid = q(
    'SELECT b.id, b.vehicle_no, b.amount, pay.method, pay.created_at
     FROM payments pay
     JOIN bookings b ON b.id = pay.booking_id
     WHERE b.user_id = ?
     ORDER BY pay.id DESC',
    (int)$_SESSION['id']
)->get_result()->fetch_all(MYSQLI_ASSOC);

include 'inc/header.php';
?>

<section class="form-page">
   <div class="panel">
      <h1>Payment</h1>
      <p class="form-subtitle">Choose a booking and confirm how you will pay at the facility.</p>

      <?php if ($unpaid): ?>
         <form action="process.php" method="post" class="form-grid">
            <?php token(); ?>
            <input type="hidden" name="action" value="pay">
            <label class="full">Unpaid booking
               <select name="booking_id" required>
                  <?php foreach ($unpaid as $r): ?>
                     <option value="<?= (int)$r['id'] ?>">
                        #<?= (int)$r['id'] ?> <?= e($r['vehicle_no']) ?> (<?= e($r['package_name']) ?>) — Rs. <?= number_format((float)$r['amount'], 2) ?>
                     </option>
                  <?php endforeach; ?>
               </select>
            </label>
            <label class="full">Payment method
               <select name="method" required>
                  <option value="Cash">Cash</option>
                  <option value="Card at counter">Card at counter</option>
               </select>
            </label>
            <div class="full">
               <button class="btn" type="submit">Confirm Payment</button>
            </div>
         </form>
      <?php else: ?>
         <div class="empty-state">
            <p>You currently have no unpaid bookings.</p>
            <a href="book.php" class="btn">Book a slot</a>
         </div>
      <?php endif; ?>

      <?php if ($paid): ?>
         <h2 class="sub-heading">Payment History</h2>
         <div class="table-wrap">
            <table class="history-table">
               <thead>
                  <tr>
                     <th>Booking</th>
                     <th>Vehicle</th>
                     <th>Method</th>
                     <th>Amount</th>
                     <th>Recorded</th>
                  </tr>
               </thead>
               <tbody>
                  <?php foreach ($paid as $p): ?>
                     <tr>
                        <td>#<?= (int)$p['id'] ?></td>
                        <td><?= e($p['vehicle_no']) ?></td>
                        <td><?= e($p['method']) ?></td>
                        <td>Rs. <?= number_format((float)$p['amount'], 2) ?></td>
                        <td><?= e($p['created_at']) ?></td>
                     </tr>
                  <?php endforeach; ?>
               </tbody>
            </table>
         </div>
      <?php endif; ?>
   </div>
</section>

<?php include 'inc/footer.php'; ?>
