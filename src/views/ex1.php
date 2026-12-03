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

<?php
render('default', true, [
	'title' => 'Acceuil',
	'css' => 'index',
	'content' => ob_get_clean(),
]);
?>