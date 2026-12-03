<?php ob_start() ?>

<h1>Accueil</h1>

<nav>
    <li><a href="read">Exercice READ</a></li>
    <li><a href="create">Exercice CREATE</a></li>
    <li><a href="categoryEdit">Exercice UPDATE - Category</a></li>
    <li><a href="authorEdit">Exercice UPDATE - Author</a></li>
    <li><a href="categoryDelete">Exercice DELETE - Catégory</a></li>
    <li><a href="authorDelete">Exercice DELETE - Author</a></li>
</nav>

<?php
render('default', true, [
	'title' => 'Acceuil',
	'css' => 'index',
	'content' => ob_get_clean(),
]);
?>