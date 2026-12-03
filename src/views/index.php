<?php ob_start() ?>

<h1>Accueil</h1>

<nav>
    <li><a href="ex1">Exercuce READ</a></li>
    <li><a href="ex2">Exercuce READ</a></li>
    <li><a href="ex3">Exercuce READ</a></li>
    <li><a href="ex4">Exercuce READ</a></li>
</nav>

<?php
render('default', true, [
	'title' => 'Acceuil',
	'css' => 'index',
	'content' => ob_get_clean(),
]);
?>