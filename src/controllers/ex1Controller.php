<?php

use Models\Category;

$cat = new Models\Category();
$aut = new Models\Author();
$mem = new Models\Membres();

render('ex1', false, [
    'categories' => $cat->getAll(),
	'authors' => $aut->getAll(),
	'membres' => $mem->getAll(),
]);
