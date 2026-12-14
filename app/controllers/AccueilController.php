<?php

namespace app\controllers;

use flight\Engine;

class AccueilController {

	protected Engine $app;

	public function __construct($app) {
		$this->app = $app;
	}

	/** Page d'accueil : vérifie la connexion à la base et affiche le nombre de lignes par table */
	public function index() {
		$tables = [ 'moto', 'livreur', 'depot', 'zone', 'trajet', 'tournee', 'panne', 'parametre_salaire' ];
		$comptes = [];
		foreach ($tables as $table) {
			$comptes[$table] = (int) $this->app->db()->fetchField("SELECT COUNT(*) FROM $table");
		}
		$this->app->render('accueil', [ 'comptes' => $comptes ]);
	}
}
