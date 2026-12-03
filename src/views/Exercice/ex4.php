<h1>Ex 4</h1>
<a href="/">retour</a>
<h2>Suppression</h2>
<?php if (!empty($error['global'])) { ?>
    <p style="background-color: red;"><?= htmlspecialchars($error['global']) ?></p>
<?php } ?>

<?php if ($category) { ?>
    <p>Vous êtes sur le point de supprimer « <?= htmlspecialchars($category['name']) ?> ».</p>
    <form action="" method="post">
        <input type="submit" name="delete" value="Oui, supprimer">
        <a href="/ex1">Annuler</a>
    </form>
<?php } ?>

<?php render('default', true, [
    'title' => 'Ex',
	'css' => 'ex4',
	'content' => ob_get_clean(),
]); ?>