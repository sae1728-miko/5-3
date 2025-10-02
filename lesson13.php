<?php
date_default_timezone_set('Asia/Tokyo');

$now = new DateTime();

$plus3days = (clone $now)->modify('+3 days');

$minus12hours = (clone $now)->modify('-12 hours');

$start2020 = new DateTime('2020-01-01');

$interval = $start2020->diff($now);
$days = $interval->days;

echo $now->format('Y年m月d日 H時i分s秒') . PHP_EOL;
echo $plus3days->format('Y年m月d日 H時i分s秒') . PHP_EOL;
echo $minus12hours->format('Y年m月d日 H時i分s秒') . PHP_EOL;
echo $days . "日" . PHP_EOL;