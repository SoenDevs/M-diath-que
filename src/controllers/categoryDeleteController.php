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

if ($category && isset($_POST['delete'])) {
    $nb = $cat->countBooks();
    if ($nb > 0) {
        $error['global'] = "Impossible : $nb livre(s) utilisent cette catégorie.";
    } else {
        try {
            $cat->delete();
            redirectTo('/read');
        } catch (\Exception $e) {
            $error['global'] = 'Erreur lors de la suppression.';
        }
    }
}

render('Exercice/categoryDelete', false, [
    'error' => $error,
    'category' => $category,
]);