<?php

use app\controllers\AccueilController;
use app\controllers\TourneeController;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

/** 
 * @var Router $router 
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function(Router $router) use ($app) {

	// Page d'accueil
	$router->get('/', [ AccueilController::class, 'index' ]);

	// Saisie des tournées
	$router->get('/tournees/nouvelle', [ TourneeController::class, 'formulaire' ]);
	$router->post('/tournees', [ TourneeController::class, 'enregistrer' ]);

}, [ SecurityHeadersMiddleware::class ]);