<?php
require __DIR__ . '/../includes/bootstrap.php';
$u = current_user();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $u = require_login();
    if (post('action') === 'publish') {
        $seats = max(1, (int)post('seats'));
        if (post('from') === '' || post('to') === '' || post('date') === '') flash('Champs requis manquants.');
        else {
            insert('rides', ['user_id' => $u['id'], 'author' => $u['name'], 'from' => post('from'), 'to' => post('to'),
                'date' => post('date'), 'time' => post('time'), 'seats' => $seats,
                'price' => (float)post('price'), 'note' => post('note')]);
            flash('Trajet publie.');
        }
    } elseif (post('action') === 'join') {
        $ride = find_by('rides', 'id', (int)post('ride_id'));
        $dup = false;
        foreach (read_all('requests') as $q) if ($q['ride_id'] == ($ride['id'] ?? 0) && $q['user_id'] == $u['id']) $dup = true;
        if (!$ride || $ride['user_id'] == $u['id'] || $dup) flash('Demande impossible.');
        else {
            insert('requests', ['ride_id' => $ride['id'], 'user_id' => $u['id'], 'name' => $u['name'], 'status' => 'pending']);
            flash('Demande envoyee.');
        }
    }
    redirect('rides.php');
}
$rides = array_reverse(read_all('rides'));
page_header('Trajets partages');
?>
<h1>Trajets partages</h1>
<?php if ($u): ?>
<details><summary>Publier un trajet</summary>
<form method="post" class="stack"><?= csrf_field() ?><input type="hidden" name="action" value="publish">
  <label>Depart <input name="from" required></label>
  <label>Destination <input name="to" required></label>
  <label>Date <input type="date" name="date" required></label>
  <label>Heure <input type="time" name="time"></label>
  <label>Places <input type="number" name="seats" min="1" value="1"></label>
  <label>Prix par personne (TND) <input type="number" step="0.1" min="0" name="price" value="0"></label>
  <label>Note <input name="note"></label>
  <button>Publier</button>
</form></details>
<?php else: ?><p><a href="login.php">Connectez-vous</a> pour publier ou rejoindre un trajet.</p><?php endif; ?>
<?php foreach ($rides as $r): ?>
<article class="card">
  <strong><?= e($r['from']) ?> &rarr; <?= e($r['to']) ?></strong>
  <span><?= e($r['date']) ?> <?= e($r['time']) ?> - <?= e($r['seats']) ?> place(s) - <?= e($r['price']) ?> TND</span>
  <span>Par <?= e($r['author']) ?></span>
  <?php if ($r['note']) echo '<em>' . e($r['note']) . '</em>'; ?>
  <?php if ($u && $u['id'] != $r['user_id']): ?>
  <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="join">
    <input type="hidden" name="ride_id" value="<?= e($r['id']) ?>"><button>Demander a participer</button></form>
  <?php endif; ?>
</article>
<?php endforeach; if (!$rides) echo '<p>Aucun trajet publie.</p>'; page_footer();
