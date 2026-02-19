## Testez vos compétences Laravel — Routing

Ce dépôt est un exercice pratique : complétez les fichiers `routes/web.php` et `routes/api.php`
qui sont intentionnellement laissés vides.

Dans ces deux fichiers, vous trouverez des commentaires décrivant 12 tâches.
Pour la plupart d'entre elles, vous devez écrire **UNE seule ligne de code**.

Exemple :

```php
// TÂCHE 2 : faites pointer l'URL GET "/user/[name]" vers la méthode "show" du UserController
// Cette route n'utilise pas le Route Model Binding, elle attend $name comme paramètre
// Votre code ici
```

Pour vérifier votre progression, les tests se trouvent dans `tests/Feature/RoutesTest.php`.

Au départ, si vous exécutez `php artisan test`, tous les 8 tests échouent.
Votre objectif est de les faire passer un par un.

> ⚠️ **Vous n'avez pas le droit de modifier les fichiers de tests.**


## Installation du projet

```sh
git clone <url-du-depot> projet
cd projet
cp .env.example .env  # Éditez vos variables d'environnement
composer install
php artisan key:generate
```

Puis lancez `php artisan test` pour voir les erreurs à corriger.


## Soumettre votre solution

Créez une Pull Request (ou Merge Request) vers la branche `main`.

---

## Tâche 1. Route d'accueil

Faites pointer l'URL principale `"/"` vers la méthode `index` du `HomeController`.

Méthode de test : `test_home_screen_shows_welcome()`.

---

## Tâche 2. Route utilisateur avec paramètre

Faites pointer l'URL GET `"/user/{name}"` vers la méthode `show` du `UserController`.
Cette route n'utilise pas le Route Model Binding — elle attend `$name` comme paramètre.

Méthodes de test : `test_user_page_existing_user_found()` et `test_user_page_nonexisting_user_not_found()`.

---

## Tâche 3. Route vers une vue sans controller

Faites pointer l'URL GET `"/about"` directement vers la vue `resources/views/pages/about.blade.php`,
sans passer par un controller. Assignez le nom de route `"about"`.

Méthode de test : `test_about_page_is_loaded()`.

---

## Tâche 4. Redirection de route

Redirigez l'URL GET `"log-in"` vers l'URL `"login"`.

---

## Tâche 5. Groupe de routes avec middleware auth

Regroupez les routes suivantes dans un `Route::group()` et assignez le middleware `"auth"`.

Ce groupe contiendra deux sous-groupes : `/app` et `/admin`.

Méthode de test : `test_auth_middleware_is_working()`.

---

## Tâche 6. Sous-groupe /app

À l'intérieur du groupe authentifié, ajoutez un sous-groupe pour les routes avec le préfixe `"app"`.

---

## Tâche 7. Dashboard (Single Action Controller)

Faites pointer l'URL `/app/dashboard` vers un `DashboardController` de type
"Single Action" (méthode `__invoke`). Assignez le nom de route `"dashboard"`.

---

## Tâche 8. Routes resource pour les tâches (web)

Ajoutez **une seule ligne** pour assigner les 7 routes resource au `TaskController`
avec l'URL `/app/tasks/***`.

Méthode de test : `test_task_crud_is_working()`.

---

## Tâche 9. Sous-groupe /admin avec middleware

Ajoutez un sous-groupe pour les routes avec le préfixe `"admin"` et assignez
le middleware `"is_admin"` à ces routes.

Méthode de test : `test_is_admin_middleware_is_working()`.

---

## Tâche 10. Dashboard admin (Single Action Controller)

Faites pointer l'URL `/admin/dashboard` vers un `Admin\DashboardController`
de type "Single Action".

---

## Tâche 11. Statistiques admin (Single Action Controller)

Faites pointer l'URL `/admin/stats` vers un `Admin\StatsController`
de type "Single Action".

---

## Tâche 12. Routes resource API (api.php)

Dans le fichier `routes/api.php`, ajoutez **une seule ligne** pour assigner
les 5 routes resource au `TaskController` avec l'endpoint `/api/v1/tasks/*****`.
N'oubliez pas que le préfixe doit être `/api/v1`.

Méthode de test : `test_task_api_crud_is_working()`.

---

## Questions / Problèmes ?

Si vous rencontrez des difficultés ou avez des suggestions, créez une Issue.

Bon courage !
