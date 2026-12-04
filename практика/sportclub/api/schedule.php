<?php
require __DIR__ . '/../config/db.php';

$section = $_GET['section'] ?? 'all';
$day     = $_GET['day'] ?? 'all';

$xml = simplexml_load_file(__DIR__ . '/../xml/schedule.xml');
$result = [];

foreach ($xml->lesson as $lesson) {
    $s = (string)$lesson->section;
    $d = (string)$lesson->day;

    if ($section !== 'all' && $s !== $section) continue;
    if ($day !== 'all' && $d !== $day) continue;

    $result[] = [
        'section' => $s,
        'day'     => $d,
        'time'    => (string)$lesson->time,
        'coach'   => (string)$lesson->coach,
        'place'   => (string)$lesson->place,
    ];
}

jsonResponse($result);
