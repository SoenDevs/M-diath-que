<?php ob_start() ?>

<h1>Accueil</h1>

<nav>
    <li><a href="ex1">Exercice READ</a></li>
    <li><a href="ex2">Exercice CREATE</a></li>
    <li><a href="ex3">Exercice UPDATE</a></li>
    <li><a href="ex4">Exercice DELETE</a></li>
</nav>

<?php
render('default', true, [
	'title' => 'Acceuil',
	'css' => 'index',
	'content' => ob_get_clean(),
]);
?>