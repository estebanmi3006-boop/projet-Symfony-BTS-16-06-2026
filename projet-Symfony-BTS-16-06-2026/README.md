Symfony 7 Movie Library Application

## Fichiers créés :

### Structure du projet :
- /bin/console.php - CLI Symfony
- /config/packages/ - Configuration des bundles
- /config/routes.yaml - Routes de l'application
- /config/services.yaml - Services
- /src/Controller/ - Contrôleurs
- /src/Entity/ - Entités Doctrine
- /src/Form/ - Formulaires Symfony
- /src/Repository/ - Repositories
- /templates/ - Templates Twig
- /migrations/ - Migrations Doctrine
- /public/index.php - Point d'entrée de l'application

### Fonctionnalités implémentées :

✅ Partie 1 : Création du projet Symfony
✅ Partie 2 : Configuration de la base de données (movie_library)
✅ Partie 3 : Entité Movie avec attributs (id, title, director, releaseYear, synopsis)
✅ Partie 4 : Migration Doctrine créée
✅ Partie 5 : CRUD complet
   - GET /movie - Liste des films
   - GET /movie/new - Créer un film
   - POST /movie/new - Enregistrer un film
   - GET /movie/{id} - Voir les détails
   - GET /movie/{id}/edit - Modifier un film
   - POST /movie/{id}/edit - Enregistrer les modifications
   - POST /movie/{id} - Supprimer un film
✅ Partie 6 : Validation des données
   - Titre : obligatoire, max 255 caractères
   - Réalisateur : obligatoire, max 255 caractères
   - Année : entre 1900 et 2026
   - Synopsis : obligatoire
✅ Partie 7 : Personnalisation Twig
   - Interface avec Bootstrap 5
   - Menu de navigation
   - Titre cohérent
   - Boutons de retour à la liste
   - Tableau avec Titre, Réalisateur, Année

### Bonus :
✅ Recherche par titre (GET /movie/search)
✅ Compteur de films sur la page d'accueil
✅ Navigation complète
✅ Messages flash
✅ CSRF protection
