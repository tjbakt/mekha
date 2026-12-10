<?php
// Страница меню. $heading = [ru, uz], $links = [[url, ru, uz]], $base, $back
$e = fn(string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
$tx = fn(array $t): string => 'data-ru="' . $e($t[0]) . '" data-uz="' . $e($t[1]) . '">' . $e($t[0]);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $e($heading[0]) ?></title>
<link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
<script src="<?= $base ?>assets/js/i18n.js"></script>
</head>
<body class="menu">
<main>
  <div id="lang"><button data-lang="ru">RU</button><button data-lang="uz">UZ</button></div>
  <h1 <?= $tx($heading) ?></h1>
<?php foreach ($links as [$url, $ru, $uz]): ?>
  <a class="btn" href="<?= $e($url) ?>" <?= $tx([$ru, $uz]) ?></a>
<?php endforeach; ?>
<?php if (!$links): ?>
  <p <?= $tx(['Материалы в разработке', 'Materiallar tayyorlanmoqda']) ?></p>
<?php endif; ?>
<?php if ($back): ?>
  <p><a href="<?= $e($back) ?>" <?= $tx(['Назад', 'Orqaga']) ?></a></p>
<?php endif; ?>
</main>
<script>
document.getElementById('lang').onclick = e => { if (e.target.dataset.lang) I18N.set(e.target.dataset.lang); };
I18N.apply();
</script>
</body>
</html>
