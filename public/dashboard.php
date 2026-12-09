<?php
require __DIR__ . '/../includes/bootstrap.php';
$u = require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $a = post('action');
    if ($a === 'profile' && post('name') !== '') {
        update_by_id('users', $u['id'], ['name' => post('name'), 'university' => post('university')]);
        flash('Profil mis a jour.');
    } elseif ($a === 'delete_ride') {
        $r = find_by('rides', 'id', (int)post('id'));
        if ($r && $r['user_id'] == $u['id']) {
            delete_by_id('rides', (int)$r['id']);
            mutate('requests', fn($rows) => array_values(array_filter($rows, fn($q) => $q['ride_id'] != $r['id'])));
        }
    } elseif ($a === 'accept' || $a === 'refuse') {
        $q = find_by('requests', 'id', (int)post('id'));
        $r = $q ? find_by('rides', 'id', $q['ride_id']) : null;
        if ($r && $r['user_id'] == $u['id']) {
            update_by_id('requests', (int)$q['id'], ['status' => $a === 'accept' ? 'accepted' : 'refused']);
        }
    }
    redirect('dashboard.php');
}
$u = current_user();
$myRides = array_filter(read_all('rides'), fn($r) => $r['user_id'] == $u['id']);
$rideIds = array_column($myRides, 'id');
$incoming = array_filter(read_all('requests'), fn($q) => in_array($q['ride_id'], $rideIds));
$mine = array_filter(read_all('requests'), fn($q) => $q['user_id'] == $u['id']);
page_header('Tableau de bord');
?>
<h1>Tableau de bord</h1>
<h2>Profil</h2>
<form method="post" class="stack"><?= csrf_field() ?><input type="hidden" name="action" value="profile">
  <label>Nom <input name="name" value="<?= e($u['name']) ?>" required></label>
  <label>Universite <input name="university" value="<?= e($u['university']) ?>"></label>
  <button>Enregistrer</button></form>
<h2>Mes annonces</h2>
<?php foreach ($myRides as $r): ?>
<article class="card"><?= e($r['from']) ?> &rarr; <?= e($r['to']) ?> (<?= e($r['date']) ?>)
<form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="delete_ride">
<input type="hidden" name="id" value="<?= e($r['id']) ?>"><button class="danger">Supprimer</button></form></article>
<?php endforeach; if (!$myRides) echo '<p>Aucune annonce.</p>'; ?>
<h2>Demandes recues</h2>
<?php foreach ($incoming as $q): ?>
<article class="card"><?= e($q['name']) ?> - trajet #<?= e($q['ride_id']) ?> - <?= e($q['status']) ?>
<?php if ($q['status'] === 'pending'): ?>
<form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= e($q['id']) ?>">
<button name="action" value="accept">Accepter</button><button name="action" value="refuse" class="danger">Refuser</button></form>
<?php endif; ?></article>
<?php endforeach; if (!$incoming) echo '<p>Aucune demande.</p>'; ?>
<h2>Mes demandes</h2>
<?php foreach ($mine as $q): ?><p>Trajet #<?= e($q['ride_id']) ?> : <?= e($q['status']) ?></p>
<?php endforeach; if (!$mine) echo '<p>Aucune demande envoyee.</p>'; page_footer();
