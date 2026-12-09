<?php
require __DIR__ . '/../includes/bootstrap.php';
$from = mb_strtolower(trim($_GET['from'] ?? ''));
$to = mb_strtolower(trim($_GET['to'] ?? ''));
$opts = array_filter(read_all('transport'), fn($t) =>
    str_contains(mb_strtolower($t['from']), $from) && str_contains(mb_strtolower($t['to']), $to));
usort($opts, fn($a, $b) => $a['price'] <=> $b['price']);
$rides = array_filter(read_all('rides'), fn($r) =>
    str_contains(mb_strtolower($r['from']), $from) && str_contains(mb_strtolower($r['to']), $to));
page_header('Resultats');
?>
<h1>Resultats</h1>
<?php if (!$opts) echo '<p>Aucune solution de transport trouvee.</p>'; else { ?>
<table><tr><th>Mode</th><th>Trajet</th><th>Prix estime (TND)</th><th>Duree (min)</th></tr>
<?php foreach ($opts as $t): ?>
<tr><td><?= e($t['mode']) ?></td><td><?= e($t['from']) ?> &rarr; <?= e($t['to']) ?></td>
<td><?= e($t['price']) ?></td><td><?= e($t['duration']) ?></td></tr>
<?php endforeach; ?></table>
<?php } ?>
<h2>Trajets partages correspondants</h2>
<?php if (!$rides) echo '<p>Aucun trajet partage. <a href="rides.php">Publier un trajet</a></p>'; else { ?>
<ul><?php foreach ($rides as $r): ?>
<li><?= e($r['from']) ?> &rarr; <?= e($r['to']) ?>, <?= e($r['date']) ?> <?= e($r['time']) ?> (<?= e($r['author']) ?>)</li>
<?php endforeach; ?></ul>
<?php } page_footer();
