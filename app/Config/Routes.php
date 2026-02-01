<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index', ['filter' => 'roleRedirect']);

$routes->get('/register', 'Auth::register', ['filter' => 'noauth']);
$routes->post('/register', 'Auth::register', ['filter' => 'noauth']);

$routes->get('/login', 'Auth::login', ['filter' => 'noauth']);
$routes->post('/login', 'Auth::login', ['filter' => 'noauth']);

$routes->get('/logout', 'Auth::logout', ['filter' => 'auth']);


$routes->get('post/add', 'Post::add', ['filter' => 'userOnly']);
$routes->post('post/add', 'Post::add');

$routes->get('post/edit/(:any)', 'Post::edit/$1', ['filter' => 'userOnly']);
$routes->post('post/edit/(:any)', 'Post::edit/$1');

$routes->post('post/delete/(:any)', 'Post::delete/$1');

$routes->get('post/view/(:any)', 'Post::view/$1');

$routes->post('comment/add/(:any)', 'Comment::add/$1');

$routes->get('comment/edit/(:any)', 'Comment::edit/$1');
$routes->post('comment/edit/(:any)', 'Comment::edit/$1');

$routes->post('comment/delete/(:any)', 'Comment::delete/$1');

$routes->post('like/toggle/(:any)', 'LikeController::toggle/$1');
$routes->get('like/count/(:any)', 'LikeController::getLikeCount/$1');


$routes->get('user/details/(:any)', 'User::edit/$1', ['filter' => 'auth']);
$routes->post('user/details/(:any)', 'User::edit/$1');


$routes->get('admin/users', 'Admin::users', ['filter' => 'admin']);
$routes->post('admin/delete/(:any)', 'Admin::delete/$1');

$routes->get('user/posts/(:any)', 'User::posts/$1', ['filter' => 'userOnly']);
