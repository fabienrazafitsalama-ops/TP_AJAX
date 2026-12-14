<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="utf-8">
	<title>Coopérative de livraison</title>
</head>
<body>
	<h1>Coopérative de livraison à moto</h1>
	<h2>Connexion à la base MariaDB</h2>
	<table border="1" cellpadding="6">
		<tr><th>Table</th><th>Nombre de lignes</th></tr>
		<?php foreach ($comptes as $table => $nb) { ?>
		<tr><td><?= htmlspecialchars($table) ?></td><td><?= $nb ?></td></tr>
		<?php } ?>
	</table>
</body>
</html>
