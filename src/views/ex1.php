<?php ob_start() ?>

<h1>Accueil</h1>

<?php render('table', true, [
	'columns' => [
		'id'          => 'ID',
		'name'        => 'Nom',
		'description' => 'Description',
	],
	'rows' => $categories,
]) ?>

<?php render('table', true, [
	'columns' => [
		'id'          => 'ID',
		'last_name'        => 'Nom',
		'first_name' => 'Prénom',
		'nationality' => 'Nationalité',
		'birth_year' => 'Naissance',
	],
	'rows' => $authors,
]) ?>

<?php render('table', true, [
	'columns' => [
		'id'          => 'ID',
		'last_name'        => 'Nom',
		'first_name' => 'Prénom',
		'email' => 'Email',
		'phone' => 'Numéro de téléphone',
		'registred_at' => 'Enregistré le',
		'statut' => 'Statut',
	],
	'rows' => $membres,
]) ?>

<?php render('table', true, [
	'columns' => [
		'id'          => 'ID',
		'title'        => 'Titre',
		'isbn' => 'ID Livre',
		'publication_year' => 'Date Pub°',
		'page_count' => 'Nb page',
		'price' => 'Prix',
		'statut' => 'Statut',
		'category_id' => 'Cat ID',
		'author_id' => 'Auth ID',
	],
	'rows' => $books,
]) ?>

<?php render('table', true, [
	'columns' => [
		'id'          => 'ID',
		'title'        => 'Titre',
		'isbn' => 'ID Livre',
		'publication_year' => 'Date Pub°',
		'page_count' => 'Nb page',
		'price' => 'Prix',
		'statut' => 'Statut',
		'category_id' => 'Cat ID',
		'author_id' => 'Auth ID',
	],
	'rows' => $booksAvailable,
]) ?>

<?php
render('default', true, [
	'title' => 'Acceuil',
	'css' => 'index',
	'content' => ob_get_clean(),
]);
?>