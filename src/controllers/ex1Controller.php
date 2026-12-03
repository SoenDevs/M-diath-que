<?php

use Models\Category;

$cat = new Models\Category();
$aut = new Models\Author();
$mem = new Models\Membres();
$boo = new Models\Book();

$OneBook = "";
if(!empty($_GET['id'])){
   $boo->setId([$_GET["id"]]);
   $OneBook = $boo->get();
}

render('ex1', false, [
    'categories' => $cat->getAll(),
	'authors' => $aut->getAll(),
	'membres' => $mem->getAll(),
	'books' => $boo->getAll(),
	'booksAvailable' => $boo->getAllAvailable(),
	'membresActif' => $mem->getAllActif(),
	'booksRecent' => $boo->getRecentBook(),
	'booksLowPrice' => $boo->getLowPrice(),
	'getOne' => $OneBook,
]);
