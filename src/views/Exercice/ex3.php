<h1>Ex 3</h1>
<a href="/">retour</a>

<h2>Modif Catégorie</h2>
<?php if(!empty($error['global'])){ ?>
    <p style="background-color: red;"><?= $error['global'] ?></p>
<?php } ?>

<form action="" method="post">
    <?php if(!empty($error['name_cat'])){ ?>
        <p style="background-color: red;"><?= $error['name_cat'] ?></p>
    <?php } ?>
    <label for="name_cat">Nom</label>
    <input type="text" name="name_cat" value="<?=$_POST['name_cat'] ?? $category['name'] ?? '' ?>">
        <?php if(!empty($error['desc_cat'])){ ?>
            <p style="background-color: red;"><?= $error['desc_cat'] ?></p>
        <?php } ?>
    <label for="desc_cat">Description</label>
    <textarea name="desc_cat" id="desc_cat"><?=$_POST['desc_cat'] ?? $category['description'] ?? '' ?></textarea>
    <input type="submit" value="Validé !" name="cat">
</form>

<?php render('default', true, [
    'title' => 'Ex',
	'css' => 'ex3',
	'content' => ob_get_clean(),
]); ?>