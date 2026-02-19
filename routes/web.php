<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes Web
|--------------------------------------------------------------------------
|
| Ce fichier contient les routes web de votre application.
| Ces routes sont chargées par le RouteServiceProvider dans un groupe
| qui utilise le middleware "web".
|
*/

// TÂCHE 1 : faites pointer l'URL principale "/" vers la méthode "index" du HomeController
// Votre code ici


// TÂCHE 2 : faites pointer l'URL GET "/user/[name]" vers la méthode "show" du UserController
// Cette route n'utilise pas le Route Model Binding, elle attend $name comme paramètre
// Votre code ici


// TÂCHE 3 : faites pointer l'URL GET "/about" vers la vue
// resources/views/pages/about.blade.php — sans passer par un controller
// Assignez également le nom de route "about"
// Votre code ici


// TÂCHE 4 : redirigez l'URL GET "log-in" vers l'URL "login"
// Votre code ici


// TÂCHE 5 : regroupez les routes ci-dessous dans un Route::group()
// Assignez le middleware "auth"
// Votre code ici

    // Tâches à l'intérieur de ce groupe authentifié :

    // TÂCHE 6 : groupe /app à l'intérieur du groupe principal
    // Ajoutez un autre groupe pour les routes avec le préfixe "app"
    // Votre code ici

        // Tâches à l'intérieur du groupe /app :


        // TÂCHE 7 : faites pointer l'URL /app/dashboard vers un DashboardController de type "Single Action"
        // Assignez le nom de route "dashboard"
        // Votre code ici


        // TÂCHE 8 : gérez les tâches (tasks) avec l'URL /app/tasks/***
        // Ajoutez UNE ligne pour assigner les 7 routes resource au TaskController
        // Votre code ici

    // Fin du groupe /app


    // TÂCHE 9 : groupe /admin à l'intérieur du groupe principal
    // Ajoutez un groupe pour les routes avec le préfixe "admin"
    // Assignez le middleware "is_admin" à ces routes
    // Votre code ici


        // Tâches à l'intérieur du groupe /admin :


        // TÂCHE 10 : faites pointer l'URL /admin/dashboard vers un Admin/DashboardController de type "Single Action"
        // Votre code ici


        // TÂCHE 11 : faites pointer l'URL /admin/stats vers un Admin/StatsController de type "Single Action"
        // Votre code ici


    // Fin du groupe /admin

// Fin du groupe principal authentifié

// Une dernière tâche se trouve dans routes/api.php

require __DIR__.'/auth.php';
