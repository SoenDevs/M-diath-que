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

<?php
render('default', true, [
	'title' => 'Acceuil',
	'css' => 'index',
	'content' => ob_get_clean(),
]);
?>