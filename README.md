# Exam Survival Planner

Application web de planification des révisions, réalisée avec PHP 8, MySQL/PDO, HTML, CSS et JavaScript natif. Elle permet à chaque étudiant de gérer ses matières, examens et disponibilités, puis de générer et visualiser un planning pondéré. Les pages sont accessibles par des URL PHP dédiées et le projet fonctionne sur XAMPP ou WAMP.

## Fonctionnalités

- Inscription, connexion et déconnexion avec mots de passe hachés.
- Page d’accueil de présentation, inscription avec confirmation du mot de passe et pages privées protégées.
- Gestion des matières et des examens appartenant à l’utilisateur connecté.
- Disponibilités hebdomadaires personnalisées, de 0 à 12 heures par jour.
- Génération asynchrone du planning depuis `planner.php` sur les 30 prochains jours (Fetch API).
- Tableau de bord et page statistiques avec graphique SVG et matière la plus prioritaire.
- Modification du nom, de l’adresse e-mail et du mot de passe depuis la page « Mon compte ».
- Interface responsive sans framework front-end.

## Prérequis

- PHP 8+ avec extensions `pdo_mysql` et `mbstring` activées.
- MySQL 8+ ou MariaDB compatible.
- XAMPP ou WAMP (Apache et MySQL démarrés), ou serveur local PHP intégré.

## Installation

1. Copier le dossier dans le répertoire web :
   - XAMPP : `C:\xampp\htdocs\exam-survival-planner`
   - WAMP : `C:\wamp64\www\exam-survival-planner`
2. Démarrer **Apache** et **MySQL** depuis le panneau XAMPP/WAMP.
3. Ouvrir phpMyAdmin (généralement `http://localhost/phpmyadmin`), importer `database/schema.sql`, puis (facultatif) importer `database/seed.sql`.
4. Si votre compte MySQL diffère des valeurs XAMPP/WAMP courantes, définir les variables `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`. Valeurs par défaut : `127.0.0.1`, `exam_survival_planner`, `root`, mot de passe vide. La configuration se trouve dans `config/database.php`.
5. Ouvrir :
   - XAMPP/WAMP : `http://localhost/exam-survival-planner/`
   - Serveur intégré PHP : lancer depuis la racine du projet, puis ouvrir `http://localhost:8000`.

Pour le serveur intégré, exécuter `php -S localhost:8000`. La connexion est centralisée dans `config/database.php`; aucune valeur de configuration sensible n’est stockée dans les sources. En production, utiliser HTTPS et un compte MySQL dédié.

## Pages de l’application

- Accueil : `/index.php`
- Inscription : `/register.php`
- Connexion : `/login.php`
- Tableau de bord : `/dashboard.php`
- Matières : `/subjects.php`
- Examens : `/exams.php`
- Disponibilités : `/availability.php`
- Planning et génération AJAX : `/planner.php`
- Statistiques : `/statistics.php`
- Mon compte : `/account.php`
- Déconnexion (POST protégé CSRF) : `/logout.php`

## Compte de démonstration

- E-mail : `demo@example.com`
- Mot de passe : `password`

Le seed contient trois matières, trois examens à venir, sept disponibilités et quelques heures planifiées. Les dates sont calculées par rapport à la date d’exécution du seed. Importez-le dans une base fraîche, car il utilise des identifiants fixes.

## Structure du projet

```text
project/
├── assets/
│   ├── css/style.css
│   └── js/app.js
├── availability.php
├── config/
│   ├── bootstrap.php
│   └── database.php
├── controllers/
│   ├── AuthController.php
│   ├── ExamController.php
│   ├── PlannerController.php
│   └── SubjectController.php
├── database/
│   ├── schema.sql
│   └── seed.sql
├── dashboard.php
├── exams.php
├── index.php
├── login.php
├── logout.php
├── models/
│   ├── Availability.php
│   ├── Exam.php
│   ├── StudyPlan.php
│   ├── Subject.php
│   └── User.php
├── planner.php
├── README.md
├── register.php
├── statistics.php
├── subjects.php
├── views/
│   ├── auth.php
│   ├── availability.php
│   ├── chart.php
│   ├── dashboard.php
│   ├── exams.php
│   ├── home.php
│   ├── layout.php
│   ├── not-found.php
│   ├── planner.php
│   ├── statistics.php
│   └── subjects.php
```

Les fichiers PHP à la racine fournissent les URL directes puis délèguent au point d’entrée `index.php`. `config/bootstrap.php` initialise la session, les modèles et les fonctions de sécurité partagées. Les contrôleurs valident les entrées puis délèguent l’accès aux données aux modèles.

## Schéma relationnel

- `users` 1—N `subjects` : une matière appartient à un étudiant.
- `subjects` 1—0..1 `exams` : une matière possède au plus une date d’examen.
- `users` 1—N `availabilities` : une ligne par jour de la semaine (unicité utilisateur/jour).
- `users` 1—N `study_plans` et `subjects` 1—N `study_plans` : les heures sont rattachées à leur propriétaire et matière.
- Les clés étrangères suppriment en cascade les éléments associés. Les contraintes d’unicité et de plage complètent la validation serveur.

## Algorithme de priorité et planification

Pour chaque matière ayant un examen à venir :

```text
urgence = 30 - nombre de jours avant l’examen
priorité = (difficulté × 4) + (coefficient × 3) + urgence
```

La priorité est calculée côté serveur, puis les matières sont classées de la plus élevée à la plus faible. Si une priorité calculée est nulle ou négative (examen très éloigné), le générateur ajoute le même décalage positif à toutes les priorités afin de conserver leur classement tout en obtenant des poids utilisables. Il parcourt les 30 prochains jours, lit les heures disponibles pour le jour courant et affecte les heures une par une aux examens encore à venir. À chaque heure, le rapport `priorité / (heures déjà attribuées + 1)` favorise une répartition proportionnelle tout en favorisant les priorités fortes. Une matière ne reçoit pas d’heures après son examen. Les heures sont agrégées par date et matière puis enregistrées dans `study_plans` en transaction. Une nouvelle génération remplace les lignes de la période générée.

## Parcours d’une requête

1. Le navigateur appelle une page dédiée, par exemple `subjects.php`.
2. `config/bootstrap.php` démarre la session et charge les dépendances.
3. Le fichier d’entrée de la page transmet la requête à `index.php`, qui vérifie la connexion et appelle le contrôleur approprié.
4. Le contrôleur valide les champs, vérifie le jeton CSRF et la propriété des ressources.
5. Le modèle exécute des requêtes PDO préparées. Pour le générateur, `PlannerController` calcule le planning et `StudyPlan` le sauvegarde dans une transaction.
6. La vue échappe les données dynamiques avec `htmlspecialchars()`. Depuis `planner.php`, le navigateur utilise `fetch` vers `planner.php?action=generate`, puis JavaScript met à jour les séances et le graphique SVG sans recharger la page.

## Sécurité

- `password_hash()` et `password_verify()`, renouvellement de l’identifiant de session après connexion.
- Cookies de session `HttpOnly`, `SameSite=Lax` et `Secure` lorsque HTTPS est détecté.
- Jeton CSRF sur les formulaires et la requête de génération.
- PDO en mode exceptions, requêtes préparées et désactivation des requêtes préparées émulées.
- Contrôle d’authentification et filtre de propriétaire dans les opérations de lecture/modification/suppression.
- Validation côté serveur et contraintes HTML côté client; sorties HTML échappées avec `e()`.

## Notes

Le générateur ne programme que les matières ayant une date d’examen future. Les heures non attribuées (par exemple si toutes les matières passent avant la fin de la fenêtre) restent libres. Aucun framework PHP, JavaScript ou CSS n’est requis.
