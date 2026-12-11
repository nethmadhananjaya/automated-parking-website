<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$conn = new mysqli('localhost', 'root', '', 'parking_db');
$conn->set_charset('utf8mb4');

const RATE = 200; // Rs. per slot per hour

$_SESSION['csrf'] ??= bin2hex(random_bytes(16));

function e($s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function go(string $url, string $msg = '', string $type = 'info'): void
{
    if ($msg !== '') {
        $_SESSION['msg'] = $msg;
        $_SESSION['msg_type'] = $type;
    }
    header("Location: $url");
    exit;
}

function need_login(): void
{
    if (empty($_SESSION['id'])) {
        go('Login.php', 'Please log in first.', 'error');
    }
}

function q(string $sql, ...$p)
{
    global $conn;
    $s = $conn->prepare($sql);
    if ($p) {
        $types = '';
        foreach ($p as $val) {
            if (is_int($val)) {
                $types .= 'i';
            } elseif (is_float($val)) {
                $types .= 'd';
            } else {
                $types .= 's';
            }
        }
        $s->bind_param($types, ...$p);
    }
    $s->execute();
    return $s;
}

function token(): void
{
    echo '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

function field(string $label, string $name, string $type = 'text', string $extra = 'required'): void
{
    echo '<label>' . e($label) . '<input type="' . e($type) . '" name="' . e($name) . '" ' . $extra . '></label>';
}
