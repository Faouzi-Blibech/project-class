<?php
require __DIR__ . '/../includes/bootstrap.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = post('name'); $email = strtolower(post('email')); $pw = $_POST['password'] ?? '';
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $err = 'Nom ou email invalide.';
    elseif (strlen($pw) < 6) $err = 'Mot de passe : 6 caracteres minimum.';
    elseif (find_by('users', 'email', $email)) $err = 'Cet email est deja utilise.';
    else {
        $u = insert('users', ['name' => $name, 'email' => $email,
            'password' => password_hash($pw, PASSWORD_DEFAULT), 'university' => post('university'), 'role' => 'student']);
        session_regenerate_id(true);
        $_SESSION['uid'] = $u['id'];
        redirect('dashboard.php');
    }
}
page_header('Inscription');
?>
<h1>Inscription</h1>
<?php if ($err) echo '<p class="error">' . e($err) . '</p>'; ?>
<form method="post" class="stack">
  <?= csrf_field() ?>
  <label>Nom <input name="name" required value="<?= e(post('name')) ?>"></label>
  <label>Email <input type="email" name="email" required value="<?= e(post('email')) ?>"></label>
  <label>Universite <input name="university" value="<?= e(post('university')) ?>"></label>
  <label>Mot de passe <input type="password" name="password" required></label>
  <button>Creer le compte</button>
</form>
<?php page_footer();
