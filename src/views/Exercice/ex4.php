<h1>Ex 4</h1>
<a href="/">retour</a>

<?php render('default', true, [
    'title' => 'Ex',
	'css' => 'ex4',
	'content' => ob_get_clean(),
]); ?>