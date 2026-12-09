<?php
require __DIR__ . '/../includes/bootstrap.php';
page_header('Recherche');
?>
<h1>Recherche de transport</h1>
<form action="results.php" method="get" class="stack">
  <label>Depart <input name="from" required></label>
  <label>Destination <input name="to" required></label>
  <label>Date <input type="date" name="date"></label>
  <label>Heure <input type="time" name="time"></label>
  <button>Rechercher</button>
</form>
<?php page_footer();
