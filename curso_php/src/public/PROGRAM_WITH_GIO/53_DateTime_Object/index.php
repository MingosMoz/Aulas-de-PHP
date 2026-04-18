<?php

// use DateTime;
// use DateTimeZone;

// require_once __DIR__ . '/index.php'

$dateTime = new DateTime('05/12/2021 3:30PM');

echo $dateTime->getTimezone()->getName() . ' - ' . $dateTime->format('m/d/Y g:i A') . PHP_EOL;
// var_dump($dateTime);

$dateTime->setTimezone( new DateTimeZone('Europe/Amsterdam'));
$dateTime->setDate(2021, 4, 21)->setTime(2, 15);

echo $dateTime->getTimezone()->getName() . ' - ' . $dateTime->format('m/d/Y g:i A') . PHP_EOL;

// var_dump($dateTime);