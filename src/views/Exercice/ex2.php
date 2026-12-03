<?php ob_start() ?>

<h1>Ex 2</h1>
<a href="/">retour</a>

<?php if(!empty($error['global'])){ ?>
    <p style="background-color: red;"><?= $error['global'] ?></p>
<?php } ?>

<h2>Ajout Catégorie</h2>
<form action="" method="post">
    <?php if(!empty($error['name_cat'])){ ?>
        <p style="background-color: red;"><?= $error['name_cat'] ?></p>
    <?php } ?>
    <label for="name_cat">Nom</label>
    <input type="text" name="name_cat" value="<?=$_POST['name_cat'] ?? '' ?>">
        <?php if(!empty($error['desc_cat'])){ ?>
            <p style="background-color: red;"><?= $error['desc_cat'] ?></p>
        <?php } ?>
    <label for="desc_cat">Description</label>
    <textarea name="desc_cat" id="desc_cat"><?=$_POST['desc_cat'] ?? '' ?></textarea>
    <input type="submit" value="Validé !" name="cat">
</form>

<h2>Ajout autheur</h2>
<form action="" method="post">
    <?php if(!empty($error['last_name_aut'])){ ?>
        <p style="background-color: red;"><?= $error['last_name_aut'] ?></p>
    <?php } ?>
    <label for="last_name_aut">Nom</label>
    <input type="text" name="last_name_aut" value="<?=$_POST['last_name_aut'] ?? '' ?>">
    <?php if(!empty($error['first_name_aut'])){ ?>
        <p style="background-color: red;"><?= $error['first_name_aut'] ?></p>
    <?php } ?>
    <label for="first_name_aut">Prénom</label>
    <input type="text" name="first_name_aut" value="<?=$_POST['first_name_aut'] ?? '' ?>">
    <?php if(!empty($error['nationality_aut'])){ ?>
        <p style="background-color: red;"><?= $error['nationality_aut'] ?></p>
    <?php } ?>
    <label for="nationality_aut">Pays</label>
    <input type="text" name="nationality_aut" value="<?=$_POST['nationality_aut'] ?? '' ?>">
    <?php if(!empty($error['birth_year_aut'])){ ?>
        <p style="background-color: red;"><?= $error['birth_year_aut'] ?></p>
    <?php } ?>
    <label for="birth_year_aut">Aniv</label>
    <input type="text" name="birth_year_aut" value="<?=$_POST['birth_year_aut'] ?? '' ?>">
    <input type="submit" name="auth">
</form>

<?php render('default', true, [
    'title' => 'Acceuil',
	'css' => 'ex2',
	'content' => ob_get_clean(),
]); ?>