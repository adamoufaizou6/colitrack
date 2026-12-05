# ColiTrack 🚛

**Application de suivi de colis et conteneurs — Bénin**  
Développée par **Fa-izou ADAMOU** · Laravel 12 + React + MySQL

[![Demo](https://img.shields.io/badge/🌐_Démo_en_ligne-ColiTrack-orange)](https://colitrack-app-production.up.railway.app)
[![Laravel](https://img.shields.io/badge/Laravel-12-red)](https://laravel.com)
[![React](https://img.shields.io/badge/React-18-blue)](https://react.dev)
[![License](https://img.shields.io/badge/License-MIT-green)](LICENSE)

---

## Aperçu

ColiTrack permet de suivre en temps réel l'état de colis et de conteneurs sur les routes béninoises (Cotonou → Parakou, Cotonou → Malanville, Cotonou → Natitingou…).

---

## Fonctionnalités

### Étape 1 — Suivi de base
- 🔍 Page publique de suivi par numéro de colis ou conteneur
- 📋 Historique des étapes avec statuts colorés (Chargé, En route, Livré…)
- 🔐 Espace admin sécurisé (Filament 3)
- ➕ Création d'expéditions, mise à jour des statuts en temps réel

### Étape 2 — Gestion d'exploitation
- 🚛 Gestion de la flotte (camions + chauffeurs)
- 📌 Affectation camion/chauffeur aux expéditions
- 📊 Tableau de bord : stats par statut, retards détectés
- 🗺️ Carte OpenStreetMap avec itinéraire tracé (Leaflet.js)

### Étape 3 — Différenciation
- 💳 Abonnements clients (Essentiel 10k / Standard 25k / Premium 50k FCFA/mois)
- 🧾 Génération de factures PDF téléchargeables (branding ColiTrack)
- 📧 Notifications email automatiques à chaque changement de statut
- 📥 Export Excel de toutes les expéditions

---

## Stack technique

| Couche | Technologie |
|--------|-------------|
| Backend API | Laravel 12 (PHP 8.2) |
| Base de données | MySQL 8 |
| Panel admin | Filament 3 |
| Frontend | React 18 + Vite + Tailwind CSS 4 |
| Carte | Leaflet.js + OpenStreetMap |
| PDF | barryvdh/laravel-dompdf |
| Excel | maatwebsite/laravel-excel |
| Déploiement | Railway |

---

## Installation locale

### Prérequis
- PHP 8.2+, Composer
- Node.js 18+, npm
- MySQL 8 (XAMPP recommandé sur Windows)

### Étapes

```bash
git clone https://github.com/adamoufaizou6/colitrack.git
cd colitrack

composer install
npm install

cp .env.example .env
php artisan key:generate
```

Configurer `.env` :
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=colitrack
DB_USERNAME=root
DB_PASSWORD=
```

```bash
# Créer la base de données
mysql -u root -e "CREATE DATABASE colitrack CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Migrations + données de démo
php artisan migrate --seed

# Build assets React
npm run build

# Lancer
php artisan serve
```

Ouvrir **http://localhost:8000**

### Démo en ligne

**https://colitrack-app-production.up.railway.app**

### Compte admin
| Email | Mot de passe |
|-------|-------------|
| `admin@colitrack.bj` | `ColiTrack2024!` |

---

## Données de démonstration

| Numéro de suivi | Trajet | Statut |
|-----------------|--------|--------|
| `CTK-CNT-00101` | Port Cotonou → Parakou | 🚛 En route |
| `CTK-CLS-00245` | Cotonou → Malanville | ✅ Livré |
| `CTK-CLS-00312` | Cotonou → Natitingou | 🏗️ Chargé |
| `CTK-CNT-00089` | Port Cotonou → Savè | 🏁 Arrivé |

---

## Structure du projet

```
app/
├── Filament/Resources/   # Admin : Expéditions, Flotte, Facturation
├── Models/               # Shipment, TrackingEvent, Truck, Driver, Subscription, Invoice
├── Notifications/        # Email automatique à chaque changement de statut
├── Observers/            # TrackingEventObserver
└── Exports/              # Export Excel (ShipmentsExport)

resources/js/components/
├── TrackingPage.jsx      # Page publique de recherche
├── TrackingResult.jsx    # Résultat + timeline + carte
└── TrackingMap.jsx       # Carte Leaflet/OpenStreetMap
```

---

## Auteur

**Fa-izou ADAMOU**  
📧 adamoufaizou6@gmail.com  
🔗 [github.com/adamoufaizou6](https://github.com/adamoufaizou6)

---

*Projet portfolio — Développement web fullstack · Bénin 🇧🇯*
