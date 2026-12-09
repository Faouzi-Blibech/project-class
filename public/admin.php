<?php
require __DIR__ . '/../includes/bootstrap.php';
$me = require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)post('id');
    switch (post('action')) {
        case 'delete_user':
            if ($id !== (int)$me['id']) delete_by_id('users', $id);
            break;
        case 'delete_ride': delete_by_id('rides', $id); break;
        case 'delete_transport': delete_by_id('transport', $id); break;
        case 'add_transport':
            if (post('from') !== '' && post('to') !== '' && post('mode') !== '') {
                insert('transport', ['from' => post('from'), 'to' => post('to'), 'mode' => post('mode'),
                    'price' => (float)post('price'), 'duration' => (int)post('duration')]);
            }
            break;
    }
    redirect('admin.php');
}
function del_form(string $action, $id): string {
    return '<form method="post">' . csrf_field() . '<input type="hidden" name="action" value="' . $action
        . '"><input type="hidden" name="id" value="' . e($id) . '"><button class="danger">Supprimer</button></form>';
}
page_header('Administration');
?>
<h1>Administration</h1>
<h2>Utilisateurs</h2>
<table><tr><th>Nom</th><th>Email</th><th>Role</th><th></th></tr>
<?php foreach (read_all('users') as $x): ?>
<tr><td><?= e($x['name']) ?></td><td><?= e($x['email']) ?></td><td><?= e($x['role']) ?></td>
<td><?= $x['id'] == $me['id'] ? '' : del_form('delete_user', $x['id']) ?></td></tr>
<?php endforeach; ?></table>
<h2>Annonces</h2>
<table><tr><th>Trajet</th><th>Auteur</th><th></th></tr>
<?php foreach (read_all('rides') as $r): ?>
<tr><td><?= e($r['from']) ?> &rarr; <?= e($r['to']) ?> (<?= e($r['date']) ?>)</td><td><?= e($r['author']) ?></td>
<td><?= del_form('delete_ride', $r['id']) ?></td></tr>
<?php endforeach; ?></table>
<h2>Transports</h2>
<table><tr><th>Mode</th><th>Trajet</th><th>Prix</th><th>Duree</th><th></th></tr>
<?php foreach (read_all('transport') as $t): ?>
<tr><td><?= e($t['mode']) ?></td><td><?= e($t['from']) ?> &rarr; <?= e($t['to']) ?></td>
<td><?= e($t['price']) ?></td><td><?= e($t['duration']) ?></td><td><?= del_form('delete_transport', $t['id']) ?></td></tr>
<?php endforeach; ?></table>
<form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="action" value="add_transport">
<input name="from" placeholder="Depart" required><input name="to" placeholder="Destination" required>
<input name="mode" placeholder="Mode" required><input name="price" type="number" step="0.1" placeholder="Prix">
<input name="duration" type="number" placeholder="Minutes"><button>Ajouter</button></form>
<?php page_footer();
