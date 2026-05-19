<?php
return [
    'GET /' => 'HomeController@index',
    'GET /login' => 'AuthController@showLogin',
    'POST /login' => 'AuthController@login',
    'GET /register' => 'AuthController@showRegister',
    'POST /register' => 'AuthController@register',
    'GET /logout' => 'AuthController@logout',

    'GET /livres' => 'LivreController@index',
    'GET /livres/create' => 'LivreController@create',
    'POST /livres' => 'LivreController@store',
    'GET /livres/{id}' => 'LivreController@show',
    'GET /livres/{id}/edit' => 'LivreController@edit',
    'POST /livres/{id}/update' => 'LivreController@update',
    'POST /livres/{id}/delete' => 'LivreController@destroy',

    'POST /emprunter/{id}' => 'EmpruntController@store',
    'POST /retourner/{id}' => 'EmpruntController@returnBook',
    'GET /mes-emprunts' => 'EmpruntController@mine',

    'GET /admin' => 'AdminController@dashboard',
    'GET /api/livres' => 'LivreController@apiIndex',
    'GET /api/livres/{id}' => 'LivreController@apiShow',
];

