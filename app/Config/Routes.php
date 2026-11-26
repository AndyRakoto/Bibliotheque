<?php

use CodeIgniter\Router\RouteCollection;
use App\Controllers\BookController;
use App\Controllers\Home;
use App\Controllers\EmployeController;
use App\Controllers\MembreController;
use App\Controllers\EmpruntController;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

//traitement CRUD Employes
$routes->get('Employes', 'EmployeController::index');
$routes->get('Employes/modifier/(:num)', 'EmployeController::modification/$1');
$routes->post('Employes/Modification/(:num)', 'EmployeController::TraiterModification/$1');
$routes->get('Employes/supprimer/(:num)', 'EmployeController::suppression/$1');
$routes->post('Employes/creer', 'EmployeController::TraiterInsertion');
$routes->get('Employes/creation', 'EmployeController::Inserer');


//traitement CRUD Membres
$routes->get('Membres', 'MembreController::index');
$routes->get('Membres/Ajouter','MembreController::ajouter');
$routes->post('Membres/insertion','MembreController::insertion');
$routes->get('Membres/modifier/(:num)','MembreController::modifier/$1');
$routes->post('Membres/modification/(:num)','MembreController::TraiterModification/$1');
$routes->get('Membres/supprimer/(:num)', 'MembreController::supprimer/$1');

//traitement CRUD Livres
$routes->get('livres', 'BookController::index');
$routes->get('livres/creer', 'BookController::Inserer');
$routes->post('livres/insertion', 'BookController::TraiterInsertion');
$routes->get('livres/modifier/(:num)', 'BookController::modifier/$1');
$routes->post('livres/Modification/(:num)', 'BookController::TraiterModification/$1');
$routes->get('livres/supprimer/(:num)', 'BookController::supprimer/$1');


//traitement CRUD Emprunts
$routes->get('Emprunts', 'EmpruntController::index');
$routes->get('Emprunts/Ajouter','EmpruntController::ajouter');
$routes->post('Emprunts/insertion','EmpruntController::insertion');
$routes->get('Emprunts/modifier/(:num)','EmpruntController::modifier/$1');
$routes->post('Emprunts/modification/(:num)','EmpruntController::TraiterModification/$1');
$routes->get('Emprunts/supprimer/(:num)', 'EmpruntController::supprimer/$1');

