# HAGUINA — Plateforme de streaming musical tchadienne

## 1. Présentation du projet

Haguina est une plateforme de streaming musical dédiée à la promotion, à la diffusion et à la valorisation de la musique tchadienne.

Elle permet aux auditeurs de découvrir et d'écouter des titres, aux artistes de publier leurs œuvres et à l'administration de contrôler et gérer l'ensemble de la plateforme.

**Dépôt GitHub :** https://github.com/AndersonDev-code/haguina

## 2. Technologies utilisées

- Backend : Laravel 12
- Langage backend : PHP 8.2
- Base de données : MySQL
- Frontend : Blade, HTML, CSS et JavaScript
- ORM : Eloquent
- Authentification : Laravel
- Environnement local : XAMPP

## 3. Organisation des rôles

La plateforme possède trois catégories d'utilisateurs :

- **Auditeur (listener)** : écoute les titres, suit les artistes et utilise les fonctionnalités de la plateforme.
- **Artiste (artist)** : gère son profil artistique, publie ses titres et ses contenus.
- **Administrateur (admin)** : supervise et gère l'ensemble de la plateforme.

## 4. Mission du collaborateur : développer l'espace administrateur

Ton travail concerne exclusivement le compte administrateur et son tableau de bord.

L'administrateur doit pouvoir gérer les différentes activités de Haguina depuis une interface centralisée, sécurisée, moderne et responsive.

### MODULE 1 — Tableau de bord

Créer un tableau de bord présentant les indicateurs essentiels :

- Nombre total d'utilisateurs.
- Nombre d'auditeurs inscrits.
- Nombre d'artistes inscrits.
- Nombre de titres publiés.
- Nombre de titres en attente de validation.
- Nombre d'abonnements actifs.
- Revenus générés par les abonnements.
- Activité récente de la plateforme.

Les statistiques doivent provenir des données réelles de la base de données.

### MODULE 2 — Gestion des utilisateurs

L'administrateur doit pouvoir :

- Consulter la liste des utilisateurs.
- Rechercher un utilisateur.
- Filtrer par rôle et statut.
- Consulter les informations détaillées d'un utilisateur.
- Modifier certaines informations autorisées.
- Suspendre ou réactiver un compte.
- Consulter l'activité d'un utilisateur.

Les opérations sensibles doivent être protégées. Un administrateur ne doit pas pouvoir supprimer ou désactiver accidentellement le dernier compte administrateur.

### MODULE 3 — Gestion des artistes

L'administrateur doit pouvoir :

- Consulter tous les artistes inscrits.
- Consulter leurs profils artistiques.
- Examiner leurs informations.
- Modifier les informations administratives autorisées.
- Suspendre ou réactiver un compte artiste.
- Consulter leurs titres, albums et statistiques.

### MODULE 4 — Gestion des titres musicaux

C'est un module prioritaire.

L'administrateur doit pouvoir :

- Consulter tous les titres publiés ou soumis.
- Voir les titres en attente de validation.
- Écouter un titre avant validation.
- Approuver un titre.
- Refuser un titre en indiquant le motif du refus.
- Consulter les informations d'un titre.
- Modifier les métadonnées autorisées.
- Retirer ou archiver un titre si nécessaire.
- Filtrer les titres par artiste, genre et statut.

Un titre soumis par un artiste ne doit pas être automatiquement considéré comme approuvé.

### MODULE 5 — Gestion des albums et des genres

L'administrateur doit pouvoir :

- Créer un genre musical.
- Modifier un genre.
- Activer ou désactiver un genre.
- Consulter les albums.
- Contrôler les informations des albums.
- Associer les titres aux albums lorsque nécessaire.

### MODULE 6 — Gestion des abonnements

L'administrateur doit pouvoir :

- Créer et gérer les offres d'abonnement.
- Définir les tarifs et durées.
- Activer ou désactiver une offre.
- Consulter les abonnements des utilisateurs.
- Identifier les abonnements actifs, expirés et annulés.
- Consulter l'historique des abonnements.

Les règles d'accès aux titres premium doivent être respectées côté serveur.

### MODULE 7 — Gestion des paiements et des revenus

L'administrateur doit pouvoir :

- Consulter les transactions.
- Voir les informations relatives aux paiements.
- Filtrer les paiements par période et statut.
- Consulter les paiements réussis, en attente ou échoués.
- Consulter les revenus générés.
- Consulter les commissions et les éléments nécessaires au suivi financier.

Ne jamais déclarer un paiement réussi sans confirmation vérifiable. Toute intégration à un prestataire de paiement externe devra être validée avec le responsable du projet avant son implémentation.

### MODULE 8 — Gestion des contenus

L'administrateur doit pouvoir superviser les contenus publiés sur la plateforme :

- Publications des artistes.
- Stories.
- Événements.
- Commentaires.

Il doit pouvoir consulter, modérer et retirer les contenus qui ne respectent pas les règles de la plateforme.

### MODULE 9 — Statistiques et rapports

Prévoir une interface de statistiques permettant de consulter :

- Les titres les plus écoutés.
- Les artistes les plus suivis.
- L'évolution du nombre d'utilisateurs.
- L'évolution des abonnements.
- Les revenus par période.
- L'activité générale de la plateforme.

Les données doivent être calculées à partir des informations réellement disponibles.

## 5. Organisation technique attendue

Le développement doit respecter l'architecture Laravel déjà présente.

Organisation recommandée :

```text
app/
  Http/
    Controllers/
      Admin/
        DashboardController.php
        UserController.php
        ArtistController.php
        SongController.php
        AlbumController.php
        GenreController.php
        SubscriptionController.php
        PaymentController.php
        StatisticsController.php
        ContentController.php

  Http/
    Middleware/
      AdminMiddleware.php

resources/
  views/
    layouts/
      admin.blade.php

    admin/
      dashboard.blade.php
      users/
      artists/
      songs/
      albums/
      genres/
      subscriptions/
      payments/
      statistics/
      contents/

routes/
  web.php
```

Cette organisation est indicative et peut être adaptée sans dupliquer le code existant.

## 6. Règles techniques obligatoires

1. Réutiliser les modèles, migrations et relations Eloquent déjà présents.
2. Ne pas recréer des tables qui existent déjà.
3. Ne pas modifier les fonctionnalités destinées aux auditeurs et aux artistes sans accord préalable.
4. Protéger toutes les routes administrateur avec une authentification et un contrôle de rôle côté serveur.
5. Ne jamais se contenter de masquer les boutons d'administration dans l'interface.
6. Valider toutes les données reçues dans les formulaires.
7. Protéger les actions sensibles avec des confirmations.
8. Utiliser les politiques et middleware appropriés lorsque nécessaire.
9. Prévoir des messages de succès et d'erreur.
10. Concevoir une interface responsive pour ordinateur, tablette et téléphone.
11. Éviter la duplication des vues avec des layouts et composants Blade réutilisables.
12. Ajouter des tests pour les autorisations et les opérations importantes.

## 7. Identité visuelle

L'interface administrateur doit être moderne, professionnelle et cohérente avec l'identité de Haguina.

Palette de référence :

- Fond sombre : #070A1C
- Violet : #302788
- Cyan : #22DFE1

Prévoir notamment :

- Une barre latérale de navigation.
- Une barre supérieure avec les informations de l'administrateur.
- Des cartes statistiques.
- Des tableaux avec recherche et pagination.
- Des formulaires clairs.
- Des graphiques pour les statistiques.
- Une interface responsive.

## 8. Ordre de développement

Le développement doit suivre cet ordre :

**Phase 1 — Fondations**
- Middleware administrateur.
- Protection des routes.
- Layout principal.
- Connexion au tableau de bord.

**Phase 2 — Gestion opérationnelle**
- Gestion des utilisateurs.
- Gestion des artistes.
- Validation et gestion des titres.
- Gestion des albums et genres.

**Phase 3 — Gestion financière**
- Gestion des abonnements.
- Gestion des paiements.
- Suivi des revenus et commissions.

**Phase 4 — Modération**
- Gestion des publications.
- Gestion des stories.
- Gestion des événements.
- Modération des commentaires.

**Phase 5 — Pilotage**
- Statistiques.
- Rapports.
- Tests et corrections.
- Vérification de la sécurité.

## 9. Limites de la mission

Le collaborateur intervient exclusivement sur l'espace administrateur.

Il ne doit pas entreprendre de refonte des espaces auditeur et artiste, ni modifier les fonctionnalités existantes de publication des artistes sans accord du responsable du projet.

Toute modification des migrations, de l'authentification générale, des rôles ou des fonctionnalités communes doit être discutée avant implémentation.

## 10. Collaboration GitHub

Le dépôt est :

https://github.com/AndersonDev-code/haguina

Règles de collaboration :

- Ne pas travailler directement sur la branche `main`.
- Récupérer les dernières modifications avant de commencer.
- Créer une branche pour chaque fonctionnalité.
- Faire des commits clairs.
- Envoyer les branches sur GitHub.
- Créer une Pull Request vers `main`.
- Attendre la vérification et la validation avant intégration.

Exemple :

```bash
git pull origin main
git switch -c feature/admin-dashboard
```

Après le développement :

```bash
git add .
git commit -m "feat: develop admin dashboard"
git push -u origin feature/admin-dashboard
```

Créer ensuite une Pull Request sur GitHub.

Ne jamais partager le fichier `.env`, les mots de passe, les clés API ou les identifiants de base de données.

---

**Objectif final :** disposer d'un espace administrateur complet, sécurisé et fonctionnel permettant de superviser et gérer toutes les opérations de la plateforme Haguina depuis une interface unique.