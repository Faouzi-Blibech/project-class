<?php
require __DIR__ . '/../includes/bootstrap.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $u = find_by('users', 'email', strtolower(post('email')));
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['uid'] = $u['id'];
        redirect($u['role'] === 'admin' ? 'admin.php' : 'dashboard.php');
    }
    $err = 'Email ou mot de passe incorrect.';
}
page_header('Connexion');
?>
<h1>Connexion</h1>
<?php if ($err) echo '<p class="error">' . e($err) . '</p>'; ?>
<form method="post" class="stack">
  <?= csrf_field() ?>
  <label>Email <input type="email" name="email" required></label>
  <label>Mot de passe <input type="password" name="password" required></label>
  <button>Se connecter</button>
</form>
<?php page_footer();
