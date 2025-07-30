<?php

use app\interfaces\UserRepositoryInterface;
use app\repositories\UserRepository;
use core\Application;
use core\Router;
use core\Container;

require_once '../vendor/autoload.php';
$routes = require '../routes/web.php';

$container = new Container();
$container->bind(UserRepositoryInterface::class, function() {
    return new UserRepository();
});

Application::resolve($container);

$router = new Router($container);
$router->create($routes);