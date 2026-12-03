<?php
$cat = new Models\Category();
$aut = new Models\Author();
$mem = new Models\Membres();
$boo = new Models\Book();
$error = [];

if (!empty($_POST)) {
    if (isset($_POST['cat'])) {
        try {
            $cat->setName($_POST['name_cat']);
        } catch(\Exception $e) {
            $error['name_cat'] = $e->getMessage();
        }
        try {
            $cat->setDesc($_POST['desc_cat']);
        } catch(\Exception $e) {
            $error['desc_cat'] = $e->getMessage();
        }
    
        if(empty($error)){
            try {
                $cat->addCat();
                redirectTo('/create');
            } catch(\Exception){
                $error['global'] = "Erreur survenue.";
            }
        }
    }

    if (isset($_POST['auth'])){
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

        if(empty($error)){
            try {
                $aut->addAuthor();
                redirectTo('/create');
            } catch(\Exception){
                $error['global'] = "Erreur survenue.";
            }
        }
    }
}

render('Exercice/create', false, [
    'error' => $error,
]);