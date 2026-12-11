<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
    go('home.php', 'Invalid request.', 'error');
}

$p = array_map(fn($v) => is_string($v) ? trim($v) : '', $_POST);
$v = fn(string $k): string => $p[$k] ?? '';
$action = $v('action');

$returnPage = match ($action) {
    'register' => 'register.php',
    'login'    => 'Login.php',
    'book'     => 'book.php',
    'pay'      => 'payment1.php',
    'contact'  => 'contactus.php',
    'feedback' => 'feedback.php',
    default    => 'home.php',
};

try {
    switch ($action) {
        case 'register':
            if ($v('fname') === '' || $v('lname') === '' || $v('uname') === '' || $v('email') === '') {
                go('register.php', 'Please fill in all required fields.', 'error');
            }
            if (!filter_var($v('email'), FILTER_VALIDATE_EMAIL)) {
                go('register.php', 'Please enter a valid email address.', 'error');
            }
            if (strlen($v('pswd')) < 8 || $v('pswd') !== $v('confirm')) {
                go('register.php', 'Passwords must match and have at least 8 characters.', 'error');
            }
            $birthDate = $v('birthDate');
            if ($birthDate !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $birthDate)) {
                go('register.php', 'Please enter a valid birth date.', 'error');
            }
            $birthDateParam = $birthDate !== '' ? $birthDate : null;

            q(
                'INSERT INTO users(fname,lname,uname,gender,birth_date,mobile,email,address,password_hash) VALUES (?,?,?,?,?,?,?,?,?)',
                $v('fname'),
                $v('lname'),
                $v('uname'),
                $v('gender'),
                $birthDateParam,
                $v('mobile'),
                $v('email'),
                $v('address'),
                password_hash($v('pswd'), PASSWORD_DEFAULT)
            );
            go('Login.php', 'Account created. Please log in.', 'success');

        case 'login':
            if ($v('uname') === '' || $v('pswd') === '') {
                go('Login.php', 'Please enter your username/email and password.', 'error');
            }
            $u = q('SELECT id, password_hash FROM users WHERE uname=? OR email=?', $v('uname'), $v('uname'))
                ->get_result()
                ->fetch_assoc();
            if (!$u || !password_verify($v('pswd'), $u['password_hash'])) {
                go('Login.php', 'Incorrect username or password.', 'error');
            }
            session_regenerate_id(true);
            $_SESSION['id'] = (int)$u['id'];
            go('book.php', 'Logged in successfully.', 'success');

        case 'book':
            need_login();
            $vehicle = $v('vehicle');
            $packageId = (int)$v('package_id');
            $slots = (int)$v('slots');
            $arrTs = strtotime($v('arrival'));
            $leaTs = strtotime($v('leaving'));

            if ($vehicle === '' || $packageId < 1) {
                go('book.php', 'Please enter your vehicle number and choose a package.', 'error');
            }
            if ($arrTs === false || $leaTs === false || $leaTs <= $arrTs) {
                go('book.php', 'Leaving time must be after arrival time.', 'error');
            }
            $hours = (int)ceil(($leaTs - $arrTs) / 3600);
            if ($hours < 1 || $slots < 1 || $slots > 10) {
                go('book.php', 'Check the times and slot count (1–10 slots).', 'error');
            }

            $pkgExists = q('SELECT id FROM packages WHERE id=?', $packageId)->get_result()->fetch_assoc();
            if (!$pkgExists) {
                go('book.php', 'Selected parking package was not found.', 'error');
            }

            $amount = (float)($hours * $slots * RATE);
            q(
                'INSERT INTO bookings(user_id,package_id,vehicle_no,slots,arrival,leaving,amount) VALUES (?,?,?,?,?,?,?)',
                (int)$_SESSION['id'],
                $packageId,
                $vehicle,
                $slots,
                date('Y-m-d H:i:s', $arrTs),
                date('Y-m-d H:i:s', $leaTs),
                $amount
            );
            go('payment1.php', 'Booking saved. Please confirm your payment method.', 'success');

        case 'pay':
            need_login();
            $bookingId = (int)$v('booking_id');
            $method = $v('method');
            if ($bookingId < 1 || !in_array($method, ['Cash', 'Card at counter'], true)) {
                go('payment1.php', 'Please choose a valid booking and payment method.', 'error');
            }
            $s = q(
                'INSERT INTO payments(booking_id,method) SELECT id,? FROM bookings WHERE id=? AND user_id=?',
                $method,
                $bookingId,
                (int)$_SESSION['id']
            );
            go(
                'payment1.php',
                $s->affected_rows ? 'Payment choice recorded.' : 'Booking not found or already paid.',
                $s->affected_rows ? 'success' : 'error'
            );

        case 'contact':
            if ($v('name') === '' || !filter_var($v('email'), FILTER_VALIDATE_EMAIL) || $v('message') === '') {
                go('contactus.php', 'Please provide your name, a valid email, and a message.', 'error');
            }
            q('INSERT INTO contacts(name,email,message) VALUES (?,?,?)', $v('name'), $v('email'), $v('message'));
            go('contactus.php', 'Message sent. We will get back to you soon.', 'success');

        case 'feedback':
            need_login();
            $recommend = $v('recommend');
            if (!in_array($recommend, ['Yes', 'No', 'Maybe'], true)) {
                go('feedback.php', 'Please choose a recommendation option.', 'error');
            }
            q('INSERT INTO feedback(user_id,recommend,message) VALUES (?,?,?)', (int)$_SESSION['id'], $recommend, $v('message'));
            go('feedback.php', 'Thank you for your feedback.', 'success');
    }
} catch (mysqli_sql_exception $ex) {
    error_log($ex->getMessage());
    $msg = $ex->getCode() == 1062
        ? 'That username, email, or record already exists.'
        : 'Could not save. Please check your details.';
    go($returnPage, $msg, 'error');
}

go('home.php');
