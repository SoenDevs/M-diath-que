<?php ob_start() ?>

<h1>Ex 2</h1>
<a href="/">retour</a>

<?php if(!empty($error['global'])){ ?>
    <p style="background-color: red;"><?= $error['global'] ?></p>
<?php } ?>
<form action="" method="post">
    <?php if(!empty($error['name'])){ ?>
        <p style="background-color: red;"><?= $error['name'] ?></p>
    <?php } ?>
    <label for="name">Nom</label>
    <input type="text" name="name" value="<?=$_POST['name'] ?? '' ?>">
        <?php if(!empty($error['desc'])){ ?>
            <p style="background-color: red;"><?= $error['desc'] ?></p>
        <?php } ?>
    <label for="desc">Description</label>
    <textarea name="desc" id="desc"><?=$_POST['desc'] ?? '' ?></textarea>
    <input type="submit" value="Validé !">
</form>

<?php render('default', true, [
    'title' => 'Acceuil',
	'css' => 'ex2',
	'content' => ob_get_clean(),
]); ?>