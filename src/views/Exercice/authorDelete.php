<h1>Ex 4</h1>
<a href="/">retour</a>
<h2>Suppression</h2>
<?php if (!empty($error['global'])) { ?>
    <p style="background-color: red;"><?= $error['global'] ?></p>
<?php } ?>

<?php if ($author) { ?>
    <p>Vous êtes sur le point de supprimer « <?= $author['first_name']. ' '.$author['last_name'] ?> ».</p>
    <form action="" method="post">
        <input type="submit" name="delete" value="Oui, supprimer">
        <a href="/read">Annuler</a>
    </form>
<?php } ?>

<?php render('default', true, [
    'title' => 'Ex',
	'css' => '',
	'content' => ob_get_clean(),
]); ?>