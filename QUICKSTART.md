# Guide de démarrage rapide - PrayerApp

## 🚀 Installation Rapide (Windows)

### 1. Vérifier les prérequis

```powershell
php -v         # Doit être 8.1+
composer -V    # Doit être installé
symfony -V     # Doit être installé
```

### 2. Configuration de la base de données

Ouvrir `.env` et modifier cette ligne :

```env
DATABASE_URL="mysql://root:@127.0.0.1:3306/prayer_app?serverVersion=8.0&charset=utf8mb4"
```

Remplacer `root:` par vos identifiants MySQL si nécessaire.

### 3. Créer la base de données

```powershell
cd c:\Users\selvi\OneDrive\Documents\PrayerAppTest1\prayer-app

# Créer la base
php bin/console doctrine:database:create

# Créer les tables
php bin/console doctrine:schema:create
```

### 4. Initialiser les événements islamiques (optionnel)

Une fois l'application lancée, visitez :
`http://localhost:8000/calendar/initialize-events`

### 5. Lancer le serveur

```powershell
symfony server:start
```

Ou si la commande Symfony n'est pas disponible :

```powershell
php -S localhost:8000 -t public/
```

### 6. Accéder à l'application

Ouvrir : `http://localhost:8000`

## 📝 Premier compte utilisateur

1. Aller sur `http://localhost:8000/register`
2. Remplir le formulaire d'inscription
3. Se connecter sur `http://localhost:8000/login`

## 🎯 Fonctionnalités à tester

### ✅ Suivi des prières

1. Aller dans "Prières"
2. Cliquer sur les icônes pour marquer les prières

### 🔄 Prières ratées

1. Aller dans "Rattrapage"
2. Utiliser + et - pour gérer les compteurs
3. Tester "Ajouter en masse"

### 📖 Lecture du Coran

1. Aller dans "Coran"
2. Cliquer sur +1, +2, +5 pour ajouter des pages
3. Utiliser "Personnaliser" pour définir la position actuelle

### 📿 Dhikr

1. Aller dans "Dhikr"
2. Cliquer sur +1 pour incrémenter les compteurs
3. Observer la progression vers l'objectif

### ⭐ Habitudes

1. Aller dans "Habitudes"
2. Cocher les habitudes accomplies

### 📅 Agenda

1. Aller dans "Agenda"
2. Initialiser les événements si ce n'est pas fait
3. Voir les dates importantes

## 🐛 Résolution de problèmes

### Erreur "Database does not exist"

```powershell
php bin/console doctrine:database:create
```

### Erreur "Table doesn't exist"

```powershell
php bin/console doctrine:schema:create
```

### Erreur de permissions (var/cache, var/log)

```powershell
# Donner tous les droits au dossier var
icacls var /grant Users:F /t
```

### Les styles CSS ne s'affichent pas

Vérifier que les fichiers existent :

-   `public/css/main.css`
-   `public/js/main.js`

### Port 8000 déjà utilisé

```powershell
symfony server:start --port=8001
```

## 📞 Support

En cas de problème :

1. Vérifier les logs : `var/log/dev.log`
2. Vider le cache : `php bin/console cache:clear`
3. Consulter le README complet

## 🎨 Personnalisation

### Changer les couleurs

Éditer `public/css/main.css` ligne 11+ :

```css
:root {
    --color-primary: #2d5f3f; /* Votre couleur */
}
```

### Ajouter des types de Dhikr

Éditer `src/Controller/DhikrController.php` ligne 18+ dans le tableau `DHIKR_TYPES`

## ✨ Fonctionnalités avancées

### Créer un utilisateur admin (optionnel)

```powershell
# TODO: Créer une commande Symfony pour ça
php bin/console app:create-admin
```

### Backup de la base de données

```powershell
# Exporter
mysqldump -u root prayer_app > backup.sql

# Importer
mysql -u root prayer_app < backup.sql
```

---

**Bon développement et qu'Allah facilite votre chemin ! 🤲**
