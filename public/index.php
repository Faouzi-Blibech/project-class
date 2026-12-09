<?php
require __DIR__ . '/../includes/bootstrap.php';
page_header('Accueil');
?>
<section class="hero">
  <h1>UniRide</h1>
  <p>A chacun sa destination, a tous une solution.</p>
  <form action="results.php" method="get" class="inline">
    <input name="from" placeholder="Depart" required>
    <input name="to" placeholder="Destination" required>
    <button>Rechercher</button>
  </form>
</section>
<p>Comparez les trajets, les prix estimes et les durees, ou trouvez d'autres etudiants qui vont dans la meme direction.</p>
<?php page_footer();
