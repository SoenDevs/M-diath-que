<?php

$cat = new Models\Category();
$aut = new Models\Author();
$mem = new Models\Membres();
$boo = new Models\Book();
$error = [];
$OneBook = [];
$oneMember = [];

if(!empty($_GET['id'])){
    try {
        $boo->setId($_GET["id"]);
        $OneBook = $boo->get();
    }catch(\Exception $e) {
        $error['idlivre'] = $e->getMessage();
    }
}

if (!empty($_GET['idmembre'])) {
    try {
        $mem->setId($_GET['idmembre']);
        $oneMember = $mem->getOne();
    } catch (\Exception $e) {
        $error['idmembre'] = $e->getMessage();
    }
}

render('Exercice/read', false, [
    'error' => $error,
    'categories' => $cat->getAll(),
	'authors' => $aut->getAll(),
	'membres' => $mem->getAll(),
	'books' => $boo->getAll(),
	'booksAvailable' => $boo->getAllAvailable(),
	'membresActif' => $mem->getAllActif(),
	'booksRecent' => $boo->getRecentBook(),
	'booksLowPrice' => $boo->getLowPrice(),
	'oneBook' => $OneBook,
	'oneMember' => $oneMember,
]);