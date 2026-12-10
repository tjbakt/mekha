<?php
// Список тем раздела, презентация или заглушка
$c = require __DIR__ . '/../config.php';
$topics = $c['topics'][$section];
$id = (int)($_GET['t'] ?? 0);
$topic = $topics[$id] ?? null;
$dir = __DIR__ . "/../$section/slides/$id";

if ($topic && is_file("$dir/titles.php")) {
    require __DIR__ . '/presentation.php';
    return;
}
$base = '../'; $links = [];
if ($topic) {                     // тема есть, слайдов нет: заглушка
    $heading = $topic; $back = 'index.php';
} else {
    $heading = $c['sections'][$section]; $back = '../index.php';
    foreach ($topics as $n => $t) $links[] = ["?t=$n", "$n. $t[0]", "$n. $t[1]"];
}
require __DIR__ . '/page.php';
