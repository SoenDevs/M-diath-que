<?php 
$cat = new Models\Category();
$aut = new Models\Author();
$mem = new Models\Membres();
$boo = new Models\Book();
$error = [];



render('Exercice/ex4', false, [
    'error' => $error,
]);