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
    try {
        $aut->setLastName($_POST['last_name_aut']);
    } catch(\Exception $e){
        $error['last_name_aut'] = $e->getMessage();
    }
    try {
        $aut->setFirstName($_POST['first_name_aut']);
    } catch(\Exception $e){
        $error['first_name_aut'] = $e->getMessage();
    }
    try {
        $aut->setNationality($_POST['nationality_aut']);
    } catch(\Exception $e){
        $error['nationality_aut'] = $e->getMessage();
    }
    try {
        $aut->setBirth($_POST['birth_year_aut']);
    } catch(\Exception $e){
        $error['birth_year_aut'] = $e->getMessage();
    }

    if (empty($error)){
        try {
            $aut->update();
        } catch (\Exception){
            $error['global'] = "Soucis détécté.";
        }
    }
}


render('Exercice/authorEdit', false, [
    'error' => $error,
    'author' => $author,
]);