# FreshFoodTastic 🌿

**FreshFoodTastic** est une plateforme e-commerce moderne, responsive et éco-responsable, conçue pour connecter les producteurs locaux et artisans avec des consommateurs soucieux de la qualité. Développée avec **Laravel 12**, l'application offre une expérience utilisateur fluide, axée sur l'ergonomie, l'accessibilité et l'internationalisation.

![FreshFoodTastic Banner](public/images/products/homecake.jpeg) *Note: Image représentative*

## 🚀 Fonctionnalités Clés

### 🛒 Expérience E-Commerce
- **Catalogue Produits** : Navigation intuitive parmi une sélection de produits bio avec images et descriptions détaillées.
- **Filtrage Avancé** : Tri par catégories (Légumes, Fruits, Boulangerie, etc.) et plage de prix.
- **Recherche Instantanée** : Barre de recherche compacte et réactive.
- **Panier Dynamique** : Gestion complète du panier (ajout, modification, suppression) sans rechargement excessif.
- **Tunnel d'Achat** : Processus de commande simplifié.
- **Facturation PDF** : Génération automatique de factures professionnelles téléchargeables après commande.

### 👤 UI/UX & Design
- **Design Moderne** : Interface soignée utilisant le **Glassmorphism**, des typographies modernes (Outfit, Inter) et des animations fluides.
- **Adaptabilité (Responsive)** : Navigation optimisée pour mobiles, tablettes et ordinateurs.
- **Mode Sombre (Dark Mode)** : Support natif du thème sombre respectant les préférences système ou via toggle manuel.
- **Internationalisation (i18n)** : Support complet **Anglais (EN)** et **Français (FR)** avec persistance du choix utilisateur.

### 🔐 Espace Utilisateur
- **Authentification** : Système complet de Connexion / Inscription sécurisé.
- **Profil Client** : Gestion des informations personnelles.
- **Historique** : Accès aux dernières commandes et statistiques d'achat.

## 🛠️ Stack Technique

- **Backend** : Laravel 12, PHP 8.2+
- **Frontend** : Blade Templates, CSS Natif (Design System personnalisé), JavaScript (Vanilla)
- **Base de Données** : SQLite (Par défaut pour le dev) / MySQL compatible
- **Génération PDF** : `barryvdh/laravel-dompdf`
- **Build Tools** : Vite, NPM, Composer

## 📦 Guide d'Installation

### Prérequis
- PHP >= 8.2
- Composer
- Node.js & NPM

### Installation pas à pas

1.  **Cloner le dépôt**
    ```bash
    git clone https://github.com/votre-user/freshfoodtastic.git
    cd freshfoodtastic
    ```

2.  **Installer les dépendances PHP**
    ```bash
    composer install
    ```

3.  **Installer les dépendances Frontend**
    ```bash
    npm install
    ```

4.  **Configuration de l'environnement**
    Copiez le fichier d'exemple et générez la clé d'application :
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
    *Note : Le projet est configuré pour utiliser SQLite par défaut.*

5.  **Base de Données & Seeders**
    Créez la base de données et peuplez-la avec les données de test (Catégories, Produits) :
    ```bash
    touch database/database.sqlite
    php artisan migrate --seed
    ```

6.  **Compilation des Assets**
    ```bash
    npm run build
    ```

7.  **Lancement**
    Démarrez le serveur de développement :
    ```bash
    php artisan serve
    ```
    Accédez à l'application via `http://127.0.0.1:8000`.

## 🌍 Internationalisation

FreshFoodTastic supporte nativement le multilinguisme.
- **Changement de Langue** : Utilisez le sélecteur dans la barre de navigation pour basculer instantanément entre Français et Anglais.
- **Structure** : Les traductions sont gérées dans le dossier `lang/`.
    - `lang/fr/messages.php` : Textes en Français.
    - `lang/en/messages.php` : Textes en Anglais.

## 📄 Licence

Ce projet est open-source et sous licence [MIT](https://opensource.org/licenses/MIT).

---

*Développé avec passion pour une alimentation saine.* 🍏
