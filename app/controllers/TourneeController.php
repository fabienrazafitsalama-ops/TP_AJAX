<?php

namespace app\controllers;

use app\models\Tournee;
use flight\Engine;

class TourneeController {

	protected Engine $app;

	public function __construct($app) {
		$this->app = $app;
	}

	// GET /tournees/nouvelle : affiche le formulaire vide
	public function formulaire() {
		$succes = isset($_GET['ok']);
		$this->afficher([], [], $succes);
	}

	// POST /tournees : contrôle les données puis enregistre la tournée
	public function enregistrer() {
		$donnees = $this->app->request()->data->getData();
		$modele = new Tournee($this->app->db());

		$erreurs = $modele->ajouter($donnees);

		if (count($erreurs) > 0) {
			// On réaffiche le formulaire avec les erreurs et les valeurs saisies
			$this->afficher($erreurs, $donnees, false);
			return;
		}

		// Redirection pour éviter le double envoi si la page est actualisée
		$this->app->redirect('/tournees/nouvelle?ok=1');
	}

	protected function afficher(array $erreurs, array $valeurs, bool $succes) {
		$modele = new Tournee($this->app->db());

		$this->app->render('tournee_form', [
			'livreurs' => $modele->livreurs(),
			'motos'    => $modele->motos(),
			'trajets'  => $modele->trajets(),
			'erreurs'  => $erreurs,
			'valeurs'  => $valeurs,
			'succes'   => $succes,
		]);
	}
}