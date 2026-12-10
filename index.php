<?php
$c = require __DIR__ . '/config.php';
$heading = $c['subject']; $base = ''; $back = ''; $links = [];
foreach ($c['sections'] as $k => $t) $links[] = ["$k/index.php", $t[0], $t[1]];
require __DIR__ . '/includes/page.php';
