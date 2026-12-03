<?php ob_start() ?>

<h1>Exercice 1</h1>
<a href="/">retour</a>

<h2>R01 Toutes les catégories</h2>
<?php render('table', true, [
	'columns' => [
		'id'          => 'ID',
		'name'        => 'Nom',
		'description' => 'Description',
	],
	'rows' => $categories,
	'actions' => [
	['link' => 'categoryEdit?id={id}', 'label' => 'Modifier'],
	['link' => 'categoryDelete?id={id}', 'label' => 'Supprimer'],
	],
]) ?>

<h2>R02 Auters ordre ASC</h2>
<?php render('table', true, [
	'columns' => [
		'id'          => 'ID',
		'last_name'        => 'Nom',
		'first_name' => 'Prénom',
		'nationality' => 'Nationalité',
		'birth_year' => 'Naissance',
	],
	'rows' => $authors,
	'actions' => [
	    ['link'=>'authorEdit?id={id}', 'label' => 'Modifier'],
	    ['link'=>'authorDelete?id={id}', 'label' => 'Supprimer'],
	]
]) ?>

<h2>R03 - Tous les membres</h2>
<?php render('table', true, [
	'columns' => [
		'id'          => 'ID',
		'last_name'        => 'Nom',
		'first_name' => 'Prénom',
		'email' => 'Email',
		'phone' => 'Numéro de téléphone',
		'registered_at' => 'Enregistré le',
		'statut' => 'Statut',
	],
	'rows' => $membres,
	'actions' => [
	['link' => 'read?idmembre={id}', 'label' => 'Fiche'],
	]
]) ?>

<h2>R04 - Tous les livres</h2>
<?php render('table', true, [
        'columns' => [
        'id'          => 'ID',
        'title'        => 'Titre',
        'isbn' => 'ID Livre',
        'publication_year' => 'Date Pub°',
        'page_count' => 'Nb page',
        'price' => 'Prix',
        'statut' => 'Statut',
        'category_id' => 'Cat ID',
        'author_id' => 'Auth ID',
        ],
	'rows' => $books,
	'actions' => [
	    ['link' => 'read?id={id}', 'label' => 'Afficher'],
	],
]) ?>

<h2>R05 - Livre dispo</h2>
<?php render('table', true, [
	'columns' => [
		'id'          => 'ID',
		'title'        => 'Titre',
		'isbn' => 'ID Livre',
		'publication_year' => 'Date Pub°',
		'page_count' => 'Nb page',
		'price' => 'Prix',
		'category_id' => 'Cat ID',
		'author_id' => 'Auth ID',
	],
	'rows' => $booksAvailable,
]) ?>

<h2>R06 - Membres actif</h2>
<?php render('table', true, [
	'columns' => [
		'id'          => 'ID',
		'last_name'        => 'Nom',
		'first_name' => 'Prénom',
		'email' => 'Email',
		'phone' => 'Numéro de téléphone',
		'registered_at' => 'Enregistré le',
	],
	'rows' => $membresActif,
]) ?>

<h2>R07 - Livre Récent (max 5)</h2>
<?php render('table', true, [
	'columns' => [
		'id'          => 'ID',
		'title'        => 'Titre',
		'isbn' => 'ID Livre',
		'publication_year' => 'Date Pub°',
		'page_count' => 'Nb page',
		'price' => 'Prix',
		'statut' => 'Statut',
		'category_id' => 'Cat ID',
		'author_id' => 'Auth ID',
	],
	'rows' => $booksRecent,
]) ?>

<h2>R08 - Livre petit prix</h2>
<?php render('table', true, [
	'columns' => [
		'id'          => 'ID',
		'title'        => 'Titre',
		'isbn' => 'ID Livre',
		'publication_year' => 'Date Pub°',
		'page_count' => 'Nb page',
		'price' => 'Prix',
		'statut' => 'Statut',
		'category_id' => 'Cat ID',
		'author_id' => 'Auth ID',
	],
	'rows' => $booksLowPrice,
]) ?>

<h2>R09 - Livre ONE</h2>
<?php if(!empty($error['idlivre'])){ ?>
    <p style="background-color: red;"><?= $error['idlivre'] ?></p>
<?php } ?>
<?php
render('table', true, [
    'columns' => [
        'id' => 'ID',
        'title' => 'Titre',
        'isbn' => 'ID Livre',
        'publication_year' => 'Date Pub°',
        'page_count' => 'Nb page',
        'price' => 'Prix',
        'statut' => 'Statut',
        'category_id' => 'Cat ID',
        'author_id' => 'Auth ID',
    ],
    'rows' => $oneBook,
]); ?>

<h2>Fiche membre</h2>
<?php if(!empty($error['idmembre'])){ ?>
    <p style="background-color: red;"><?= $error['idmembre'] ?></p>
<?php } ?>
<?php render('table', true, [
    'columns' => [
        'id'          => 'ID',
		'last_name'        => 'Nom',
		'first_name' => 'Prénom',
		'email' => 'Email',
		'phone' => 'Numéro de téléphone',
		'registered_at' => 'Enregistré le',
		'statut' => 'Statut',
    ],
    'rows' => $oneMember,
]); ?>

<?php
render('default', true, [
	'title' => 'Ex',
	'css' => 'read',
	'content' => ob_get_clean(),
]);
?>

