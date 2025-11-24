# 🕌 PrayerApp - Application de Suivi Spirituel Islamique

Une application web moderne et complète pour suivre vos prières, pratiques religieuses et progression spirituelle.

## 📋 Fonctionnalités

### ✨ Principales fonctionnalités

-   **🕌 Suivi des Prières Quotidiennes**

    -   Marquer les 5 prières quotidiennes (Fajr, Dhuhr, Asr, Maghrib, Isha)
    -   Visualisation de l'historique
    -   Statistiques de progression

-   **🔄 Gestion des Prières Ratées (Qada)**

    -   Compteur personnalisé par type de prière
    -   Ajout et rattrapage en masse
    -   Suivi du total à rattraper

-   **📖 Lecture du Coran**

    -   Suivi des pages lues quotidiennement
    -   Objectifs quotidiens personnalisables
    -   Position actuelle dans le Coran
    -   Statistiques mensuelles

-   **📿 Compteur de Dhikr**

    -   6 types de dhikr prédéfinis (Subhan Allah, Alhamdulillah, etc.)
    -   Compteurs avec objectifs
    -   Textes en arabe et traductions

-   **⭐ Bonnes Habitudes**

    -   Suivi de 8 habitudes spirituelles
    -   Prière à l'heure, Charité, Jeûne surérogatoire, etc.
    -   Statistiques de réussite

-   **📅 Agenda Islamique**
    -   Événements religieux importants
    -   Dates hégirien et grégorien
    -   Compte à rebours pour les événements

### 🔐 Système d'authentification complet

-   Inscription et connexion sécurisées
-   Protection des pages avec Symfony Security
-   Sessions persistantes avec "Remember Me"

### 🎨 Design moderne et accessible

-   Interface responsive (mobile-first)
-   Conformité WCAG 2.1 AA
-   Variables CSS personnalisables
-   Animations fluides
-   Mode sombre (optionnel)

## 🚀 Installation

### Prérequis

-   PHP 8.1 ou supérieur
-   Composer
-   Symfony CLI
-   MySQL ou PostgreSQL
-   Node.js (optionnel, pour le build CSS)

### Étapes d'installation

1. **Cloner le projet**

```bash
cd c:\Users\selvi\OneDrive\Documents\PrayerAppTest1\prayer-app
```

2. **Installer les dépendances**

```bash
composer install
```

3. **Configurer la base de données**

Éditer le fichier `.env` et configurer votre connexion à la base de données :

```env
DATABASE_URL="mysql://username:password@127.0.0.1:3306/prayer_app?serverVersion=8.0"
```

4. **Créer la base de données**

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

Ou si les migrations n'existent pas encore :

```bash
php bin/console doctrine:schema:update --force
```

5. **Générer une clé secrète**

```bash
php bin/console secrets:generate-keys
```

6. **Lancer le serveur de développement**

```bash
symfony server:start
```

L'application sera accessible sur `http://localhost:8000`

## 📂 Structure du Projet

```
prayer-app/
├── config/                 # Configuration Symfony
│   ├── packages/
│   │   └── security.yaml   # Configuration de sécurité
│   └── routes.yaml
├── public/                 # Fichiers publics
│   ├── css/
│   │   └── main.css        # Styles principaux avec variables
│   └── js/
│       └── main.js         # JavaScript vanilla
├── src/
│   ├── Controller/         # Contrôleurs
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── PrayerController.php
│   │   ├── MissedPrayerController.php
│   │   ├── QuranController.php
│   │   ├── HabitController.php
│   │   ├── DhikrController.php
│   │   └── CalendarController.php
│   ├── Entity/             # Entités Doctrine
│   │   ├── User.php
│   │   ├── PrayerDay.php
│   │   ├── MissedPrayer.php
│   │   ├── QuranProgress.php
│   │   ├── Habit.php
│   │   ├── Dhikr.php
│   │   └── IslamicEvent.php
│   ├── Form/               # Formulaires
│   │   └── RegistrationFormType.php
│   ├── Repository/         # Repositories
│   └── Security/
│       └── LoginFormAuthenticator.php
└── templates/              # Templates Twig
    ├── base.html.twig
    ├── auth/
    │   ├── login.html.twig
    │   └── register.html.twig
    ├── dashboard/
    │   └── index.html.twig
    ├── prayer/
    │   └── index.html.twig
    ├── missed_prayer/
    │   └── index.html.twig
    ├── quran/
    │   └── index.html.twig
    ├── habit/
    │   └── index.html.twig
    ├── dhikr/
    │   └── index.html.twig
    └── calendar/
        └── index.html.twig
```

## 🎯 Utilisation

### Première connexion

1. Créez un compte sur `/register`
2. Connectez-vous sur `/login`
3. Accédez au tableau de bord

### Fonctionnalités principales

#### Suivi des prières

-   Accédez à l'onglet "Prières"
-   Cliquez sur l'icône de chaque prière pour la marquer comme accomplie
-   Visualisez vos statistiques

#### Rattrapage (Qada)

-   Onglet "Rattrapage"
-   Utilisez les boutons + et - pour gérer vos compteurs
-   "Ajout en masse" pour ajouter plusieurs prières d'un coup

#### Lecture du Coran

-   Onglet "Coran"
-   Ajoutez des pages avec les boutons rapides (+1, +2, +5)
-   Personnalisez votre objectif quotidien

#### Compteur de Dhikr

-   Onglet "Dhikr"
-   Cliquez sur +1 pour incrémenter
-   +10 pour avancer plus vite
-   Reset pour réinitialiser

#### Bonnes habitudes

-   Onglet "Habitudes"
-   Cochez chaque habitude accomplie dans la journée
-   Suivez votre progression

## 🔧 Configuration

### Variables CSS personnalisables

Éditez `public/css/main.css` pour personnaliser les couleurs :

```css
:root {
    --color-primary: #2d5f3f; /* Couleur principale */
    --color-secondary: #5a8f7b; /* Couleur secondaire */
    --color-accent: #d4a574; /* Couleur d'accent */
    --color-success: #28a745; /* Succès */
    --color-danger: #dc3545; /* Danger */
    /* ... */
}
```

### Sécurité

Le fichier `config/packages/security.yaml` configure :

-   Le hashage des mots de passe
-   Les routes protégées
-   La session "Remember Me"

## 📱 Accessibilité

L'application respecte les standards WCAG 2.1 AA :

-   Navigation au clavier complète
-   Attributs ARIA appropriés
-   Contrastes de couleurs suffisants
-   Textes alternatifs
-   Focus visible
-   Structure sémantique HTML5

## 🌍 Internationalisation

Pour ajouter d'autres langues :

1. Installez le composant Translation : `composer require symfony/translation`
2. Créez les fichiers de traduction dans `translations/`
3. Modifiez les templates pour utiliser `{{ 'key'|trans }}`

## 🔒 Sécurité

-   Protection CSRF sur tous les formulaires
-   Hashage bcrypt des mots de passe
-   Protection des routes avec `access_control`
-   Validation côté serveur
-   Échappement automatique des variables Twig

## 🐛 Dépannage

### La base de données ne se crée pas

```bash
# Vérifier la configuration
php bin/console doctrine:database:create --if-not-exists

# Forcer la mise à jour du schéma
php bin/console doctrine:schema:update --force
```

### Erreurs de permissions

```bash
# Sous Windows avec PowerShell
icacls var/cache /grant Users:F /t
icacls var/log /grant Users:F /t
```

### Les styles CSS ne se chargent pas

Vérifiez que les fichiers existent dans `public/css/` et que le serveur Symfony est bien démarré.

## 📝 TODO / Améliorations futures

-   [ ] Notifications push pour les horaires de prières
-   [ ] Intégration d'une API pour les horaires de prières (Aladhan API)
-   [ ] Export PDF des statistiques
-   [ ] Mode sombre
-   [ ] Application mobile (React Native / Flutter)
-   [ ] Partage social des accomplissements
-   [ ] Rappels personnalisés

## 🤝 Contribution

Les contributions sont les bienvenues ! N'hésitez pas à :

1. Fork le projet
2. Créer une branche (`git checkout -b feature/AmazingFeature`)
3. Commit vos changements (`git commit -m 'Add some AmazingFeature'`)
4. Push vers la branche (`git push origin feature/AmazingFeature`)
5. Ouvrir une Pull Request

## 📄 Licence

Ce projet est sous licence MIT. Voir le fichier `LICENSE` pour plus de détails.

## 👨‍💻 Auteur

Créé avec ❤️ pour la communauté musulmane

## 🙏 Remerciements

-   La communauté Symfony pour l'excellent framework
-   Tous les contributeurs open source
-   Les testeurs et utilisateurs de l'application

---

**Qu'Allah accepte vos prières et vos bonnes actions** 🤲

_"Les actes ne valent que par les intentions." (Hadith Sahih al-Bukhari)_
