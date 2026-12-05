<?php
// GET  api.php?date=2026-12-07  -> {"slots": ["09:00", ...]}
// POST api.php (JSON body)      -> 201 booked | 409 slot taken | 422 bad input
require __DIR__ . '/lib.php';
header('Content-Type: application/json');

function reply(int $code, array $body): never
{
    http_response_code($code);
    echo json_encode($body);
    exit;
}

set_exception_handler(function (Throwable $e) {
    error_log((string) $e);
    reply(500, ['error' => 'Something went wrong on our side. Please message us instead.']);
});

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    reply(200, ['slots' => free_slots((string) ($_GET['date'] ?? ''))]);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    reply(405, ['error' => 'Method not allowed']);
}

$in = json_decode(file_get_contents('php://input'), true);
if (!is_array($in)) reply(400, ['error' => 'Invalid request.']);

// Honeypot: the "website" field is hidden from people, so only bots fill it in.
if (!empty($in['website'])) reply(201, ['ok' => true]);

$name    = trim((string) ($in['name'] ?? ''));
$phone   = preg_replace('/[\s-]/', '', (string) ($in['phone'] ?? ''));
$service = (string) ($in['service'] ?? '');
$date    = (string) ($in['date'] ?? '');
$time    = (string) ($in['time'] ?? '');

$errors = [];
if (mb_strlen($name) < 2 || mb_strlen($name) > 80)  $errors['name']    = 'Enter your name.';
if (!preg_match('/^(09|\+639)\d{9}$/', $phone))     $errors['phone']   = 'Use a PH mobile number, e.g. 0917 123 4567.';
if (!isset($config['services'][$service]))          $errors['service'] = 'Pick a service.';
if (!in_array($time, open_slots($date), true))      $errors['time']    = 'Pick an available date and time.';
if ($errors) reply(422, ['errors' => $errors]);

try {
    db()->prepare('INSERT INTO bookings (name, phone, service, appt_date, appt_time) VALUES (?, ?, ?, ?, ?)')
        ->execute([$name, $phone, $service, $date, $time]);
} catch (PDOException $e) {
    // 23000 = integrity constraint: the unique key says someone got this slot first.
    if ($e->getCode() === '23000') reply(409, ['error' => 'Someone just booked that time. Please pick another.']);
    throw $e;
}

reply(201, ['ok' => true]);
