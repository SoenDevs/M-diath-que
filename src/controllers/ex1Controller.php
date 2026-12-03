<?php

$cat = new Models\Category();
$aut = new Models\Author();
$mem = new Models\Membres();
$boo = new Models\Book();
$error = [];

$OneBook = "";
if(!empty($_GET['id'])){

    try {
        $boo->setId($_GET["id"]);
        $OneBook = $boo->get();
    }catch(\Exception $e) {
        $error['ID'] = $e->getMessage();
    }
   
}

render('ex1', false, [
    'error' => $error,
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
