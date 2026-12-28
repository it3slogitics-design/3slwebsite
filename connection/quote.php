<?php
header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', '0');

$TO   = 'info@3slogistics.me';
$CC   = 'bilal@3slogistics.me';
$FROM = 'no-reply@3slogistics.me';


$DB_HOST = 'localhost';
$DB_NAME = '';
$DB_USER = '';
$DB_PASS = '';

function respond($ok, $msg, $extra = [], $code = 200) {
    http_response_code($code);
    echo json_encode(array_merge(['success' => $ok, 'message' => $msg], $extra), JSON_UNESCAPED_UNICODE);
    exit;
}
function line($s, $max = 150) {
    $s = preg_replace('/[\r\n]+/', ' ', trim((string)$s));
    return mb_substr($s, 0, $max);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') respond(false, 'Method not allowed', [], 405);
if (!empty($_POST['website'])) respond(true, 'OK', ['reference' => '3SQ-00000']);

$name      = line($_POST['name']    ?? '');
$company   = line($_POST['company'] ?? '');
$email     = line($_POST['email']   ?? '');
$phone     = line($_POST['phone']   ?? '', 40);
$service   = line($_POST['service'] ?? '');
$citySel   = line($_POST['city']    ?? '', 100);
$cityOther = line($_POST['city_other'] ?? '', 100);
$notes     = mb_substr(trim((string)($_POST['notes'] ?? '')), 0, 3000);

if ($name === '')                               respond(false, 'Please enter your name.', [], 422);
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) respond(false, 'Please enter a valid email.', [], 422);
if ($citySel === '')                            respond(false, 'Please select your city.', [], 422);

if ($citySel === 'Other') {
    if ($cityOther === '') respond(false, 'Please type your city.', [], 422);
    $city = $cityOther;
} else {
    $city = $citySel;
}

$ref = '3SQ-' . str_pad((string)random_int(0, 99999), 5, '0', STR_PAD_LEFT);
$ip  = $_SERVER['REMOTE_ADDR'] ?? '';

$body  = "New quote request: $ref\n";
$body .= "Date:    " . date('Y-m-d H:i:s') . "\n";
$body .= "-----------------------------------\n";
$body .= "Name:    $name\n";
$body .= "Company: $company\n";
$body .= "Email:   $email\n";
$body .= "Phone:   $phone\n";
$body .= "City:    $city\n";
$body .= "Service: $service\n\n";
$body .= "Message:\n$notes\n\n";
$body .= "-----------------------------------\n";
$body .= "IP: $ip\n\n";

/* 1) File backup */
$saved = @file_put_contents(__DIR__ . '/quotes.log', $body . "=====\n\n", FILE_APPEND | LOCK_EX) !== false;

/* 2) Email (To + CC) */
/* 2) Email: alag alag bhejein (CC header ki jagah) */
$subject = '=?UTF-8?B?' . base64_encode("Quote request $ref - $name") . '?=';
$headers  = "From: 3S Logistics <$FROM>\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

$mailed = @mail($TO, $subject, $body, $headers, "-f$FROM");

// CC wali copy: alag mail, taake main mail kabhi block na ho
$ccMailed = @mail($CC, $subject, $body, $headers, "-f$FROM");
if (!$mailed) {
    error_log("mail() failed for TO: $TO");
}
if (!$ccMailed) {
    error_log("mail() failed for CC: $CC");
}

/* 3) Database */
$dbSaved = false;
try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER, $DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    $stmt = $pdo->prepare(
        "INSERT INTO website_requests
         (reference, name, company, email, phone, city, service, notes, ip_address, mail_sent)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->execute([$ref, $name, $company, $email, $phone, $city, $service, $notes, $ip, $mailed ? 1 : 0]);
    $dbSaved = true;
} catch (Throwable $e) {
    error_log('website_requests insert failed: ' . $e->getMessage());
}

if (!$mailed && !$saved && !$dbSaved) {
    respond(false, 'Could not send your request. Please try again or email us directly.', [], 500);
}

respond(true, 'Request received', [
    'reference' => $ref,
    'mailed'    => $mailed,
    'cc_mailed' => $ccMailed,
    'db'        => $dbSaved
]);