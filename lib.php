<?php
$config = require __DIR__ . '/config.php';
date_default_timezone_set($config['timezone']);

function db(): PDO
{
    global $config;
    static $pdo;
    return $pdo ??= new PDO($config['db']['dsn'], $config['db']['user'], $config['db']['pass'], [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
}

function h($s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

// Every slot the shop offers on $date ("Y-m-d"), ignoring bookings.
// Returns [] for bad dates, past dates, closed days, and dates too far ahead.
function open_slots(string $date): array
{
    global $config;
    $day = DateTime::createFromFormat('!Y-m-d', $date);
    if (!$day || $day->format('Y-m-d') !== $date) return [];

    $today = new DateTime('today');
    if ($day < $today || $day > (clone $today)->modify("+{$config['days_ahead']} days")) return [];

    $hours = $config['hours'][(int) $day->format('N')] ?? null;
    if (!$hours) return [];

    $step  = "+{$config['slot_minutes']} minutes";
    $close = new DateTime("$date {$hours[1]}");
    $now   = new DateTime();
    $slots = [];
    // A slot only counts if it ends by closing time and hasn't started yet.
    for ($t = new DateTime("$date {$hours[0]}"); (clone $t)->modify($step) <= $close; $t->modify($step)) {
        if ($t > $now) $slots[] = $t->format('H:i');
    }
    return $slots;
}

function free_slots(string $date): array
{
    $slots = open_slots($date);
    if (!$slots) return [];
    $st = db()->prepare("SELECT TIME_FORMAT(appt_time, '%H:%i') FROM bookings WHERE appt_date = ?");
    $st->execute([$date]);
    return array_values(array_diff($slots, $st->fetchAll(PDO::FETCH_COLUMN)));
}
