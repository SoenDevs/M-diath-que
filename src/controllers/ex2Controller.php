<?php
$cat = new Models\Category();
$aut = new Models\Author();
$mem = new Models\Membres();
$boo = new Models\Book();
$error = [];

if (!empty($_POST)) {
    try {
        $cat->setName($_POST['name']);
    } catch(\Exception $e) {
        $error['name'] = $e->getMessage();
    }
    try {
        $cat->setDesc($_POST['desc']);
    } catch(\Exception $e) {
        $error['desc'] = $e->getMessage();
    }

    if(empty($error)){
        try {
            $cat->addCat();
            redirectTo('ex2');
        } catch(\Exception){
            $error['global'] = "Erreur survenue.";
        }
    }
}

render('Exercice/ex2', false, [
    'error' => $error,
]);