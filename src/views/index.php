<?php ob_start() ?>

<h1>Accueil</h1>

<nav>
    <li><a href="ex1">Exercice READ</a></li>
    <li><a href="ex2">Exercice CREATE</a></li>
</nav>

<?php
render('default', true, [
	'title' => 'Acceuil',
	'css' => 'index',
	'content' => ob_get_clean(),
]);
?>