<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).






# Ada_Agro – Gestion des Produits

Application Laravel permettant de gérer un catalogue de produits (ex : produits agricoles) avec un tableau de bord moderne.  
Les utilisateurs authentifiés peuvent créer, modifier, afficher et supprimer des produits avec photo, prix, détails et catégorie.

---

## 📝 Description du projet

Ada_Agro est une petite application de gestion de produits construite avec **Laravel 12** et **Laravel Breeze** pour l’authentification.

Fonctionnalités principales :

- Authentification (inscription / connexion) via Laravel Breeze
- Tableau de bord avec :
  - Nombre total de produits
  - Liste des produits sous forme de cartes (3 par ligne sur grand écran)
- CRUD complet sur les produits :
  - Nom du produit  
  - Catégorie  
  - Détails / description  
  - Prix (FCFA)  
  - Image (upload, stockage et affichage)
- Upload des images dans `storage/app/public/produits` avec accès public via `public/storage`

L’objectif du projet est de servir de base pour une application de gestion de catalogue (par exemple pour une boutique ou une ferme/agro-business).

---

## ⚙️ Instructions d’installation

### 1. Cloner le projet

```bash
git clone <url-du-repo>
cd <nom-du-dossier-du-projet>
###Installer les dépendances PHP
 composer install
###Configurer l’environnement
APP_NAME="Ada_Agro"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

# Connexion à la base de données
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ada_agro
DB_USERNAME=root
DB_PASSWORD=

###Générer la clé de l’application
php artisan key:generate

###Lancer les migrations
php artisan migrate

###Lier le stockage pour les images
php artisan storage:link

###Installer les dépendances 
npm install
npm run dev


###Lancer le serveur de développement
php artisan serve


###Accéder à l’application

Crée un compte via le formulaire d’inscription fourni par Breeze.

Une fois connecté, tu es redirigé vers le tableau de bord des produits.

Depuis le dashboard, tu peux :

Ajouter un produit (+ Ajouter produit)

Voir la liste complète des produits (Voir tous)

Modifier  un produit existant
supprimer un produit exixtant


##  Captures d’écran

###  Capture 1 – Vue principale
![Capture écran 1](docs/screenshots/capture_Rd1.png)

###  Capture 2 – Autre vue
![Capture écran 2](docs/screenshots/Capture_Rd2.png)


