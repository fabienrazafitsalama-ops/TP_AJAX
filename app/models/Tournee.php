<?php

namespace app\models;

use DateTime;
use PDO;

class Tournee {

	protected PDO $db;

	public function __construct(PDO $db) {
		$this->db = $db;
	}

	/* ------------------------------------------------------------
	 * Listes pour les menus déroulants du formulaire
	 * ---------------------------------------------------------- */

	public function livreurs(): array {
		$sql = 'SELECT id, nom, prenom FROM livreur ORDER BY nom, prenom';
		return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
	}

	public function motos(): array {
		$sql = 'SELECT id, immatriculation, marque FROM moto ORDER BY immatriculation';
		return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
	}

	// Un trajet = un couple (dépôt de départ, zone de livraison) avec sa distance
	public function trajets(): array {
		$sql = 'SELECT t.id, d.nom AS depot, z.nom AS zone, t.distance_km
		        FROM trajet t
		        JOIN depot d ON d.id = t.id_depot
		        JOIN zone z ON z.id = t.id_zone
		        ORDER BY d.nom, z.nom';
		return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
	}

	/* ------------------------------------------------------------
	 * Contrôles puis insertion
	 * Retourne la liste des erreurs : vide = tournée enregistrée.
	 * ---------------------------------------------------------- */

	public function ajouter(array $donnees): array {
		$erreurs = [];

		$idLivreur = (int) ($donnees['id_livreur'] ?? 0);
		$idMoto = (int) ($donnees['id_moto'] ?? 0);
		$idTrajet = (int) ($donnees['id_trajet'] ?? 0);
		$debut = $this->lireDate($donnees['date_debut'] ?? '');
		$fin = $this->lireDate($donnees['date_fin'] ?? '');
		$recette = $this->lireMontant($donnees['recette'] ?? '');
		$carburant = $this->lireMontant($donnees['carburant'] ?? '');

		// 1. Champs obligatoires
		if (!$this->existe('livreur', $idLivreur)) {
			$erreurs[] = 'Choisissez un livreur.';
		}
		if (!$this->existe('moto', $idMoto)) {
			$erreurs[] = 'Choisissez une moto.';
		}
		if (!$this->existe('trajet', $idTrajet)) {
			$erreurs[] = 'Choisissez un dépôt de départ et une zone de livraison.';
		}
		if ($debut === null) {
			$erreurs[] = 'La date et l\'heure de début sont invalides.';
		}
		if ($fin === null) {
			$erreurs[] = 'La date et l\'heure de fin sont invalides.';
		}
		if ($recette === null) {
			$erreurs[] = 'Le montant de la recette doit être un nombre positif ou nul.';
		}
		if ($carburant === null) {
			$erreurs[] = 'Le montant du carburant doit être un nombre positif ou nul.';
		}

		// 2. La fin doit être postérieure au début
		if ($debut !== null && $fin !== null && $fin <= $debut) {
			$erreurs[] = 'La date de fin doit être postérieure à la date de début.';
		}

		if (count($erreurs) > 0) {
			return $erreurs;
		}

		$debutSql = $debut->format('Y-m-d H:i:s');
		$finSql = $fin->format('Y-m-d H:i:s');
		$jourDebut = $debut->format('Y-m-d');
		$jourFin = $fin->format('Y-m-d');

		// 3. Le livreur ne peut pas avoir deux tournées en même temps :
		//    il ne change donc jamais de moto en cours de tournée.
		$sql = 'SELECT t.date_debut, t.date_fin, m.immatriculation
		        FROM tournee t
		        JOIN moto m ON m.id = t.id_moto
		        WHERE t.id_livreur = ? AND t.date_debut < ? AND t.date_fin > ?
		        LIMIT 1';
		$ligne = $this->uneLigne($sql, [ $idLivreur, $finSql, $debutSql ]);
		if ($ligne !== false) {
			$erreurs[] = 'Ce livreur a déjà une tournée du ' . $this->afficher($ligne['date_debut'])
				. ' au ' . $this->afficher($ligne['date_fin']) . ' (moto ' . $ligne['immatriculation']
				. ') qui chevauche celle-ci : il ne peut pas changer de moto en cours de tournée.';
		} else {
			// 3 bis. Un livreur garde la même moto pendant toute la journée :
			//        il ne change de moto que d'un jour à l'autre.
			$sql = 'SELECT m.immatriculation
			        FROM tournee t
			        JOIN moto m ON m.id = t.id_moto
			        WHERE t.id_livreur = ? AND t.id_moto <> ? AND DATE(t.date_debut) = ?
			        LIMIT 1';
			$ligne = $this->uneLigne($sql, [ $idLivreur, $idMoto, $jourDebut ]);
			if ($ligne !== false) {
				$erreurs[] = 'Ce livreur utilise déjà la moto ' . $ligne['immatriculation']
					. ' le ' . $this->afficher($debutSql, 'd/m/Y') . ' : il ne change de moto que d\'un jour à l\'autre.';
			}
		}

		// 4. La moto ne peut pas être utilisée par deux tournées en même temps
		$sql = 'SELECT t.date_debut, t.date_fin, l.nom, l.prenom
		        FROM tournee t
		        JOIN livreur l ON l.id = t.id_livreur
		        WHERE t.id_moto = ? AND t.date_debut < ? AND t.date_fin > ?
		        LIMIT 1';
		$ligne = $this->uneLigne($sql, [ $idMoto, $finSql, $debutSql ]);
		if ($ligne !== false) {
			$erreurs[] = 'Cette moto est déjà utilisée du ' . $this->afficher($ligne['date_debut'])
				. ' au ' . $this->afficher($ligne['date_fin']) . ' par ' . $ligne['prenom'] . ' ' . $ligne['nom'] . '.';
		} else {
			// 4 bis. Une moto n'a qu'un seul livreur par jour
			$sql = 'SELECT l.nom, l.prenom
			        FROM tournee t
			        JOIN livreur l ON l.id = t.id_livreur
			        WHERE t.id_moto = ? AND t.id_livreur <> ? AND DATE(t.date_debut) = ?
			        LIMIT 1';
			$ligne = $this->uneLigne($sql, [ $idMoto, $idLivreur, $jourDebut ]);
			if ($ligne !== false) {
				$erreurs[] = 'Cette moto est déjà conduite par ' . $ligne['prenom'] . ' ' . $ligne['nom']
					. ' le ' . $this->afficher($debutSql, 'd/m/Y') . '.';
			}
		}

		// 5. La moto ne doit pas être en panne pendant la tournée
		$sql = 'SELECT date_debut, date_fin
		        FROM panne
		        WHERE id_moto = ? AND date_debut <= ? AND date_fin >= ?
		        LIMIT 1';
		$ligne = $this->uneLigne($sql, [ $idMoto, $jourFin, $jourDebut ]);
		if ($ligne !== false) {
			$erreurs[] = 'Cette moto est en panne du ' . $this->afficher($ligne['date_debut'], 'd/m/Y')
				. ' au ' . $this->afficher($ligne['date_fin'], 'd/m/Y') . '.';
		}

		if (count($erreurs) > 0) {
			return $erreurs;
		}

		// 6. Tout est valide : insertion
		$sql = 'INSERT INTO tournee (id_livreur, id_moto, id_trajet, date_debut, date_fin, recette, carburant)
		        VALUES (?, ?, ?, ?, ?, ?, ?)';
		$requete = $this->db->prepare($sql);
		$requete->execute([ $idLivreur, $idMoto, $idTrajet, $debutSql, $finSql, $recette, $carburant ]);

		return [];
	}

	/* ------------------------------------------------------------
	 * Outils internes
	 * ---------------------------------------------------------- */

	// $table vient toujours d'un texte fixe du code, jamais du formulaire
	protected function existe(string $table, int $id): bool {
		if ($id <= 0) {
			return false;
		}
		$requete = $this->db->prepare('SELECT COUNT(*) FROM ' . $table . ' WHERE id = ?');
		$requete->execute([ $id ]);
		return (int) $requete->fetchColumn() > 0;
	}

	protected function uneLigne(string $sql, array $parametres) {
		$requete = $this->db->prepare($sql);
		$requete->execute($parametres);
		return $requete->fetch(PDO::FETCH_ASSOC);
	}

	// Accepte la valeur d'un champ datetime-local (AAAA-MM-JJTHH:MM)
	protected function lireDate($texte): ?DateTime {
		$texte = trim((string) $texte);
		$formats = [ 'Y-m-d\TH:i', 'Y-m-d\TH:i:s' ];
		foreach ($formats as $format) {
			$date = DateTime::createFromFormat($format, $texte);
			// Le second test refuse les dates qui "débordent" (ex : 31 février)
			if ($date !== false && $date->format($format) === $texte) {
				return $date;
			}
		}
		return null;
	}

	protected function lireMontant($texte): ?float {
		$texte = str_replace(',', '.', trim((string) $texte));
		if ($texte === '' || !is_numeric($texte) || (float) $texte < 0) {
			return null;
		}
		return round((float) $texte, 2);
	}

	protected function afficher(string $dateSql, string $format = 'd/m/Y H:i'): string {
		return date($format, strtotime($dateSql));
	}
}