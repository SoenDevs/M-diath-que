<?php 
$cat = new Models\Category();
$aut = new Models\Author();
$mem = new Models\Membres();
$boo = new Models\Book();
$error = [];
$category = false;

if (!empty($_GET['id'])) {
    try {
        $cat->setId((int) $_GET['id']);
        $category = $cat->get();
        if (!$category) $error['global'] = 'Catégorie introuvable.';
    } catch (\Exception $e) {
        $error['global'] = $e->getMessage();
    }
} else {
    $error['global'] = 'Aucune catégorie choisie.';
}

if ($category && !empty($_POST)){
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
            $cat->update();
            redirectTo('/categoryEdit?id='.$_GET['id']);
        } catch(\Exception){
            $error['global'] = "Erreur survenue.";
        }
    }
}

render('Exercice/categoryEdit', false, [
    'error' => $error,
    'category' => $category,
]);