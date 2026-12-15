<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Saisie d'une tournée</title>
    <style>
        body { font-family: sans-serif; max-width: 640px; margin: 30px auto; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        select, input { width: 100%; padding: 6px; box-sizing: border-box; }
        button { margin-top: 18px; padding: 8px 18px; }
        .erreurs { background: #fde8e8; border: 1px solid #d33; padding: 8px 14px; }
        .succes { background: #e6f6e6; border: 1px solid #3a3; padding: 8px 14px; }
    </style>
</head>
<body>
    <h1>Saisie d'une tournée</h1>

    <?php if ($succes) { ?>
    <p class="succes">La tournée a été enregistrée.</p>
    <?php } ?>

    <?php if (count($erreurs) > 0) { ?>
    <div class="erreurs">
        <ul>
            <?php foreach ($erreurs as $erreur) { ?>
            <li><?= htmlspecialchars($erreur) ?></li>
            <?php } ?>
        </ul>
    </div>
    <?php } ?>

    <form method="post" action="/tournees">

        <label for="id_livreur">Livreur</label>
        <select name="id_livreur" id="id_livreur" required>
            <option value="">-- Choisir --</option>
            <?php foreach ($livreurs as $l) { ?>
            <option value="<?= $l['id'] ?>" <?= (string) ($valeurs['id_livreur'] ?? '') === (string) $l['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($l['prenom'] . ' ' . $l['nom']) ?>
            </option>
            <?php } ?>
        </select>

        <label for="id_moto">Moto</label>
        <select name="id_moto" id="id_moto" required>
            <option value="">-- Choisir --</option>
            <?php foreach ($motos as $m) { ?>
            <option value="<?= $m['id'] ?>" <?= (string) ($valeurs['id_moto'] ?? '') === (string) $m['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($m['immatriculation'] . ' (' . $m['marque'] . ')') ?>
            </option>
            <?php } ?>
        </select>

        <label for="id_trajet">Dépôt de départ et zone de livraison</label>
        <select name="id_trajet" id="id_trajet" required>
            <option value="">-- Choisir --</option>
            <?php foreach ($trajets as $t) { ?>
            <option value="<?= $t['id'] ?>" <?= (string) ($valeurs['id_trajet'] ?? '') === (string) $t['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($t['depot'] . ' → ' . $t['zone'] . ' (' . $t['distance_km'] . ' km)') ?>
            </option>
            <?php } ?>
        </select>

        <label for="date_debut">Date et heure de début</label>
        <input type="datetime-local" name="date_debut" id="date_debut" required
               value="<?= htmlspecialchars($valeurs['date_debut'] ?? '') ?>">

        <label for="date_fin">Date et heure de fin</label>
        <input type="datetime-local" name="date_fin" id="date_fin" required
               value="<?= htmlspecialchars($valeurs['date_fin'] ?? '') ?>">

        <label for="recette">Montant de la recette (frais de livraison encaissés, en Ar)</label>
        <input type="number" name="recette" id="recette" min="0" step="0.01" required
               value="<?= htmlspecialchars($valeurs['recette'] ?? '') ?>">

        <label for="carburant">Montant du carburant (en Ar)</label>
        <input type="number" name="carburant" id="carburant" min="0" step="0.01" required
               value="<?= htmlspecialchars($valeurs['carburant'] ?? '') ?>">

        <button type="submit">Enregistrer la tournée</button>
    </form>
</body>
</html>