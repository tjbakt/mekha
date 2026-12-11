<?php
// Показ презентации. Переменные $section, $id, $topic, $dir задаёт section.php
$titles = require "$dir/titles.php";
$e = fn(string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $e($topic[0]) ?></title>
<link rel="stylesheet" href="../assets/css/style.css">
<script src="../assets/js/i18n.js"></script>
</head>
<body>

<div id="viewport">
  <div id="stage">
<?php foreach ($titles as $i => $t): $n = $i + 1; ?>
    <section class="slide" id="s<?= $n ?>" data-n="<?= $n ?>" data-title-ru="<?= $e($t[0]) ?>" data-title-uz="<?= $e($t[1]) ?>">
<?php
        if (is_file("$dir/slide" . sprintf('%02d', $n) . '.html')) {
            include "$dir/slide" . sprintf('%02d', $n) . '.html';
        } else {
            printf(
                '<div class="placeholder"><span class="tag"><span data-t="slide">Слайд</span> %d</span>'
              . '<h2 data-ru="%s" data-uz="%s">%s</h2>'
              . '<p><span data-t="ph_dev">Слайд в разработке: создайте файл</span> <code>%s/slides/%d/slide%02d.html</code></p></div>',
                $n, $e($t[0]), $e($t[1]), $e($t[0]), $section, $id, $n
            );
        }
?>
    </section>
<?php endforeach; ?>
  </div>
</div>

<nav id="controls" data-t-attr="aria-label:nav">
  <a href="index.php" data-ru="К темам" data-uz="Mavzularga">К темам</a>
  <button id="btnMenu" data-t-attr="title:menu" title="Оглавление (M)">☰</button>
  <button id="btnPrev" data-t-attr="title:prev" title="Назад (←)">←</button>
  <span id="counter">1 / <?= count($titles) ?></span>
  <button id="btnNext" data-t-attr="title:next" title="Вперёд (→)">→</button>
  <div id="progress"><i></i></div>
  <div id="lang" role="group" data-t-attr="aria-label:lang_h;title:lang_h" title="Язык / Til (L)">
    <button data-lang="ru" aria-pressed="true">RU</button><button data-lang="uz" aria-pressed="false">UZ</button>
  </div>
  <button id="btnFull" data-t-attr="title:full" title="Во весь экран (F)">⛶</button>
</nav>

<aside id="menu" hidden>
  <h3 data-t="menu_h">Оглавление</h3>
  <ol>
<?php foreach ($titles as $i => $t): ?>
    <li><a href="#<?= $i + 1 ?>" data-go="<?= $i + 1 ?>" data-ru="<?= $e($t[0]) ?>" data-uz="<?= $e($t[1]) ?>"><?= $e($t[0]) ?></a></li>
<?php endforeach; ?>
  </ol>
</aside>

<script src="../assets/js/app.js"></script>
</body>
</html>
