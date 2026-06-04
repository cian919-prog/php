<?php

require_once __DIR__ . '/../vendor/autoload.php';
use App\Domain\Repositories\UserRepository;
use App\Domain\Repositories\ProductRepository;

$pdo = new PDO('mysql:host=localhost;dbname=user_repo_opdracht', 'root', 'Cian8233!');
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$userRepository = new UserRepository($pdo);
$productRepository = new ProductRepository($pdo);




var_dump($productRepository->findAll());

