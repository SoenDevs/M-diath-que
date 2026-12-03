<?php
$aut = new Models\Author();
$error = [];
$author = false;

if (!empty($_GET['id'])){
    try {
        $aut->setId($_GET['id']);
        $author = $aut->get();
        if (!$author) $error['global'] = 'Auteur introuvable.';
    } catch (\Exception $e) {
        $error['global'] = $e->getMessage();
    }
} else {
    $error['global'] = 'Aucun auteur choisie.';
}

if ($author && $_POST){
    $nb = $aut->countBook();
    if($nb >0 ){
        $error['global'] = "L'auteur a écrit un livre, vous ne pouvez pas le delete.";
    }else {
        try {
            $aut->delete();
            redirectTo('/read');
        } catch (\Exception){
            $error['global'] = "Soucis détécté.";
        }
    }
}


render('Exercice/authorDelete', false, [
    'error' => $error,
    'author' => $author,
]);