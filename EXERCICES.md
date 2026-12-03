# Entraînement Vitesse CRUD PHP / PDO — Gestion d'une Médiathèque

> **Objectif :** Développer vos automatismes et votre **rapidité de codage** en vue du partiel.
> Plutôt que de faire un seul CRUD pas à pas, vous allez enchaîner **4 blocs de 20 exercices ciblés** (80 exercices au total) :
> 1. **20 exercices READ (`SELECT`)** — R01 à R20
> 2. **20 exercices CREATE (`INSERT`)** — C01 à C20
> 3. **20 exercices UPDATE (`UPDATE`)** — U01 à U20
> 4. **20 exercices DELETE (`DELETE`)** — D01 à D20

---

## 1. Mise en place de l'environnement

1. Lancez les conteneurs Docker à la racine du projet :
   ```bash
   docker compose up -d
   ```
2. Ouvrez **phpMyAdmin** sur `http://localhost:8080` :
   - **Utilisateur :** `user`
   - **Mot de passe :** `password`
   - **Base de données :** `database`
3. Importez le fichier [`database.sql`](database.sql) dans phpMyAdmin.
   - Le script crée automatiquement les 6 tables (nommées en anglais) et insère un jeu de données complet.
   - **Astuce :** Vous pouvez réimporter `database.sql` à tout moment (notamment pendant le bloc **DELETE**) pour remettre les tables à zéro en 2 secondes.
4. Accédez à votre application PHP sur `http://localhost`.

### Rappel sur le squelette du projet

- **Connexion PDO :** déjà configurée dans `src/Models/Database.php` sur la base `database`.
- **Routeur (`src/router.php`) :** une URL `/books` ou `/books?id=1` charge automatiquement `src/controllers/booksController.php`. Vous pouvez donc créer autant de contrôleurs/vues que nécessaire sans toucher au routeur (ex. `booksController.php`, `bookAddController.php`, `bookEditController.php`, `bookDeleteController.php`, etc.).
- **Sécurité minimale systématique :**
  - Toujours utiliser des **requêtes préparées PDO** (`prepare` / `bindValue` ou `execute`).
  - Protéger les affichages HTML contre les failles XSS avec `htmlspecialchars()`.
  - Ne jamais faire confiance aux données `$_GET` et `$_POST`.

### Conseils pour travailler la vitesse

- **Chronométrez-vous** sur chaque exercice : visez **3 à 5 minutes** sur les exercices simples (01 à 08 de chaque bloc) et **5 à 10 minutes** sur les plus complets (13 à 20).
- **Ne perdez pas de temps sur le CSS** : un tableau HTML propre et un formulaire lisible suffisent largement.
- **Écrivez le code vous-même** sans copier-coller d'un bloc entier : c'est la répétition qui crée le réflexe.

---

## 2. Rappel du schéma de la base `database`

| Table | Colonnes principales | Relations (Clés étrangères) |
| :--- | :--- | :--- |
| `categories` | `id`, `name`, `description` | — |
| `authors` | `id`, `last_name`, `first_name`, `nationality`, `birth_year` | — |
| `books` | `id`, `title`, `isbn`, `publication_year`, `page_count`, `price`, `is_available` (`0`/`1`), `category_id`, `author_id` | `category_id` → `categories.id`, `author_id` → `authors.id` |
| `members` | `id`, `last_name`, `first_name`, `email`, `phone`, `registered_at`, `is_active` (`0`/`1`) | — |
| `loans` | `id`, `book_id`, `member_id`, `loan_date`, `due_date`, `return_date`, `is_returned` (`0`/`1`) | `book_id` → `books.id`, `member_id` → `members.id` |
| `reviews` | `id`, `book_id`, `member_id`, `rating` (`1`–`5`), `comment`, `created_at`, `is_visible` (`0`/`1`) | `book_id` → `books.id`, `member_id` → `members.id` |

---

## Bloc 1 — 20 exercices READ (`SELECT`)

> Objectif du bloc : enchaîner les requêtes `SELECT`, le passage de données du modèle vers le contrôleur puis la vue, les filtres `WHERE`, les `JOIN` et les agrégations sans hésiter.

| # | Exercice | Consigne précise | Notions clés |
| :-: | :--- | :--- | :--- |
| **R01** | **Lister toutes les catégories** | Créer une page affichant dans un tableau HTML l'`id`, le `name` et la `description` de toutes les lignes de `categories`. | `SELECT *`, `fetchAll` |
| **R02** | **Lister tous les auteurs triés** | Afficher tous les auteurs (`first_name`, `last_name`, `nationality`, `birth_year`) triés par `last_name` alphabétique croissant. | `ORDER BY ASC` |
| **R03** | **Lister tous les adhérents** | Afficher tous les `members` (`first_name`, `last_name`, `email`, `registered_at`) en affichant « Actif » ou « Inactif » à la place de `is_active` (`1` / `0`). | Affichage conditionnel |
| **R04** | **Lister tous les livres** | Afficher tous les `books` (`title`, `isbn`, `publication_year`, `price`) avec le libellé « Disponible » ou « Emprunté » selon `is_available`. | `SELECT`, booléen |
| **R05** | **Livres disponibles uniquement** | Afficher uniquement les livres dont la colonne `is_available` vaut `1`. | `WHERE is_available = 1` |
| **R06** | **Adhérents actifs récents** | Afficher uniquement les adhérents actifs (`is_active = 1`), triés du plus récemment inscrit au plus ancien (`registered_at DESC`). | `WHERE`, `ORDER BY DESC` |
| **R07** | **Top 5 des livres les plus récents** | Afficher les 5 livres dont `publication_year` est la plus récente. | `ORDER BY`, `LIMIT 5` |
| **R08** | **Livres à petit prix** | Afficher les livres dont `price` est inférieur ou égal à `15.00` €, triés du moins cher au plus cher. | `WHERE <=`, `ORDER BY` |
| **R09** | **Fiche détaillée d'un livre** | À partir d'un paramètre `?id=...` en URL, afficher toutes les informations d'un seul livre. Si l'id n'existe pas, afficher un message « Livre introuvable ». | `prepare`, `fetch`, `$_GET` |
| **R10** | **Fiche détaillée d'un adhérent** | À partir de `?id=...` en URL, afficher la fiche complète d'un membre de `members` (avec gestion du cas introuvable). | `prepare`, `fetch`, `$_GET` |
| **R11** | **Livres avec nom de catégorie** | Afficher tous les livres dans un tableau en remplaçant `category_id` par le `name` de la table `categories`. | `INNER JOIN` (2 tables) |
| **R12** | **Livres avec nom de l'auteur** | Afficher tous les livres avec `first_name` et `last_name` de leur auteur (`authors`). | `INNER JOIN` (2 tables) |
| **R13** | **Livres avec auteur et catégorie** | Afficher tous les livres avec `title`, `price`, le nom de leur catégorie, le prénom + nom de leur auteur et leur disponibilité. | Double `INNER JOIN` (3 tables) |
| **R14** | **Filtrer les livres par catégorie** | Sur la liste des livres, ajouter un formulaire GET contenant un `<select>` dynamique des `categories` + une option « Toutes les catégories » pour filtrer l'affichage. | `<select>` dynamique, filtre GET |
| **R15** | **Rechercher un livre par titre** | Ajouter une barre de recherche (GET) permettant de filtrer les livres dont `title` contient le mot-clé saisi. | `LIKE :search` |
| **R16** | **Emprunts en cours** | Lister tous les `loans` non rendus (`is_returned = 0`) avec le `title` du livre, le nom complet du membre, `loan_date` et `due_date`. | Double `JOIN` + `WHERE` |
| **R17** | **Emprunts en retard** | Lister uniquement les `loans` non rendus dont `due_date < CURDATE()`, avec le `title` du livre et `email` / `phone` du membre. | `CURDATE()`, `JOIN` |
| **R18** | **Avis visibles d'un livre** | Sur une page `?book_id=...`, afficher tous les `reviews` visibles (`is_visible = 1`) du livre avec le nom du membre, `rating` sur 5, `comment` et `created_at`. | `JOIN`, `WHERE` multiple |
| **R19** | **Nombre de livres par catégorie** | Afficher chaque catégorie (même celles qui ont `0` livre !) avec son nombre de livres associés. | `LEFT JOIN`, `COUNT`, `GROUP BY` |
| **R20** | **Tableau de bord statistiques** | Afficher sur une même page : nombre total de livres, nombre de livres disponibles, nombre de membres actifs, nombre d'emprunts en cours et moyenne de `rating` sur les avis visibles (arrondie à 1 décimale). | `COUNT`, `AVG`, `ROUND` |

---

## Bloc 2 — 20 exercices CREATE (`INSERT`)

> Objectif du bloc : coder des formulaires `POST`, récupérer et valider les données, alimenter des `<select>` dynamiques depuis la base et insérer proprement avec redirection (pattern PRG : Post-Redirect-Get).

| # | Exercice | Consigne précise | Notions clés |
| :-: | :--- | :--- | :--- |
| **C01** | **Ajouter une catégorie (basique)** | Formulaire `POST` permettant d'ajouter une catégorie (`name`, `description`) dans `categories`, puis rediriger vers la liste. | `INSERT INTO`, `redirectTo` |
| **C02** | **Ajouter un auteur (basique)** | Formulaire `POST` permettant d'ajouter un auteur (`last_name`, `first_name`, `nationality`, `birth_year`) dans `authors`. | `INSERT INTO`, 4 champs |
| **C03** | **Ajouter un adhérent (basique)** | Formulaire `POST` (`last_name`, `first_name`, `email`, `phone`) qui insère dans `members` avec `registered_at = CURDATE()` et `is_active = 1`. | `INSERT`, valeurs par défaut |
| **C04** | **Catégorie avec validation** | Reprendre l'ajout de catégorie en vérifiant que `name` n'est pas vide et contient entre 2 et 100 caractères. Afficher le message d'erreur sous le champ si invalide. | Validation PHP, tableau `$errors` |
| **C05** | **Catégorie sans doublon** | Avant d'insérer dans `categories`, vérifier en base qu'aucune catégorie ne porte déjà le même `name`. Si elle existe déjà, afficher une erreur sans insérer. | `SELECT` avant `INSERT` |
| **C06** | **Auteur avec validation d'année** | Valider que `last_name` et `first_name` sont remplis et que `birth_year` est un entier compris entre `1800` et l'année en cours. | Validation numérique |
| **C07** | **Adhérent avec email valide et unique** | Valider que `email` a un format valide (`filter_var`) et qu'il n'existe pas déjà dans la table `members`. | `FILTER_VALIDATE_EMAIL`, unicité |
| **C08** | **Ajouter un livre (double `<select>`)** | Formulaire d'ajout dans `books` (`title`, `isbn`, `publication_year`, `page_count`, `price`, `is_available`) avec **deux `<select>` dynamiques** : un pour `category_id`, un pour `author_id`. | `<select>` dynamiques, FK |
| **C09** | **Livre avec validation complète** | Ajouter sur le formulaire de livre la validation : `title` obligatoire, `price >= 0`, `page_count > 0`, `category_id` et `author_id` obligatoires. | Validation multi-champs |
| **C10** | **Livre avec contrôle d'unicité ISBN** | Vérifier avant l'`INSERT` que l'`isbn` saisi n'est pas déjà utilisé par un autre livre, et afficher un message d'erreur clair le cas échéant. | Contrôle unicité |
| **C11** | **Enregistrer un emprunt** | Formulaire avec `<select>` dynamique des livres (`book_id`) et des adhérents (`member_id`). Insérer dans `loans` avec `loan_date = CURDATE()`, `due_date = DATE_ADD(CURDATE(), INTERVAL 14 DAY)` et `is_returned = 0`. | `INSERT`, dates SQL |
| **C12** | **Emprunt filtré (disponibles & actifs)** | Améliorer C11 : le `<select>` des livres ne doit lister **que les livres disponibles** (`is_available = 1`) et celui des adhérents **que les membres actifs** (`is_active = 1`). | `SELECT` filtré pour `<select>` |
| **C13** | **Emprunt + mise à jour de disponibilité** | Lors de l'insertion d'un nouvel emprunt dans `loans`, passer automatiquement `is_available = 0` sur le livre emprunté dans `books`. | `INSERT` + `UPDATE` |
| **C14** | **Ajouter un avis** | Formulaire avec `<select>` livre (`book_id`), `<select>` membre (`member_id`), `rating` (entre 1 et 5), `comment`, et insertion dans `reviews` avec `created_at = CURDATE()` et `is_visible = 1`. | `INSERT`, validation borne `1..5` |
| **C15** | **Ajouter un avis depuis la fiche livre** | Sur la fiche d'un livre (`?id=...`), intégrer directement le formulaire d'ajout d'avis sans demander à l'utilisateur de re-choisir le livre (`book_id` transmis automatiquement). | Champ caché / paramètre URL |
| **C16** | **Un seul avis par adhérent et par livre** | Avant d'insérer dans `reviews`, vérifier si ce `member_id` a déjà posté un avis sur ce `book_id`. Si oui, bloquer l'insertion avec un message d'erreur. | Vérification double critère |
| **C17** | **Ajout rapide inline sur la liste** | Placer un petit formulaire d'ajout de catégorie directement au-dessus du tableau des catégories : à la soumission, la catégorie est créée et la page se recharge avec la nouvelle ligne visible. | Formulaire + liste sur 1 page |
| **C18** | **Formulaire « sticky » (conservation des saisies)** | Sur le formulaire d'ajout de livre, si une erreur de validation survient, réafficher dans les `<input>` et `<select>` les valeurs que l'utilisateur venait de saisir. | `value="<?= ... ?>"`, `selected` |
| **C19** | **Dupliquer un livre en un clic** | Ajouter un bouton « Dupliquer » sur chaque ligne de la liste des livres : au clic, insérer une copie du livre en ajoutant ` (Copie)` à `title` et un suffixe unique à `isbn` (ex. `-COPY-` + timestamp). | `SELECT` puis `INSERT` |
| **C20** | **Créer un livre + un nouvel auteur en une fois** | Formulaire permettant de créer un livre tout en saisissant un **nouvel auteur** (`last_name`, `first_name`) : insérer d'abord dans `authors`, récupérer son ID avec `$this->db->lastInsertId()`, puis insérer dans `books` avec cet `author_id`. | `lastInsertId()`, double `INSERT` |

---

## Bloc 3 — 20 exercices UPDATE (`UPDATE`)

> Objectif du bloc : maîtriser les formulaires pré-remplis, les `<select>` pré-sélectionnés, les bascules d'état en un clic et les mises à jour conditionnelles ou groupées.

| # | Exercice | Consigne précise | Notions clés |
| :-: | :--- | :--- | :--- |
| **U01** | **Modifier une catégorie** | Depuis la liste des catégories, un bouton « Modifier » ouvre un formulaire pré-rempli (`?id=...`) permettant d'éditer `name` et `description`, puis enregistre la modification. | `SELECT` par id + `UPDATE` |
| **U02** | **Modifier un auteur** | Formulaire pré-rempli permettant de modifier `last_name`, `first_name`, `nationality` et `birth_year` d'un auteur existant. | Formulaire pré-rempli + `UPDATE` |
| **U03** | **Modifier un adhérent** | Formulaire pré-rempli permettant de modifier `last_name`, `first_name`, `email`, `phone` et la case à cocher `is_active` d'un membre. | Checkbox `checked` + `UPDATE` |
| **U04** | **Modifier le titre et le prix d'un livre** | Formulaire pré-rempli minimaliste permettant de mettre à jour uniquement `title` et `price` d'un livre (avec validation `price >= 0`). | `UPDATE` partiel |
| **U05** | **Modifier un livre complet (avec `<select>`)** | Formulaire pré-rempli permettant de modifier toutes les informations d'un livre, avec `category_id` et `author_id` actuels **pré-sélectionnés** dans leurs `<select>`. | `selected` dynamique + `UPDATE` |
| **U06** | **Bascule rapide de disponibilité d'un livre** | Ajouter un bouton direct sur chaque ligne de la liste des livres pour basculer `is_available` entre `1` et `0` en un seul clic (sans formulaire d'édition). | Toggle `1 - is_available` / `NOT` |
| **U07** | **Bascule rapide actif/inactif d'un adhérent** | Ajouter un bouton direct sur chaque ligne de la liste des adhérents pour activer ou désactiver le membre (`is_active` `1` ↔ `0`) en un clic. | Toggle rapide |
| **U08** | **Modération rapide d'un avis** | Sur la liste des avis, ajouter un bouton « Masquer » / « Afficher » qui bascule `is_visible` entre `1` et `0` en un clic. | Toggle rapide |
| **U09** | **Marquer un emprunt comme rendu** | Sur la liste des emprunts en cours, ajouter un bouton « Retourner » qui passe `is_returned = 1` et met `return_date = CURDATE()`. | `UPDATE` multi-colonnes |
| **U10** | **Retour d'emprunt + libération du livre** | Améliorer U09 : lorsqu'un emprunt est marqué comme rendu, repasser automatiquement `is_available = 1` sur le livre concerné dans `books`. | Double `UPDATE` |
| **U11** | **Prolonger un emprunt de 7 jours** | Ajouter un bouton « Prolonger +7j » sur chaque emprunt en cours pour décaler `due_date` de 7 jours (`DATE_ADD`). | `DATE_ADD`, `UPDATE` |
| **U12** | **Modifier un avis** | Formulaire pré-rempli permettant d'éditer `rating` (1 à 5) et `comment` d'un avis existant dans `reviews`. | Validation + `UPDATE` |
| **U13** | **Modifier un adhérent avec unicité email** | Lors de la modification d'un membre, vérifier que le nouvel `email` n'est pas déjà pris par **un autre** membre (`WHERE email = :email AND id != :id`). | Unicité hors soi-même |
| **U14** | **Modifier un livre avec unicité ISBN** | Lors de la modification d'un livre, vérifier que le nouvel `isbn` n'est pas déjà utilisé par **un autre** livre (`AND id != :id`). | Unicité hors soi-même |
| **U15** | **Changement rapide de catégorie inline** | Dans le tableau des livres, afficher directement un `<select>` des catégories + bouton « OK » sur chaque ligne pour changer `category_id` en un clic. | Mini-formulaire `POST` par ligne |
| **U16** | **Remise de prix sur une catégorie** | Créer un formulaire permettant de choisir une catégorie (`<select>`) et un pourcentage de réduction (ex. `10`), puis appliquer la baisse de `price` à tous les livres de cette catégorie. | `UPDATE` de masse avec calcul |
| **U17** | **Transférer les livres d'une catégorie à une autre** | Formulaire avec deux `<select>` (« Catégorie source » et « Catégorie destination ») déplaçant tous les livres de la source vers la destination (`UPDATE books SET category_id = :dest WHERE category_id = :src`). | `UPDATE ... WHERE category_id =` |
| **U18** | **Désactiver les adhérents sans emprunt** | Créer un bouton « Désactiver les adhérents sans emprunt » qui passe `is_active = 0` pour tous les `members` n'ayant aucun emprunt dans `loans`, et affiche le nombre de membres mis à jour (`rowCount()`). | Sous-requête `NOT IN` / `LEFT JOIN` |
| **U19** | **Modifier la date de retour prévue** | Formulaire `<input type="date">` sur un emprunt pour changer `due_date`, en vérifiant que la nouvelle date est strictement postérieure à `loan_date`. | Comparaison de dates + `UPDATE` |
| **U20** | **Mise à jour groupée par cases à cocher** | Sur la liste des livres, ajouter une case à cocher (`name="ids[]"`) par ligne et un bouton « Marquer comme indisponibles » qui passe `is_available = 0` sur tous les livres cochés. | Tableau `$_POST['ids']`, `UPDATE` multiple |

---

## Bloc 4 — 20 exercices DELETE (`DELETE`)

> Objectif du bloc : supprimer proprement, protéger l'intégrité des clés étrangères avec des messages clairs, gérer les suppressions en cascade et les purges groupées.
> *Rappel : réimportez `database.sql` dans phpMyAdmin dès que vous avez besoin de retrouver vos données de test.*

| # | Exercice | Consigne précise | Notions clés |
| :-: | :--- | :--- | :--- |
| **D01** | **Supprimer un avis** | Ajouter un bouton « Supprimer » sur chaque ligne de la liste des avis pour supprimer une ligne de `reviews` par son `id`, puis rediriger vers la liste. | `DELETE FROM ... WHERE id =` |
| **D02** | **Supprimer un emprunt** | Ajouter un bouton « Supprimer » sur la liste des emprunts pour supprimer une ligne de `loans` par son `id`. | `DELETE` simple |
| **D03** | **Supprimer un livre libre** | Ajouter un bouton « Supprimer » sur la liste des livres (testez d'abord sur les livres `id = 14` ou `15`, qui n'ont ni emprunt ni avis). | `DELETE` simple |
| **D04** | **Supprimer une catégorie vide** | Ajouter un bouton « Supprimer » sur la liste des catégories (testez d'abord sur `Poésie` ou `Théâtre`, qui n'ont aucun livre). | `DELETE` simple |
| **D05** | **Supprimer un auteur sans livre** | Ajouter un bouton « Supprimer » sur la liste des auteurs (testez d'abord sur `Simone de Beauvoir`, qui n'a aucun livre). | `DELETE` simple |
| **D06** | **Supprimer un adhérent sans historique** | Ajouter un bouton « Supprimer » sur la liste des adhérents (testez sur `Manon Durand` ou `Théo Moreau`). | `DELETE` simple |
| **D07** | **Suppression en `POST` (bonne pratique)** | Modifier la suppression d'un avis pour qu'elle passe obligatoirement par un `<form method="POST">` avec `<input type="hidden" name="id">` au lieu d'un lien `GET`. | `POST` au lieu de `GET` |
| **D08** | **Confirmation avant suppression** | Ajouter une étape de confirmation avant de supprimer un livre (soit une page dédiée « Voulez-vous vraiment supprimer *Titre* ? [Confirmer] [Annuler] », soit une confirmation JS + `POST`). | Confirmation utilisateur |
| **D09** | **Protection FK : catégorie utilisée** | Empêcher la suppression d'une catégorie si au moins un livre y est rattaché (`books.category_id`). Afficher un message d'erreur clair sans provoquer d'erreur SQL. | `SELECT COUNT(*)` avant `DELETE` |
| **D10** | **Protection FK : auteur utilisé** | Empêcher la suppression d'un auteur s'il possède au moins un livre (`books.author_id`) et afficher un message précisant le **nombre exact** de livres rattachés (ex. « Impossible : 3 livre(s) associé(s) »). | `COUNT(*)` + message dynamique |
| **D11** | **Protection FK : adhérent avec emprunt en cours** | Empêcher la suppression d'un membre s'il a au moins un emprunt non rendu (`is_returned = 0`) et afficher un message d'erreur clair. | Vérification métier avant `DELETE` |
| **D12** | **Protection FK : livre actuellement emprunté** | Empêcher la suppression d'un livre s'il est actuellement emprunté (`is_available = 0` ou emprunt dans `loans` avec `is_returned = 0`). | Vérification métier avant `DELETE` |
| **D13** | **Suppression en cascade manuelle (livre)** | Permettre la suppression d'un livre **disponible** même s'il a des avis ou d'anciens emprunts rendus : supprimer d'abord ses `reviews`, puis ses `loans` rendus, puis le livre dans `books`. | Ordre des `DELETE` (enfants → parent) |
| **D14** | **Suppression en cascade manuelle (adhérent)** | Permettre la suppression d'un membre sans emprunt en cours en supprimant d'abord ses `reviews` et son historique de `loans` rendus, puis la ligne dans `members`. | Ordre des `DELETE` |
| **D15** | **Purger les avis masqués** | Ajouter un bouton « Supprimer tous les avis masqués » (`is_visible = 0`) et afficher le nombre d'avis réellement supprimés grâce à `$stmt->rowCount()`. | `DELETE WHERE`, `rowCount()` |
| **D16** | **Purger les anciens emprunts rendus** | Formulaire contenant un `<input type="date">` et un bouton « Purger » : supprimer tous les `loans` **rendus** (`is_returned = 1`) dont `return_date` est antérieure à la date choisie. | `DELETE` conditionnel sur date |
| **D17** | **Supprimer les mauvais avis d'un livre** | Sur la fiche d'un livre, ajouter un bouton « Supprimer les avis notés 1/5 » qui supprime uniquement les `reviews` de ce `book_id` ayant `rating = 1`. | `DELETE` double condition |
| **D18** | **Purger les catégories vides** | Ajouter un bouton « Nettoyer les catégories vides » qui supprime en une requête toutes les `categories` n'ayant aucun livre associé dans `books`. | `DELETE ... WHERE id NOT IN (...)` |
| **D19** | **Gestion de l'ID inexistant** | Sur la suppression d'un avis ou d'un livre, vérifier `$stmt->rowCount()` : si `0` ligne a été supprimée, afficher un message « Élément introuvable ou déjà supprimé » au lieu d'un message de succès. | Contrôle `rowCount() === 0` |
| **D20** | **Suppression multiple par cases à cocher** | Sur la liste des avis, ajouter une case à cocher (`name="ids[]"`) par ligne et un bouton « Supprimer la sélection » (`POST`) qui supprime tous les avis cochés en une seule soumission. | Tableau `$_POST['ids']`, `DELETE` multiple |

---

## 3. Barème d'auto-évaluation (Vitesse)

Notez votre temps moyen par exercice à la fin de chaque bloc :

- **Moins de 5 min / exercice :** Automatismes acquis, prêt pour le partiel.
- **Entre 5 et 8 min / exercice :** Bonne maîtrise, continuez à enchaîner sans consulter vos anciens fichiers.
- **Plus de 8 min / exercice :** Reprenez les exercices 01 à 08 du bloc concerné en repartant d'un fichier vierge jusqu'à ce que la structure Modèle → Contrôleur → Vue sorte d'elle-même.
