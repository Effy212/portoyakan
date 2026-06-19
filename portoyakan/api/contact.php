<?php
// Contact form endpoint. Accepts JSON or form-encoded POST, returns JSON.
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'method_not_allowed']);
    exit;
}

// Read body (JSON preferred, fall back to form-encoded).
$raw = file_get_contents('php://input');
$input = json_decode($raw, true);
if (!is_array($input)) {
    $input = $_POST;
}

function clean(string $v): string {
    return trim($v);
}

$name = clean((string)($input['name'] ?? ''));
$email = clean((string)($input['email'] ?? ''));
$subject = clean((string)($input['subject'] ?? ''));
$message = clean((string)($input['message'] ?? ''));

$errors = [];
if ($name === '' || mb_strlen($name) > 100) { $errors['name'] = 'invalid'; }
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 120) { $errors['email'] = 'invalid'; }
if ($subject === '' || mb_strlen($subject) > 150) { $errors['subject'] = 'invalid'; }
if ($message === '' || mb_strlen($message) > 2000) { $errors['message'] = 'invalid'; }

if ($errors) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'errors' => $errors]);
    exit;
}

// Persist to data/messages.json (best-effort).
$record = [
    'name' => $name,
    'email' => $email,
    'subject' => $subject,
    'message' => $message,
    'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
    'ua' => $_SERVER['HTTP_USER_AGENT'] ?? '',
    'time' => date('c'),
];

$dir = __DIR__ . '/../data';
$file = $dir . '/messages.json';
$all = [];
if (is_file($file)) {
    $decoded = json_decode((string)file_get_contents($file), true);
    if (is_array($decoded)) { $all = $decoded; }
}
$all[] = $record;

$saved = false;
if (is_dir($dir) || @mkdir($dir, 0775, true)) {
    $saved = (bool)file_put_contents($file, json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
}

// Attempt email (non-fatal if it fails).
$to = 'afynimationdary@gmail.com';
$mailSubject = '[Portfolio] ' . $subject;
$mailBody = "Name: $name\nEmail: $email\nSubject: $subject\n\n$message\n";
$headers = "From: Portfolio <no-reply@" . ($_SERVER['HTTP_HOST'] ?? 'localhost') . ">\r\n";
$headers .= "Reply-To: $name <$email>\r\n";
$headers .= "Content-Type: text/plain; charset=utf-8\r\n";
if ($saved) {
    @mail($to, $mailSubject, $mailBody, $headers); // best-effort; ignore failure
}

if (!$saved) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'persist_failed']);
    exit;
}

echo json_encode(['ok' => true]);
