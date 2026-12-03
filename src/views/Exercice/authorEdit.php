<h1>Ex 3</h1>
<a href="/">retour</a>

<h2>Modif Auteur</h2>
<?php if(!empty($error['global'])){ ?>
    <p style="background-color: red;"><?= $error['global'] ?></p>
<?php } ?>


<?php if($author) : ?>
<form action="" method="post">
    <?php if(!empty($error['last_name_aut'])){ ?>
        <p style="background-color: red;"><?= $error['last_name_aut'] ?></p>
    <?php } ?>
    
    <label for="last_name_aut">Nom</label>
    <input type="text" name="last_name_aut" value="<?=$_POST['last_name_aut'] ?? $author['last_name'] ?? '' ?>">

    <?php if(!empty($error['first_name_aut'])){ ?>
        <p style="background-color: red;"><?= $error['first_name_aut'] ?></p>
    <?php } ?>
    
    <label for="first_name_aut">Prénom</label>
    <input type="text" name="first_name_aut" value="<?=$_POST['first_name_aut'] ?? $author['first_name'] ?? '' ?>">

    <?php if(!empty($error['nationality_aut'])){ ?>
        <p style="background-color: red;"><?= $error['nationality_aut'] ?></p>
    <?php } ?>
    
    <label for="nationality_aut">nationalité</label>
    <input type="text" name="nationality_aut" value="<?=$_POST['nationality_aut'] ?? $author['nationality'] ?? '' ?>">

    <?php if(!empty($error['birth_year_aut'])){ ?>
        <p style="background-color: red;"><?= $error['birth_year_aut'] ?></p>
    <?php } ?>
    
    <label for="birth_year_aut">Aniv</label>
    <input type="text" name="birth_year_aut" value="<?=$_POST['birth'] ?? $author['birth_year'] ?? '' ?>">

    <input type="submit" value="Validé !" name="cat">
</form>
<?php endif ?>
<?php render('default', true, [
    'title' => 'Ex',
	'css' => '',
	'content' => ob_get_clean(),
]); ?>