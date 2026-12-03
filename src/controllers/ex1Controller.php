<?php

use Models\Category;

$cat = new Models\Category();
$aut = new Models\Author();

$categories = $cat->getAll();
$authors = $aut->getAll();

render('ex1', false, [
	'categories' => $categories,
	'authors' => $authors,
]);
